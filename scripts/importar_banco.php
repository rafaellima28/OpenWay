<?php
declare(strict_types=1);

const HOST     = '127.0.0.1';
const PORTA    = '3306';
const BANCO    = 'openway';
const APP_USER = 'openway';
const APP_PASS = 'openway123';

$senhaRoot = $argv[1] ?? null;
if ($senhaRoot === null) {
    fwrite(STDOUT, 'Senha do usuário root do MySQL (Enter se não tiver): ');
    $senhaRoot = rtrim((string) fgets(STDIN), "\r\n");
}

try {
    $pdo = new PDO(sprintf('mysql:host=%s;port=%s;charset=utf8mb4', HOST, PORTA), 'root', $senhaRoot, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (Throwable $e) {
    fwrite(STDERR, 'Não conectei como root: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$pdo->exec('CREATE DATABASE IF NOT EXISTS ' . BANCO . ' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$pdo->exec("CREATE USER IF NOT EXISTS '" . APP_USER . "'@'localhost' IDENTIFIED BY '" . APP_PASS . "'");
$pdo->exec("CREATE USER IF NOT EXISTS '" . APP_USER . "'@'127.0.0.1' IDENTIFIED BY '" . APP_PASS . "'");
$pdo->exec('GRANT ALL PRIVILEGES ON ' . BANCO . ".* TO '" . APP_USER . "'@'localhost'");
$pdo->exec('GRANT ALL PRIVILEGES ON ' . BANCO . ".* TO '" . APP_USER . "'@'127.0.0.1'");
$pdo->exec('FLUSH PRIVILEGES');
echo 'Banco e usuário prontos.' . PHP_EOL;

$pdo->exec('USE ' . BANCO);

$temColuna = static fn (string $coluna): bool => (bool) $pdo->query(
    "SELECT 1 FROM information_schema.columns
     WHERE table_schema = DATABASE() AND table_name = 'usuarios' AND column_name = '$coluna'"
)->fetchColumn();

$arquivos = [
    'schema.sql',
    'migracao_perfil_2026_12.sql',
    'seed.sql',
    'dados_teste_trajetos.sql',
    'mapa_pontos.sql',
];

foreach ($arquivos as $nome) {
    if ($nome === 'migracao_perfil_2026_12.sql' && $temColuna('sobrenome')) {
        echo "- $nome: já aplicada, pulei." . PHP_EOL;
        continue;
    }

    $sql = file_get_contents(dirname(__DIR__) . '/database/' . $nome);
    if ($sql === false) {
        fwrite(STDERR, "Não achei database/$nome" . PHP_EOL);
        exit(1);
    }

    try {
        $pdo->exec($sql);
        echo "- $nome: ok" . PHP_EOL;
    } catch (Throwable $e) {
        fwrite(STDERR, "- $nome: FALHOU: " . $e->getMessage() . PHP_EOL);
        exit(1);
    }
}

echo PHP_EOL . 'Pronto. Rode: php scripts/testar_conexao.php' . PHP_EOL;
