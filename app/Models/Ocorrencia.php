<?php
declare(strict_types=1);

/**
 * Problemas avisados pelas pessoas.
 */
class Ocorrencia
{
    /**
     * Grava um aviso e devolve o ID criado.
     *
     * @param array<string,mixed> $dados
     */
    public static function criar(PDO $pdo, array $dados): int
    {
        $stmt = $pdo->prepare(
            'INSERT INTO ocorrencias
                (recurso_id, tipo_problema, descricao, foto, usuario_id)
             VALUES
                (:recurso_id, :tipo_problema, :descricao, :foto, :usuario_id)'
        );

        $stmt->execute([
            ':recurso_id'    => $dados['recurso_id'],
            ':tipo_problema' => $dados['tipo_problema'],
            ':descricao'     => $dados['descricao'],
            ':foto'          => $dados['foto'],
            ':usuario_id'    => $dados['usuario_id'],
        ]);

        return (int) $pdo->lastInsertId();
    }

    /**
     * Retorna recursos ativos com seus respectivos locais.
     *
     * A pessoa escolhe primeiro a categoria do recurso
     * e depois seleciona o local correspondente.
     *
     * @return array<int,array<string,mixed>>
     */
    public static function recursosDisponiveis(PDO $pdo): array
    {
        $stmt = $pdo->query(
            'SELECT
                r.id,
                r.categoria,
                r.nome AS recurso_nome,
                l.id AS local_id,
                l.nome AS local_nome,
                l.bloco,
                l.andar
             FROM recursos r
             INNER JOIN locais l ON l.id = r.local_id
             WHERE r.ativo = 1
               AND l.ativo = 1
             ORDER BY
                r.categoria ASC,
                l.nome ASC,
                r.nome ASC'
        );

        return $stmt->fetchAll();
    }

    /**
     * Verifica se o recurso está ativo.
     */
    public static function recursoExiste(
        PDO $pdo,
        int $recursoId
    ): bool {
        $stmt = $pdo->prepare(
            'SELECT 1
             FROM recursos
             WHERE id = :id
               AND ativo = 1'
        );

        $stmt->execute([':id' => $recursoId]);

        return (bool) $stmt->fetchColumn();
    }

    /**
     * Retorna avisos recentes ainda em aberto.
     *
     * Não retorna descrição nem dados pessoais.
     *
     * @return array<int,array<string,mixed>>
     */
    public static function recentes(
        PDO $pdo,
        int $limite = 5
    ): array {
        $stmt = $pdo->prepare(
            'SELECT
                o.id,
                o.tipo_problema,
                o.created_at,
                r.nome AS recurso_nome,
                l.nome AS local_nome
             FROM ocorrencias o
             JOIN recursos r ON r.id = o.recurso_id
             JOIN locais l ON l.id = r.local_id
             WHERE o.status IN (\'aberta\', \'em_analise\')
               AND r.ativo = 1
               AND l.ativo = 1
             ORDER BY o.created_at DESC, o.id DESC
             LIMIT ' . max(1, $limite)
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** Lista os relatos feitos por uma pessoa autenticada. */
    public static function listarPorUsuario(PDO $pdo, int $usuarioId, ?int $limite = 5): array
    {
        $sql = 'SELECT
                o.id,
                o.tipo_problema,
                o.status,
                o.created_at,
                r.nome AS recurso_nome,
                l.nome AS local_nome
             FROM ocorrencias o
             INNER JOIN recursos r ON r.id = o.recurso_id
             INNER JOIN locais l ON l.id = r.local_id
             WHERE o.usuario_id = :usuario_id
             ORDER BY o.created_at DESC, o.id DESC';

        if ($limite !== null) {
            $sql .= ' LIMIT ' . max(1, min(20, $limite));
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':usuario_id' => $usuarioId]);

        return $stmt->fetchAll();
    }

    /** Retorna os totais de relatos do usuário para os indicadores do perfil. */
    public static function resumoPorUsuario(PDO $pdo, int $usuarioId): array
    {
        $stmt = $pdo->prepare(
            "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status IN ('aberta', 'em_analise') THEN 1 ELSE 0 END) AS pendentes
             FROM ocorrencias
             WHERE usuario_id = :usuario_id"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        $resumo = $stmt->fetch() ?: [];

        return [
            'total' => (int) ($resumo['total'] ?? 0),
            'pendentes' => (int) ($resumo['pendentes'] ?? 0),
        ];
    }
}