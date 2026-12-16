<?php

/**
 * Trajetos: caminhos escritos passo a passo pela equipe do campus.
 *
 * Este model só lê o banco: não escreve HTML e não lê $_GET nem $_POST.
 * Ele também guarda a regra do selo de estado, que reage sozinha ao status dos recursos.
 */
class Trajeto
{
    /** Os 4 selos de um trajeto (sempre ícone + texto + cor). */
    public const ESTADOS = [
        'interditado' => ['texto' => 'Interditado',        'icone' => 'fechar',  'classe' => 'selo--interditado'],
        'atencao'     => ['texto' => 'Atenção',            'icone' => 'alerta',  'classe' => 'selo--atencao'],
        'antiga'      => ['texto' => 'Verificação antiga', 'icone' => 'relogio', 'classe' => 'selo--antiga'],
        'livre'       => ['texto' => 'Caminho livre',      'icone' => 'check',   'classe' => 'selo--livre'],
    ];

    /** Os 4 status oficiais de um recurso. */
    public const STATUS_RECURSO = [
        'funcionando'    => ['texto' => 'Funcionando',    'icone' => 'check',   'classe' => 'selo--livre'],
        'nao_verificado' => ['texto' => 'Não verificado', 'icone' => 'relogio', 'classe' => 'selo--antiga'],
        'com_problema'   => ['texto' => 'Com problema',   'icone' => 'alerta',  'classe' => 'selo--atencao'],
        'interditado'    => ['texto' => 'Interditado',    'icone' => 'fechar',  'classe' => 'selo--interditado'],
    ];

    /** Quanto cada status pesa no selo: vence o recurso mais grave do caminho. */
    public const GRAVIDADE = [
        'funcionando'    => 0,
        'nao_verificado' => 1,
        'com_problema'   => 2,
        'interditado'    => 3,
    ];

    /** Ordem da lista pública: o que está livre aparece primeiro. */
    private const ORDEM_DA_LISTA = ['livre' => 0, 'antiga' => 1, 'atencao' => 2, 'interditado' => 3];

    /* ------------------------------------------------------------------ */
    /*  Regra do selo                                                      */
    /* ------------------------------------------------------------------ */

    public static function gravidade(string $statusRecurso): int
    {
        return self::GRAVIDADE[$statusRecurso] ?? 1; // status desconhecido conta como "não verificado"
    }

    /**
     * Verdadeiro se a data tem mais de DIAS_VERIFICACAO_ANTIGA dias. Data vazia ou inválida conta como antiga.
     */
    public static function verificacaoAntiga(?string $data): bool
    {
        if ($data === null || $data === '') {
            return true;
        }

        try {
            $limite = new DateTimeImmutable('today -' . DIAS_VERIFICACAO_ANTIGA . ' days');

            return new DateTimeImmutable($data) < $limite;
        } catch (Exception) {
            return true;
        }
    }

    /**
     * A primeira regra verdadeira vence:
     * 1) algum recurso interditado -> interditado; 2) algum com problema -> atenção;
     * 3) algum não verificado, ou trajeto sem verificação recente -> verificação antiga; 4) livre.
     */
    public static function estado(int $gravidade, ?string $verificadoEm): string
    {
        if ($gravidade >= 3) {
            return 'interditado';
        }

        if ($gravidade === 2) {
            return 'atencao';
        }

        if ($gravidade === 1 || self::verificacaoAntiga($verificadoEm)) {
            return 'antiga';
        }

        return 'livre';
    }

    /**
     * Selo do trajeto calculado a partir dos passos já carregados (passos(): "recurso_status").
     *
     * @param array<string,mixed>             $trajeto
     * @param array<int,array<string,mixed>>  $passos
     */
    public static function estadoDoTrajeto(array $trajeto, array $passos): string
    {
        $maior = 0;

        foreach ($passos as $passo) {
            if ($passo['recurso_status'] !== null) {
                $maior = max($maior, self::gravidade((string) $passo['recurso_status']));
            }
        }

        return self::estado($maior, $trajeto['verificado_em'] ?? null);
    }

    /* ------------------------------------------------------------------ */
    /*  Consultas                                                          */
    /* ------------------------------------------------------------------ */

