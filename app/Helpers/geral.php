<?php

/**
 * Escapa texto para exibir em HTML (evita XSS). Use em toda saída vinda de variável.
 */
function e(?string $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Grava o erro técnico em storage/logs/erro.log (o usuário vê só uma mensagem genérica).
 */
function registrarErro(Throwable $erro): void
{
    $linha = sprintf(
        "[%s] %s em %s:%d\n",
        date('Y-m-d H:i:s'),
        $erro->getMessage(),
        $erro->getFile(),
        $erro->getLine()
    );

    @file_put_contents(BASE_PATH . '/storage/logs/erro.log', $linha, FILE_APPEND | LOCK_EX);
}


/**
 * Monta o endereço de uma tela: url('mapa', ['categoria' => 'rampa'])
 */
function url(string $pagina, array $parametros = []): string
{
    return BASE_URL . '/index.php?' . http_build_query(['pagina' => $pagina] + $parametros);
}

/**
 * Data banco (YYYY-MM-DD)  em  DD/MM/YYYY. Devolve '' se vier vazia ou inválida
 */

function dataBancoParaTela(?string $bancoData):string

{
    if(($bancoData === null) || ($bancoData === '')){
        return '';
    }

    $time= strtotime($bancoData);
    return $time === false ? '' : date('d/m/Y', $time);
}


/* ---------- Acesso: quem é a pessoa e o que ela pode fazer ---------- */

/** Telas para onde o login/cadastro pode devolver a pessoa (nunca admin/*). */
const DESTINOS_PERMITIDOS = ['inicio', 'reportar/novo', 'buscar', 'local', 'trajetos', 'ajuda', 'perfil'];

/** Pessoa com conta e sessão aberta. */
function usuarioLogado(): bool
{
    return isset($_SESSION['usuario_id']) && is_int($_SESSION['usuario_id']);
}

/** Pessoa que escolheu "Continuar sem conta". */
function modoVisitante(): bool
{
    return ($_SESSION['modo_visitante'] ?? false) === true;
}

/** Pode abrir o aviso: tem conta ou escolheu seguir como visitante. */
function podeAvisar(): bool
{
    return usuarioLogado() || modoVisitante();
}

/**
 * Aceita só destinos da lista. Qualquer outra coisa (inclusive endereço externo) vira 'inicio'.
 */
function destinoSeguro(?string $pagina): string
{
    return in_array($pagina, DESTINOS_PERMITIDOS, true) ? $pagina : 'inicio';
}

/**
 * Endereço para onde levar a pessoa depois de entrar ou se cadastrar.
 * Use no AuthController quando o login real existir. Consome o destino guardado.
 */
function urlDepoisDoAcesso(): string
{
    $destino = destinoSeguro(is_string($_SESSION['voltar'] ?? null) ? $_SESSION['voltar'] : null);
    unset($_SESSION['voltar']);

    return url($destino);
}

/** A requisição é um POST? */
function metodoPost(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

/** O navegador pediu JSON (é o fetch do modal de login e cadastro)? */
function querJson(): bool
{
    return str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');
}

/* ---------- Banco: apoio às telas ---------- */

/**
 * Data/hora do banco em texto curto: "agora", "há 5 min", "há 3 h", "ontem", "há 4 dias" ou DD/MM/YYYY.
 */
function tempoRelativo(?string $dataHora, ?int $agora = null): string
{
    $momento = ($dataHora === null || $dataHora === '') ? false : strtotime($dataHora);
    if ($momento === false) {
        return '';
    }

    $segundos = ($agora ?? time()) - $momento;

    return match (true) {
        $segundos < 60         => 'agora',
        $segundos < 3600       => 'há ' . intdiv($segundos, 60) . ' min',
        $segundos < 86400      => 'há ' . intdiv($segundos, 3600) . ' h',
        $segundos < 2 * 86400  => 'ontem',
        $segundos < 30 * 86400 => 'há ' . intdiv($segundos, 86400) . ' dias',
        default                => date('d/m/Y', $momento),
    };
}