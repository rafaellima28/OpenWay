<?php
declare(strict_types=1);

class Local
{
    /** Filtros da busca: valor guardado em locais.tipo => texto do botão. */
    public const TIPOS_FILTRO = [
        'bloco' => 'Blocos',
        'sala'  => 'Salas',
    ];

    /** Status de um recurso: [texto, ícone, classe do selo]. */
    public const STATUS_RECURSO = [
        'funcionando'    => ['Funcionando',    'check',    'livre'],
        'com_problema'   => ['Com problema',   'alerta',   'atencao'],
        'interditado'    => ['Interditado',    'proibido', 'interditado'],
        'nao_verificado' => ['Não verificado', 'ajuda',    'antiga'],
    ];

    /**
     * Busca locais ativos pelo nome ou pelo bloco, com filtro opcional de tipo.
     *
     * @return array<int,array<string,mixed>>
     */
    public static function buscar(PDO $pdo, string $termo, string $tipo = '', int $limite = 30): array
    {
        // Escapa os curingas do LIKE para o usuário não buscar com % ou _
        $termo  = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $termo);
        $contem = '%' . $termo . '%';
        $comeca = $termo . '%';

        $sql = 'SELECT id, nome, tipo, bloco, andar, descricao
                FROM locais
                WHERE ativo = 1 AND (nome LIKE :t1 OR bloco LIKE :t2)';
        $parametros = [':t1' => $contem, ':t2' => $contem, ':t3' => $comeca];

        if ($tipo !== '') {
            $sql .= ' AND tipo = :tipo';
            $parametros[':tipo'] = $tipo;
        }

        $sql .= ' ORDER BY (nome LIKE :t3) DESC, nome ASC LIMIT ' . max(1, $limite);

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll();
    }

    /**
     * Recursos ativos de vários locais de uma vez, agrupados pelo id do local.
     *
     * @param  array<int,int|string> $ids
     * @return array<int,array<int,array<string,mixed>>>
     */
    public static function recursosDosLocais(PDO $pdo, array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $marcas = implode(',', array_fill(0, count($ids), '?'));

        $stmt = $pdo->prepare(
            "SELECT id, local_id, categoria, nome, status_oficial, verificado_em
             FROM recursos
             WHERE ativo = 1 AND local_id IN ($marcas)
             ORDER BY categoria ASC, nome ASC"
        );
        $stmt->execute(array_map('intval', $ids));

        $porLocal = [];
        foreach ($stmt->fetchAll() as $recurso) {
            $porLocal[(int) $recurso['local_id']][] = $recurso;
        }

        return $porLocal;
    }
}