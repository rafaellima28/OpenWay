<?php


class Local
{
    public const TIPOS_FILTRO = [
        'bloco' => 'Blocos',
        'sala'  => 'Salas',
    ];

    public const STATUS_RECURSO = [
        'funcionando'    => ['Funcionando', 'check', 'livre'],
        'com_problema'   => ['Com problema', 'alerta', 'atencao'],
        'interditado'    => ['Interditado', 'proibido', 'interditado'],
        'nao_verificado' => ['Não verificado', 'ajuda', 'antiga'],
    ];

        /** Ordenações da lista de recursos por categoria (chave => rótulo). */
    public const ORDENS_RECURSO = [
        'status'  => 'Disponíveis primeiro',
        'nome'    => 'Nome (A–Z)',
        'local'   => 'Local (A–Z)',
        'recente' => 'Verificados recentemente',
    ];

    /** SQL de cada ordenação (nunca vem do usuário: só as chaves acima). */
    private const ORDEM_SQL = [
        'status'  => "FIELD(r.status_oficial, 'funcionando', 'nao_verificado', 'com_problema', 'interditado'), l.nome ASC, r.nome ASC, r.id ASC",
        'nome'    => 'r.nome ASC, r.id ASC',
        'local'   => 'l.nome ASC, r.nome ASC, r.id ASC',
        'recente' => 'r.verificado_em IS NULL, r.verificado_em DESC, r.nome ASC, r.id ASC',
    ];

    /**
     * Quantos dias se passaram desde a última verificação de um recurso.
     * Devolve null se o recurso nunca foi verificado (ou a data é inválida).
     */
    public static function diasDesdeVerificacao(?string $verificadoEm): ?int
    {
        if ($verificadoEm === null || $verificadoEm === '') {
            return null;
        }

        try {
            $hoje = new DateTimeImmutable('today');
            $data = (new DateTimeImmutable($verificadoEm))->setTime(0, 0);
        } catch (Exception) {
            return null;
        }

        $diferenca = $hoje->diff($data);

        return $diferenca->invert === 1 ? (int) $diferenca->days : 0;
    }

    /**
     * A última verificação do recurso passou de DIAS_VERIFICACAO_ANTIGA dias (90)?
     * Recurso nunca verificado devolve false: ele já aparece como "Não verificado".
     */
    public static function verificacaoVencida(?string $verificadoEm): bool
    {
        $dias = self::diasDesdeVerificacao($verificadoEm);

        return $dias !== null && $dias > DIAS_VERIFICACAO_ANTIGA;
    }

    /**
     * Busca locais ativos pelo nome ou bloco.
     */
    public static function buscar(
        PDO $pdo,
        string $termo,
        string $tipo = '',
        int $limite = 30
    ): array {
        $termo = str_replace(
            ['\\', '%', '_'],
            ['\\\\', '\\%', '\\_'],
            $termo
        );

        $contem = '%' . $termo . '%';
        $comeca = $termo . '%';

        $sql = 'SELECT id, nome, tipo, bloco, andar, descricao
                FROM locais
                WHERE ativo = 1
                  AND (nome LIKE :t1 OR bloco LIKE :t2)';

        $parametros = [
            ':t1' => $contem,
            ':t2' => $contem,
            ':t3' => $comeca,
        ];

        if ($tipo !== '') {
            $sql .= ' AND tipo = :tipo';
            $parametros[':tipo'] = $tipo;
        }

        $sql .= ' ORDER BY (nome LIKE :t3) DESC, nome ASC
                  LIMIT ' . max(1, $limite);

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll();
    }

    /**
     * Busca um local específico pelo ID.
     */
    public static function buscarPorId(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare(
            'SELECT
                id,
                nome,
                tipo,
                bloco,
                andar,
                descricao,
                pos_x,
                pos_y
             FROM locais
             WHERE id = :id
               AND ativo = 1
             LIMIT 1'
        );

        $stmt->execute([':id' => $id]);

        $local = $stmt->fetch();

        return $local ?: null;
    }

    /**
     * Busca os recursos ativos de um local.
     */
    public static function recursosDoLocal(PDO $pdo, int $localId): array
    {
        $stmt = $pdo->prepare(
            'SELECT
                id,
                local_id,
                categoria,
                nome,
                descricao,
                status_oficial,
                verificado_em
             FROM recursos
             WHERE local_id = :local_id
               AND ativo = 1
             ORDER BY categoria ASC, nome ASC'
        );

        $stmt->execute([':local_id' => $localId]);

        return $stmt->fetchAll();
    }

    /**
     * Busca um recurso específico e os dados do local associado.
     */
    public static function recursoPorId(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare(
            'SELECT
                r.id,
                r.local_id,
                r.categoria,
                r.nome,
                r.descricao,
                r.medidas,
                r.piso,
                r.status_oficial,
                r.verificado_em,
                l.nome AS local_nome,
                l.tipo AS local_tipo,
                l.bloco,
                l.andar
             FROM recursos r
             INNER JOIN locais l ON l.id = r.local_id
             WHERE r.id = :id
               AND r.ativo = 1
               AND l.ativo = 1
             LIMIT 1'
        );

        $stmt->execute([':id' => $id]);

        $recurso = $stmt->fetch();

        return $recurso ?: null;
    }

