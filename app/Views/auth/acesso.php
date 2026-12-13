<?php
/**
 * Tela única de acesso: login e cadastro (designs "Login_OpenWay" e "Cadastro_OpenWay").
 *
 * Variáveis recebidas do AuthController:
 *   $csrf  string token de segurança dos formulários
 *   $tela  string cartão que aparece ao abrir: 'login' ou 'cadastro'
 *   $passo int    passo em que o cadastro abre (1 a 3)
 *
 * Os dois cartões ficam na mesma página e só um é exibido por vez (atributo
 * hidden). public/assets/js/auth.js faz a troca sem recarregar a página.
 *
 * Esta tela é uma página completa (não usa layouts/header.php) porque tem
 * fontes e fundo próprios: Nunito / Nunito Sans em vez da Plus Jakarta Sans do restante do site.
 */

/** @var string $tela */

$img = BASE_URL . '/assets/img/login';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $tela === 'cadastro' ? 'Cadastro' : 'Login' ?> · <?= e(APP_NOME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@800&amp;family=Nunito+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/global.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/auth.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/login.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/cadastro.css">
</head>
<body class="auth">

<div class="tela">

    <?php require __DIR__ . '/partials/apresentacao.php'; ?>

    <!-- Lado direito: formulários -->
    <div class="direita">

        <?php require __DIR__ . '/partials/cartao-login.php'; ?>

        <?php require __DIR__ . '/partials/cartao-cadastro.php'; ?>

        <?php require __DIR__ . '/partials/rodape.php'; ?>

    </div>

</div>

<script src="<?= BASE_URL ?>/assets/js/auth.js" defer></script>
<script src="<?= BASE_URL ?>/assets/js/cadastro.js" defer></script>
</body>
</html>
