<?php
declare(strict_types=1);

/**
 * Carrega os pontos do mapa no banco (database/mapa_pontos.sql), usando o .env do projeto.
 *
 *   php scripts/importar_mapa.php            só carrega os pontos do mapa
 *   php scripts/importar_mapa.php --limpar   antes, apaga os dados "[TESTE]" (database/seed_limpar.sql)
 *
 * Pode rodar mais de uma vez: o que já existe não é duplicado.
 * Atenção: --limpar também apaga os trajetos de teste e os avisos feitos sobre recursos de teste.
 */

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/config/config.php';
require BASE_PATH . '/config/database.php';

$arquivos = [];
if (in_array('--limpar', $argv, true)) {
    $arquivos[] = 'seed_limpar.sql';
}
$arquivos[] = 'mapa_pontos.sql';

try {
    $pdo = conectar();

    foreach ($arquivos as $nome) {
        $sql = file_get_contents(BASE_PATH . '/database/' . $nome);
        if ($sql === false) {
            throw new RuntimeException("Não achei database/$nome");
        }

        $pdo->exec($sql);
        echo "- $nome: ok" . PHP_EOL;
    }

    $pontos = $pdo->query(
        'SELECT COUNT(*) FROM recursos r INNER JOIN locais l ON l.id = r.local_id
         WHERE r.ativo = 1 AND l.ativo = 1 AND l.pos_x IS NOT NULL AND l.pos_y IS NOT NULL'
    )->fetchColumn();

    echo "Pronto: $pontos recursos com posição no mapa." . PHP_EOL;
} catch (Throwable $erro) {
    fwrite(STDERR, 'Falhou: ' . $erro->getMessage() . PHP_EOL);
    exit(1);
}
