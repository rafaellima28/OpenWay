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