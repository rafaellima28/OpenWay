<?php
declare(strict_types=1);

/**
 * Comunicados oficiais da faixa da tela inicial (tabela avisos).
 */
class Aviso
{
    /**
     * Avisos publicados cujo período inclui o dia de hoje. Urgentes primeiro.
     *
     * @return array<int,array{titulo:string,texto:string,nivel:string}>
     */
    public static function vigentes(PDO $pdo, int $limite = 3): array
    {
        $stmt = $pdo->prepare(
            'SELECT titulo, texto, nivel
             FROM avisos
             WHERE ativo = 1 AND CURDATE() BETWEEN inicio AND fim
             ORDER BY (nivel = \'urgente\') DESC, inicio DESC, id DESC
             LIMIT ' . max(1, $limite)
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }
}