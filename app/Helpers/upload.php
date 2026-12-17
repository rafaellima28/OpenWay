<?php

/**
 * Entrega de fotos guardadas em storage/uploads/<subpasta>/ (FORA da pasta pública).
 * No banco vai só o nome do arquivo: 32 letras/números (a-f e 0-9) + .jpg, .png ou .webp.
 */

function nomeFotoValido(string $nome): bool
{
    return preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $nome) === 1;
}

function caminhoFotoUpload(string $subpasta, string $nome): string
{
    return BASE_PATH . '/storage/uploads/' . $subpasta . '/' . $nome;
}

/**
 * Envia a imagem ao navegador. Só aceita nomes no formato acima,
 * então ninguém consegue pedir outro arquivo do servidor.
 */
function enviarFotoUpload(string $subpasta, string $nome): never
{
    $caminho = caminhoFotoUpload($subpasta, $nome);

    if (!nomeFotoValido($nome) || !is_file($caminho)) {
        responderTexto(404, 'Foto não encontrada.');
    }

    $tipos = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];

    header('Content-Type: ' . $tipos[pathinfo($nome, PATHINFO_EXTENSION)]);
    header('Content-Length: ' . filesize($caminho));
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, max-age=3600');
    readfile($caminho);
    exit;
}

function responderTexto(int $status, string $texto): never
{
    http_response_code($status);
    header('Content-Type: text/plain; charset=utf-8');
    echo $texto;
    exit;
}

/**
 * Grava a foto enviada SEM metadados (EXIF: GPS, modelo do celular, data e hora...).
 *
 * A imagem é decodificada e gravada de novo com a biblioteca GD: só os pixels passam para o
 * arquivo novo, então nada do original é copiado (nem trechos escondidos depois da imagem).
 * Antes disso aplica a rotação do EXIF, para a foto de celular não ficar de lado.
 *
 * Devolve false se não deu (GD ausente, imagem corrompida, grande demais ou erro ao gravar).
 */
function salvarFotoSemExif(string $origem, string $destino, string $mime): bool
{
    if (!extension_loaded('gd')) {
        return false;
    }

    $info = @getimagesize($origem);
    if ($info === false || ($info[0] * $info[1]) > FOTO_MAX_PIXELS) {
        return false;
    }

    $imagem = match ($mime) {
        'image/jpeg' => @imagecreatefromjpeg($origem),
        'image/png'  => @imagecreatefrompng($origem),
        'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($origem) : false,
        default      => false,
    };

    if ($imagem === false) {
        return false;
    }

    // Foto de celular vem "de lado" com um aviso de rotação no EXIF: gira os pixels antes de apagá-lo.
    if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
        $exif  = @exif_read_data($origem);
        $graus = match ((int) ($exif['Orientation'] ?? 1)) {
            3       => 180,
            6       => -90,
            8       => 90,
            default => 0,
        };

        if ($graus !== 0) {
            $girada = imagerotate($imagem, $graus, 0);
            if ($girada !== false) {
                $imagem = $girada;
            }
        }
    }

    if ($mime !== 'image/jpeg') {
        imagealphablending($imagem, false); // mantém a transparência de PNG e WebP
        imagesavealpha($imagem, true);
    }

    $gravou = match ($mime) {
        'image/jpeg' => imagejpeg($imagem, $destino, 85),
        'image/png'  => imagepng($imagem, $destino, 6),
        'image/webp' => imagewebp($imagem, $destino, 85),
        default      => false,
    };

    if (!$gravou) {
        @unlink($destino);
        return false;
    }

    return true;
}