    /**
     * Trajetos com origem, destino, total de passos e selo.
     * Só os trajetos ativos, com os sem problema primeiro.
     *
     * @return array<int,array<string,mixed>>
     */
    public static function listar(PDO $pdo): array
    {
        // Passo sem recurso (r.id nulo) não pesa; recurso desativado também é ignorado (r.ativo = 1 no JOIN).
        $gravidade = self::sqlGravidade('r.status_oficial');

        $sql = "SELECT t.id, t.titulo, t.resumo, t.verificado_em, t.verificado_por, t.ativo,
                       lo.nome AS origem, ld.nome AS destino,
                       COUNT(DISTINCT p.id) AS total_passos,
                       COALESCE(MAX(CASE WHEN r.id IS NULL THEN 0 ELSE $gravidade END), 0) AS gravidade
                FROM trajetos t
                JOIN locais lo ON lo.id = t.origem_local_id
                JOIN locais ld ON ld.id = t.destino_local_id
                LEFT JOIN trajeto_passos p ON p.trajeto_id = t.id
                LEFT JOIN recursos r ON r.id = p.recurso_id AND r.ativo = 1"
            . ' WHERE t.ativo = 1'
            . ' GROUP BY t.id, t.titulo, t.resumo, t.verificado_em, t.verificado_por, t.ativo, lo.nome, ld.nome';

        $trajetos = $pdo->query($sql)->fetchAll();

        foreach ($trajetos as &$trajeto) {
            $trajeto['estado'] = self::estado((int) $trajeto['gravidade'], $trajeto['verificado_em']);
        }
        unset($trajeto);

        // A ordenação é feita em PHP porque "verificação antiga" depende da data de hoje.
        usort($trajetos, static function (array $a, array $b): int {
            $porSelo = self::ORDEM_DA_LISTA[$a['estado']] <=> self::ORDEM_DA_LISTA[$b['estado']];
            if ($porSelo !== 0) {
                return $porSelo;
            }

            return self::chaveAlfabetica($a['titulo']) <=> self::chaveAlfabetica($b['titulo']) ?: $a['id'] <=> $b['id'];
        });

        return $trajetos;
    }

    /**
     * Um trajeto pelo id, com nome de origem e destino. Trajeto desativado é tratado como "não existe".
     *
     * @return array<string,mixed>|null
     */
    public static function buscar(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare(
            'SELECT t.id, t.titulo, t.origem_local_id, t.destino_local_id, t.resumo,
                    t.verificado_em, t.verificado_por, t.ativo,
                    lo.nome AS origem, ld.nome AS destino
             FROM trajetos t
             JOIN locais lo ON lo.id = t.origem_local_id
             JOIN locais ld ON ld.id = t.destino_local_id
             WHERE t.id = :id AND t.ativo = 1
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        return $stmt->fetch() ?: null;
    }

    /**
     * Passos em ordem, com os dados do recurso ligado (nulos se não há recurso ou ele foi desativado).
     *
     * @return array<int,array<string,mixed>>
     */
    public static function passos(PDO $pdo, int $trajetoId): array
    {
        $stmt = $pdo->prepare(
            'SELECT p.id, p.ordem, p.texto, p.foto, p.foto_alt, p.aviso, p.recurso_id,
                    r.nome AS recurso_nome,
                    r.status_oficial AS recurso_status,
                    r.verificado_em AS recurso_verificado_em
             FROM trajeto_passos p
             LEFT JOIN recursos r ON r.id = p.recurso_id AND r.ativo = 1
             WHERE p.trajeto_id = :id
             ORDER BY p.ordem, p.id'
        );
        $stmt->execute([':id' => $trajetoId]);

        return $stmt->fetchAll();
    }

    /**
     * Esta foto pertence a um passo de trajeto publicado? (a entrega pública só serve fotos cadastradas)
     */
    public static function fotoPublicada(PDO $pdo, string $arquivo): bool
    {
        $stmt = $pdo->prepare(
            'SELECT 1 FROM trajeto_passos p JOIN trajetos t ON t.id = p.trajeto_id
             WHERE p.foto = :foto AND t.ativo = 1 LIMIT 1'
        );
        $stmt->execute([':foto' => $arquivo]);

        return $stmt->fetchColumn() !== false;
    }

    /* ------------------------------------------------------------------ */
    /*  Apoio                                                              */
    /* ------------------------------------------------------------------ */

    /**
     * CASE do SQL que transforma o status do recurso em número, a partir de GRAVIDADE (fonte única).
     */
    private static function sqlGravidade(string $coluna): string
    {
        $casos = '';

        foreach (self::GRAVIDADE as $status => $nivel) {
            $casos .= " WHEN '$status' THEN $nivel";
        }

        return "CASE $coluna$casos ELSE 1 END";
    }

    /**
     * Chave para ordem alfabética sem o acento atrapalhar ("Ônibus" vem antes de "Portaria").
     */
    private static function chaveAlfabetica(string $texto): string
    {
        return strtr(mb_strtolower($texto), [
            'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
            'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c',
        ]);
    }
}