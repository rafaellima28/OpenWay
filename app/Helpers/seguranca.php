<?php
declare(strict_types=1);

/**
 * Segurança da conexão: HTTPS e cabeçalhos de resposta.
 *
 * Usado por public/index.php, antes de session_start():
 *     forcarHttps();
 *     enviarCabecalhosSeguranca();
 *     ... session_start(['cookie_secure' => requisicaoHttps(), ...]);
 *
 * Configuração no .env (veja .env.example):
 *   FORCAR_HTTPS=0|1   1 = redireciona http:// para https:// e liga o HSTS (use só no site publicado)
 *   CONFIAR_PROXY=0|1  1 = a hospedagem termina o HTTPS num proxy e avisa por X-Forwarded-Proto
 *
 * No computador local deixe os dois em 0: nada é redirecionado e nenhum cookie exige HTTPS.
 */

/**
 * A requisição chegou por HTTPS?
 * Só acredita em X-Forwarded-Proto se CONFIAR_PROXY=1 (senão qualquer pessoa poderia forjar o cabeçalho).
 */
function requisicaoHttps(): bool
{
    $https = strtolower((string) ($_SERVER['HTTPS'] ?? ''));
    if ($https !== '' && $https !== 'off') {
        return true;
    }

    if ((int) ($_SERVER['SERVER_PORT'] ?? 0) === 443) {
        return true;
    }

    if (env('CONFIAR_PROXY', '0') === '1') {
        // Proxies podem mandar uma lista ("https, http"): vale o primeiro valor.
        $encaminhado = strtolower(trim(explode(',', (string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''))[0]));

        return $encaminhado === 'https';
    }

    return false;
}

/**
 * Com FORCAR_HTTPS=1, manda quem entrou por http:// para a mesma página em https://.
 * Não faz nada no terminal (CLI) nem quando FORCAR_HTTPS está desligado.
 */
function forcarHttps(): void
{
    if (PHP_SAPI === 'cli' || env('FORCAR_HTTPS', '0') !== '1' || requisicaoHttps()) {
        return;
    }

    // O Host vem do navegador e pode ser forjado: só aceita um nome de servidor bem formado.
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    if (preg_match('/^[a-z0-9]([a-z0-9.-]*[a-z0-9])?(:\d{1,5})?$/', $host) !== 1) {
        $host = strtolower((string) ($_SERVER['SERVER_NAME'] ?? ''));
    }

    // Se não há nome de servidor confiável, não redireciona (melhor do que enviar para um endereço inventado).
    if ($host === '') {
        return;
    }

    // Tira a porta do HTTP (ex.: 8080); o HTTPS usa a porta padrão.
    $host = preg_replace('/:\d{1,5}$/', '', $host) ?? $host;

    $caminho = (string) ($_SERVER['REQUEST_URI'] ?? '/');
    if ($caminho === '' || $caminho[0] !== '/' || str_starts_with($caminho, '//')) {
        $caminho = '/';
    }
    // Sem quebras de linha: evita injeção de cabeçalho.
    $caminho = str_replace(["\r", "\n"], '', $caminho);

    // 301 para leitura; 308 mantém o método (um POST não vira GET e não perde os dados).
    $status = in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true) ? 301 : 308;

    header('Location: https://' . $host . $caminho, true, $status);
    exit;
}

/**
 * Cabeçalhos de segurança de todas as respostas.
 *
 * A política de conteúdo (CSP) é rígida para scripts: só os arquivos do próprio site.
 * Por isso NÃO use <script> com código escrito na página nem atributos onclick=.
 * (<script type="application/json"> com dados é permitido: o navegador não o executa.)
 * Estilos aceitam "inline" porque o mapa usa style="--cor: ..." nos botões.
 */
function enviarCabecalhosSeguranca(): void
{
    if (PHP_SAPI === 'cli' || headers_sent()) {
        return;
    }

    header_remove('X-Powered-By');

    $csp = [
        "default-src 'self'",
        "script-src 'self'",
        "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
        "font-src 'self' https://fonts.gstatic.com",
        "img-src 'self' data:",
        "connect-src 'self'",
        "object-src 'none'",
        "base-uri 'self'",
        "form-action 'self'",
        "frame-ancestors 'none'",
    ];

    header('Content-Security-Policy: ' . implode('; ', $csp));
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    // O OpenWay nunca usa a localização, a câmera nem o microfone do aparelho.
    header('Permissions-Policy: geolocation=(), camera=(), microphone=(), payment=()');
    header('Cross-Origin-Opener-Policy: same-origin');

    // HSTS: o navegador passa a exigir HTTPS neste site por 1 ano. Só vale (e só é enviado) em HTTPS.
    if (env('FORCAR_HTTPS', '0') === '1' && requisicaoHttps()) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}