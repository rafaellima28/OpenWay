<?php
declare(strict_types=1);

/** Confere se o PHP conecta no banco: php scripts/testar_conexao.php */

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/config/config.php';
require BASE_PATH . '/config/database.php';

try {
    $pdo = conectar();
    $banco  = $pdo->query('SELECT DATABASE()')->fetchColumn();
    $locais = $pdo->query('SELECT COUNT(*) FROM locais')->fetchColumn();
    $admins = $pdo->query('SELECT COUNT(*) FROM administradores')->fetchColumn();

    echo "Conectado em $banco: $locais locais, $admins administradores." . PHP_EOL;
} catch (Throwable $erro) {
    fwrite(STDERR, 'Falhou: ' . $erro->getMessage() . PHP_EOL);
    exit(1);
}