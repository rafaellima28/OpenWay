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
     * Pontos do mapa do campus, lidos do banco (recursos + posição do local na planta).
     * Devolve o mesmo formato que antes vinha de config/mapa.php, para o mapa e a prévia da home.
     * Só entram recursos ativos, com posição preenchida e de uma categoria que exista nas camadas do mapa.
     * Os extras do desenho (raio, área, alerta) ficam em recursos.medidas, na chave "_mapa".
     * "avisos" conta as ocorrências abertas ou em análise do recurso: é o que faz o pin mudar no mapa.
     *
     * @param  array<string,mixed> $camadas camadas do mapa (config/mapa.php)
     * @return array<string,array<string,mixed>> chave "p<id do recurso>" => ponto
     */
    public static function pontosDoMapa(PDO $pdo, array $camadas): array
    {
        $stmt = $pdo->query(
            'SELECT r.id, r.categoria, r.nome, r.descricao, r.piso, r.medidas, r.status_oficial,
                    l.id AS local_id, l.nome AS local_nome, l.pos_x, l.pos_y,
                    COALESCE(o.avisos, 0) AS avisos
             FROM recursos r
             INNER JOIN locais l ON l.id = r.local_id
             LEFT JOIN (
                 SELECT recurso_id, COUNT(*) AS avisos
                 FROM ocorrencias
                 WHERE status IN (\'aberta\', \'em_analise\')
                 GROUP BY recurso_id
             ) o ON o.recurso_id = r.id
             WHERE r.ativo = 1
               AND l.ativo = 1
               AND l.pos_x IS NOT NULL
               AND l.pos_y IS NOT NULL
             ORDER BY r.id ASC'
        );

        $pontos = [];

        foreach ($stmt->fetchAll() as $linha) {
            if (!isset($camadas[$linha['categoria']])) {
                continue;
            }

            $ponto = [
                'camada' => (string) $linha['categoria'],
                'x'      => (int) round((float) $linha['pos_x']),
                'y'      => (int) round((float) $linha['pos_y']),
                'nome'   => (string) $linha['nome'],
                'local'  => (string) $linha['local_nome'],
                'texto'  => (string) ($linha['descricao'] ?? ''),
                'piso'   => (string) ($linha['piso'] ?? ''),
                'recurso_id' => (int) $linha['id'],
                'local_id'   => (int) $linha['local_id'],
                'status'     => (string) $linha['status_oficial'],
                'avisos'     => (int) $linha['avisos'],   // avisos de problema ainda abertos (ocorrencias)
            ];

            $medidas = is_string($linha['medidas']) ? json_decode($linha['medidas'], true) : null;
            $extra   = is_array($medidas) && is_array($medidas['_mapa'] ?? null) ? $medidas['_mapa'] : [];

            if (isset($extra['raio']) && is_numeric($extra['raio'])) {
                $ponto['raio'] = (int) $extra['raio'];
            }
            if (isset($extra['area']) && is_array($extra['area']) && count($extra['area']) === 4) {
                $ponto['area'] = array_map('intval', array_values($extra['area']));
            }
            if (isset($extra['alerta']) && is_string($extra['alerta']) && $extra['alerta'] !== '') {
                $ponto['alerta'] = $extra['alerta'];
            }

            $pontos['p' . $linha['id']] = $ponto;
        }

        return $pontos;
    }

    /**
     * Quais categorias de recurso o termo da busca quer dizer? ("banheiros" => banheiro, "rampa" => rampa).
     * Compara sem acento e sem maiúsculas, com a chave e com o rótulo da categoria.
     *
     * @param  array<string,array<string,mixed>> $categorias config/categorias.php
     * @return string[] chaves das categorias que casam
     */
    public static function categoriasDoTermo(string $termo, array $categorias): array
    {
        $normalizar = static function (string $texto): string {
            $texto = mb_strtolower($texto);

            return strtr($texto, [
                'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'é' => 'e', 'ê' => 'e',
                'í' => 'i', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ú' => 'u', 'ç' => 'c',
            ]);
        };

        $busca = $normalizar(trim($termo));
        if (mb_strlen($busca) < 3) {
            return [];
        }

        // "banheiros" casa com "banheiro": tira o "s" do plural.
        $singular = mb_strlen($busca) > 3 && str_ends_with($busca, 's') ? mb_substr($busca, 0, -1) : $busca;

        $achadas = [];
        foreach ($categorias as $chave => $categoria) {
            $alvo = $normalizar((string) $chave . ' ' . (string) ($categoria['rotulo'] ?? ''));

            if (str_contains($alvo, $busca) || str_contains($alvo, $singular)) {
                $achadas[] = (string) $chave;
            }
        }

        return $achadas;
    }

    /**
     * Busca os pontos fixos cadastrados na planta (config/mapa.php).
     * Esses pontos não são registros da tabela locais e, por isso, recebem uma
     * chave própria para navegação, sem fabricar IDs ou coordenadas.
     *
     * @return array<int,array<string,mixed>>
     */
    public static function buscarPontosFixos(string $termo, array $mapa): array
    {
        $normalizar = static function (string $texto): string {
            $texto = function_exists('mb_strtolower') ? mb_strtolower($texto, 'UTF-8') : strtolower($texto);
            $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
            return $ascii === false ? $texto : strtolower($ascii);
        };

        $busca = $normalizar(trim($termo));
        if ($busca === '') {
            return [];
        }
        $singular = strlen($busca) > 3 && str_ends_with($busca, 's')
            ? substr($busca, 0, -1)
            : $busca;

        $encontrados = [];
        foreach (($mapa['pontos'] ?? []) as $chave => $ponto) {
            $camada = (string) ($ponto['camada'] ?? '');
            $rotulo = (string) ($mapa['camadas'][$camada]['rotulo'] ?? $camada);
            $campos = [
                (string) ($ponto['nome'] ?? ''),
                (string) ($ponto['local'] ?? ''),
                $camada,
                $rotulo,
                (string) ($ponto['texto'] ?? ''),
            ];
            $corpus = $normalizar(implode(' ', $campos));

            $buscas = array_unique([$busca, $singular, $busca . 's']);
            $combina = false;
            foreach ($buscas as $variante) {
                if ($variante !== '' && str_contains($corpus, $variante)) {
                    $combina = true;
                    break;
                }
            }
            if (!$combina) {
                continue;
            }

            $encontrados[] = [
                'id' => null,
                'ponto_chave' => (string) $chave,
                'origem_mapa' => true,
                'nome' => (string) ($ponto['nome'] ?? $chave),
                'tipo' => $rotulo,
                'bloco' => (string) ($ponto['local'] ?? ''),
                'andar' => (string) ($ponto['piso'] ?? ''),
                'descricao' => (string) ($ponto['texto'] ?? ''),
                'categoria_mapa' => $camada,
            ];
        }

        usort($encontrados, static function (array $a, array $b) use ($normalizar, $busca): int {
            $aComeca = str_starts_with($normalizar($a['nome']), $busca) ? 0 : 1;
            $bComeca = str_starts_with($normalizar($b['nome']), $busca) ? 0 : 1;
            return ($aComeca <=> $bComeca) ?: strcasecmp($a['nome'], $b['nome']);
        });

        return $encontrados;
    }

    /**
     * Busca locais ativos pelo nome, pelo bloco ou pelos recursos que têm.
     */
    public static function buscar(
        PDO $pdo,
        string $termo,
        string $tipo = '',
        int $limite = 30,
        array $categorias = []
    ): array {
        $termo = str_replace(
            ['\\', '%', '_'],
            ['\\\\', '\\%', '\\_'],
            $termo
        );

        $contem = '%' . $termo . '%';
        $comeca = $termo . '%';

        // Também acha o local pelo recurso que ele tem: nome do recurso ("Sanitários da Biblioteca")
        // ou categoria ("banheiro", "rampa"), já resolvida em $categorias por categoriasDoTermo().
        $filtroRecurso = 'rr.nome LIKE :t4';
        $parametros = [
            ':t1' => $contem,
            ':t2' => $contem,
            ':t3' => $comeca,
            ':t4' => $contem,
        ];

        foreach (array_values($categorias) as $i => $chave) {
            $filtroRecurso .= ' OR rr.categoria = :c' . $i;
            $parametros[':c' . $i] = (string) $chave;
        }

        $sql = 'SELECT id, nome, tipo, bloco, andar, descricao
                FROM locais
                WHERE ativo = 1
                  AND (nome LIKE :t1 OR bloco LIKE :t2
                       OR EXISTS (SELECT 1 FROM recursos rr
                                  WHERE rr.local_id = locais.id AND rr.ativo = 1
                                    AND (' . $filtroRecurso . ')))';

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