<?php
$itensMenu = [
    'inicio'   => ['Início',   'casa'],
    'mapa'     => ['Mapa',     'mapa'],
    'trajetos' => ['Trajetos', 'trajeto'],
    'ajuda'    => ['Ajuda',    'ajuda'],
    // TODO: mostrar só para quem está logado quando o perfil for ligado ao banco
    'perfil'   => ['Perfil',   'usuario'],
];
$paginaAtual = $paginaAtual ?? '';
?>
<nav class="menu" aria-label="Menu principal">
    <a class="menu-marca" href="<?= e(URL_INICIO) ?>">
        <img class="menu-marca-logo" src="<?= BASE_URL ?>/assets/img/logo.svg" width="48" height="47" alt="Logo">
        <span>
            <strong><?= e(APP_NOME) ?></strong>
            <small>IFPE Igarassu</small>
        </span>
    </a>

    <ul class="menu-lista">
<?php foreach ($itensMenu as $chave => [$rotulo, $icone]): ?>
        <li>
            <a class="menu-link" href="<?= e(url($chave)) ?>"<?= $paginaAtual === $chave ? ' aria-current="page"' : '' ?>>
                <?= icone($icone) ?>
                <span><?= e($rotulo) ?></span>
<?php if ($paginaAtual === $chave): ?>
                <span class="menu-indicador" aria-hidden="true"></span>
<?php endif; ?>
            </a>
        </li>
<?php endforeach; ?>
    </ul>

    <a class="ini-btn ini-btn--contorno menu-extra" href="<?= e(url('reportar')) ?>">
        <?= icone('alerta') ?>
        <span>Avisar um problema</span>
    </a>

        <?php if (usuarioLogado()): ?>
    <div class="menu-conta">
        <p class="menu-conta__nome">Olá, <strong><?= e((string) ($_SESSION['usuario_nome'] ?? '')) ?></strong></p>
        <form method="post" action="<?= e(url('sair')) ?>">
            <input type="hidden" name="csrf" value="<?= e(gerarCsrf()) ?>">
            <button class="ini-btn ini-btn--contorno" type="submit">Sair</button>
        </form>
    </div>
<?php else: ?>
    <div class="menu-acesso">
        <a class="ini-btn ini-btn--primario" href="<?= e(url('login')) ?>">Entrar</a>
        <a class="ini-btn ini-btn--contorno" href="<?= e(url('cadastro')) ?>">Cadastrar</a>
    </div>
<?php endif; ?>

    <p class="menu-rodape">Informações orientativas. Sempre confira a data de verificação.</p>
</nav>

<?php
if (!usuarioLogado()) {
    require BASE_PATH . '/app/Views/reportar/modal.php';
    require BASE_PATH . '/app/Views/auth/modal.php';
}
?>