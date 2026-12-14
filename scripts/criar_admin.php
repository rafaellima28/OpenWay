<?php
declare(strict_types=1);

/**
 * Cria (ou atualiza a senha de) um administrador da gestão.
 *
 * Uso, na pasta do projeto:
 *     php scripts/criar_admin.php
 *     php scripts/criar_admin.php "Nome da Pessoa" email@exemplo.com
 * A senha é sempre perguntada no terminal (não vai para o histórico) e guardada só como hash.
 * Só funciona pela linha de comando; a pasta scripts/ fica fora da pasta pública.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Rode este script pelo terminal.');
}

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/config/config.php';
require BASE_PATH . '/config/database.php';

function perguntar(string $texto, bool $oculto = false): string
{
    echo $texto;

    if ($oculto && DIRECTORY_SEPARATOR === '/' && function_exists('shell_exec')) {
        shell_exec('stty -echo 2>/dev/null');
        $resposta = (string) fgets(STDIN);
        shell_exec('stty echo 2>/dev/null');
        echo PHP_EOL;
    } else {
        $resposta = (string) fgets(STDIN);
    }

    return trim($resposta);
}

function falhar(string $mensagem): never
{
    fwrite(STDERR, "Erro: $mensagem" . PHP_EOL);
    exit(1);
}

$nome  = $argv[1] ?? perguntar('Nome: ');
$email = mb_strtolower($argv[2] ?? perguntar('E-mail: '));

if ($nome === '' || mb_strlen($nome) > 120) {
    falhar('informe um nome de até 120 caracteres.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    falhar('e-mail inválido.');
}

$senha = perguntar('Senha (mínimo 8 caracteres): ', true);
if (mb_strlen($senha) < 8) {
    falhar('a senha precisa ter pelo menos 8 caracteres.');
}
if ($senha !== perguntar('Repita a senha: ', true)) {
    falhar('as senhas não conferem.');
}

try {
    $pdo  = conectar();
    $hash = password_hash($senha, PASSWORD_DEFAULT);

    $busca = $pdo->prepare('SELECT id FROM administradores WHERE email = :email');
    $busca->execute([':email' => $email]);
    $id = $busca->fetchColumn();

    if ($id !== false) {
        $pdo->prepare('UPDATE administradores SET nome = :nome, senha_hash = :hash, ativo = 1 WHERE id = :id')
            ->execute([':nome' => $nome, ':hash' => $hash, ':id' => $id]);
        echo "Administrador já existia: nome e senha atualizados ($email)." . PHP_EOL;
    } else {
        $pdo->prepare('INSERT INTO administradores (nome, email, senha_hash) VALUES (:nome, :email, :hash)')
            ->execute([':nome' => $nome, ':email' => $email, ':hash' => $hash]);
        echo "Administrador criado ($email)." . PHP_EOL;
    }
} catch (Throwable $erro) {
    falhar('não foi possível acessar o banco. Confira o .env e se o schema.sql foi importado. (' . $erro->getMessage() . ')');
}