<?php
$layoutApp = ($layout ?? '') === 'app';
$comAcesso = $layoutApp && !usuarioLogado(); // mesma regra de layouts/menu.php
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($tituloPagina ?? APP_NOME) ?> · <?= e(APP_NOME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/global.css">
<?php if ($layoutApp): ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/menu.css">
<?php endif; ?>

<?php if ($comAcesso): ?>
    <!-- Janela de login e cadastro -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@800&amp;family=Nunito+Sans:wght@400;600;700;800&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/auth.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/login.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/cadastro.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/acesso-modal.css">
<?php endif; ?>


<?php foreach (($css ?? []) as $arquivoCss): ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/<?= e($arquivoCss) ?>">
<?php endforeach; ?>
</head>
<body<?= $layoutApp ? ' class="com-menu"' : '' ?>>
<?php if ($layoutApp): ?>
<a class="pular-conteudo" href="#conteudo">Pular para o conteúdo</a>
<?php require BASE_PATH . '/app/Views/layouts/menu.php'; ?>
<main id="conteudo" class="app-main">
<?php else: ?>
<main class="pagina">
<?php endif; ?>