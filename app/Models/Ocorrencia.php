<?php
declare(strict_types=1);

/**
 * Problemas avisados pelas pessoas (tabela ocorrencias). Substitui o antigo Feedback.
 */
class Ocorrencia
{
    /**
     * Grava um aviso e devolve o id criado.
     *
     * @param array<string,mixed> $dados já validados por validarOcorrencia()
     *        (recurso_id, tipo_problema, descricao, foto, usuario_id)
     */
    public static function criar(PDO $pdo, array $dados): int
    {
        $stmt = $pdo->prepare(
            'INSERT INTO ocorrencias (recurso_id, tipo_problema, descricao, foto, usuario_id)
             VALUES (:recurso_id, :tipo_problema, :descricao, :foto, :usuario_id)'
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

    /** O recurso existe e está visível? (o aviso só vale para recursos ativos) */
    public static function recursoExiste(PDO $pdo, int $recursoId): bool
    {
        $stmt = $pdo->prepare('SELECT 1 FROM recursos WHERE id = :id AND ativo = 1');
        $stmt->execute([':id' => $recursoId]);

        return (bool) $stmt->fetchColumn();
    }

    /**
     * Avisos mais recentes ainda em aberto, para "Atividade recente" da tela inicial.
     * Não devolve a descrição nem quem avisou (texto livre e dado pessoal).
     *
     * @return array<int,array<string,mixed>>
     */
    public static function recentes(PDO $pdo, int $limite = 5): array
    {
        $stmt = $pdo->prepare(
            'SELECT o.id, o.tipo_problema, o.created_at,
                    r.nome AS recurso_nome, l.nome AS local_nome
             FROM ocorrencias o
             JOIN recursos r ON r.id = o.recurso_id
             JOIN locais   l ON l.id = r.local_id
             WHERE o.status IN (\'aberta\', \'em_analise\') AND r.ativo = 1 AND l.ativo = 1
             ORDER BY o.created_at DESC, o.id DESC
             LIMIT ' . max(1, $limite)
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }
}