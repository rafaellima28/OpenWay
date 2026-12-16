<?php
declare(strict_types=1);

/**
 * Ponto de entrada do OpenWay.
 *
 * As telas disponíveis ficam listadas em config/rotas.php.
 * Exemplo: index.php?pagina=inicio
 */

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/config/config.php';
require BASE_PATH . '/config/database.php';
require BASE_PATH . '/app/Helpers/geral.php';
require BASE_PATH . '/app/Helpers/icones.php';
require BASE_PATH . '/app/Helpers/validacao.php';
require BASE_PATH . '/app/Helpers/upload.php';

spl_autoload_register(static function (string $classe): void {
    foreach (['Controllers', 'Models'] as $pasta) {
        $arquivo = BASE_PATH . "/app/$pasta/$classe.php";
        if (is_file($arquivo)) {
            require $arquivo;
            return;
        }
    }
});

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);

$rotas  = require BASE_PATH . '/config/rotas.php';
$pagina = is_string($_GET['pagina'] ?? null) ? $_GET['pagina'] : 'inicio';

if (!isset($rotas[$pagina])) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Página não encontrada.';
    exit;
}

[$controller, $metodo] = $rotas[$pagina];
(new $controller())->$metodo();