    /**
     * Recursos ativos de vários locais, agrupados pelo ID do local.
     */
    public static function recursosDosLocais(PDO $pdo, array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $marcas = implode(',', array_fill(0, count($ids), '?'));

        $stmt = $pdo->prepare(
            "SELECT
                id,
                local_id,
                categoria,
                nome,
                status_oficial,
                verificado_em
             FROM recursos
             WHERE ativo = 1
               AND local_id IN ($marcas)
             ORDER BY categoria ASC, nome ASC"
        );

        $stmt->execute(array_map('intval', $ids));

        $porLocal = [];

        foreach ($stmt->fetchAll() as $recurso) {
            $porLocal[(int) $recurso['local_id']][] = $recurso;
        }

        return $porLocal;
    }


        /**
     * Quantidade de recursos ativos de cada categoria, separada por status.
     * Só conta recursos cujo local também está ativo.
     *
     * @return array<string,array<string,int>> categoria => [status => qtd, 'total' => qtd]
     */
    public static function resumoPorCategoria(PDO $pdo): array
    {
        $stmt = $pdo->query(
            'SELECT r.categoria, r.status_oficial, COUNT(*) AS qtd
             FROM recursos r
             INNER JOIN locais l ON l.id = r.local_id
             WHERE r.ativo = 1
               AND l.ativo = 1
             GROUP BY r.categoria, r.status_oficial'
        );

        $resumo = [];

        foreach ($stmt->fetchAll() as $linha) {
            $categoria = (string) $linha['categoria'];
            $resumo[$categoria] ??= ['total' => 0];
            $resumo[$categoria][$linha['status_oficial']] = (int) $linha['qtd'];
            $resumo[$categoria]['total'] += (int) $linha['qtd'];
        }

        return $resumo;
    }

    /**
     * Blocos que têm recursos da categoria (para o filtro "Bloco").
     *
     * @return string[]
     */
    public static function blocosDaCategoria(PDO $pdo, string $categoria): array
    {
        $stmt = $pdo->prepare(
            "SELECT DISTINCT l.bloco
             FROM recursos r
             INNER JOIN locais l ON l.id = r.local_id
             WHERE r.ativo = 1
               AND l.ativo = 1
               AND r.categoria = :categoria
               AND l.bloco IS NOT NULL
               AND l.bloco <> ''
             ORDER BY l.bloco ASC"
        );

        $stmt->execute([':categoria' => $categoria]);

        return array_map('strval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    /**
     * Recursos da categoria por status (ignora o filtro de status, para os
     * números que aparecem ao lado de cada opção do filtro).
     *
     * @return array<string,int> status => qtd (todos os status, mesmo com 0)
     */
    public static function contagemPorStatus(PDO $pdo, string $categoria, string $bloco = ''): array
    {
        [$where, $parametros] = self::filtroRecursos($categoria, '', $bloco);

        $stmt = $pdo->prepare(
            "SELECT r.status_oficial, COUNT(*) AS qtd
             FROM recursos r
             INNER JOIN locais l ON l.id = r.local_id
             WHERE $where
             GROUP BY r.status_oficial"
        );

        $stmt->execute($parametros);

        $contagem = array_fill_keys(array_keys(self::STATUS_RECURSO), 0);

        foreach ($stmt->fetchAll() as $linha) {
            $contagem[$linha['status_oficial']] = (int) $linha['qtd'];
        }

        return $contagem;
    }

    /**
     * Total de recursos que passam pelos filtros.
     */
    public static function totalRecursosDaCategoria(
        PDO $pdo,
        string $categoria,
        string $status = '',
        string $bloco = ''
    ): int {
        [$where, $parametros] = self::filtroRecursos($categoria, $status, $bloco);

        $stmt = $pdo->prepare(
            "SELECT COUNT(*)
             FROM recursos r
             INNER JOIN locais l ON l.id = r.local_id
             WHERE $where"
        );

        $stmt->execute($parametros);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Uma página de recursos da categoria, já com os dados do local.
     */
    public static function recursosDaCategoria(
        PDO $pdo,
        string $categoria,
        string $status = '',
        string $bloco = '',
        string $ordem = 'status',
        int $limite = 12,
        int $deslocamento = 0
    ): array {
        [$where, $parametros] = self::filtroRecursos($categoria, $status, $bloco);

        $ordemSql = self::ORDEM_SQL[$ordem] ?? self::ORDEM_SQL['status'];
        $limite = max(1, $limite);
        $deslocamento = max(0, $deslocamento);

        $stmt = $pdo->prepare(
            "SELECT
                r.id,
                r.local_id,
                r.categoria,
                r.nome,
                r.status_oficial,
                r.verificado_em,
                l.nome AS local_nome,
                l.tipo AS local_tipo,
                l.bloco,
                l.andar
             FROM recursos r
             INNER JOIN locais l ON l.id = r.local_id
             WHERE $where
             ORDER BY $ordemSql
             LIMIT $limite OFFSET $deslocamento"
        );

        $stmt->execute($parametros);

        return $stmt->fetchAll();
    }

    /**
     * Monta o WHERE (e os parâmetros) da lista por categoria.
     * Status e bloco vazios significam "sem filtro".
     *
     * @return array{0:string,1:array<string,string>}
     */
    private static function filtroRecursos(string $categoria, string $status, string $bloco): array
    {
        $where = 'r.ativo = 1 AND l.ativo = 1 AND r.categoria = :categoria';
        $parametros = [':categoria' => $categoria];

        if ($status !== '') {
            $where .= ' AND r.status_oficial = :status';
            $parametros[':status'] = $status;
        }

        if ($bloco !== '') {
            $where .= ' AND l.bloco = :bloco';
            $parametros[':bloco'] = $bloco;
        }

        return [$where, $parametros];
    }
}