<?php
/**
 * Tela 7: lista de trajetos.
 *
 * Variáveis recebidas de TrajetoController::lista():
 *   $trajetos  array  trajetos ativos, já ordenados (sem problema primeiro)
 *   $erroBanco bool   true se o banco falhou
 */
?>
<div class="traj">
    <header class="traj-topo">
        <h1 class="traj-titulo" tabindex="-1" autofocus>Trajetos</h1>
        <p class="traj-lead">Caminhos do campus descritos passo a passo, com foto e aviso de barreiras. Confira sempre a data da verificação.</p>
    </header>

<?php if ($erroBanco): ?>
    <p class="traj-msg traj-msg--erro" role="alert"><?= icone('alerta') ?><span>Não foi possível carregar agora. Tente novamente em instantes.</span></p>

<?php elseif ($trajetos === []): ?>
    <section class="traj-vazio" aria-labelledby="vazio-titulo">
        <h2 id="vazio-titulo">Ainda não há trajetos publicados.</h2>
        <p>Eles dependem do levantamento feito no campus.</p>
        <p><a class="traj-btn" href="<?= e(url('ajuda')) ?>">Pedir ajuda</a></p>
    </section>

<?php else: ?>
    <ul class="traj-lista" role="list">
<?php foreach ($trajetos as $t): ?>
<?php $selo = Trajeto::ESTADOS[$t['estado']]; $passos = (int) $t['total_passos']; ?>
        <li class="traj-item">
            <a class="traj-link" href="<?= e(url('trajeto', ['id' => $t['id']])) ?>">
                <div class="traj-item-topo">
                    <h2 class="traj-nome"><?= e($t['titulo']) ?></h2>
                    <?php require __DIR__ . '/_selo.php'; ?>
                </div>
                <p class="traj-meta">De <?= e($t['origem']) ?> até <?= e($t['destino']) ?></p>
<?php if ($t['resumo'] !== null && $t['resumo'] !== ''): ?>
                <p class="traj-resumo"><?= e($t['resumo']) ?></p>
<?php endif; ?>
                <p class="traj-info">
                    <?= $passos ?> <?= $passos === 1 ? 'passo' : 'passos' ?> ·
                    <?= $t['verificado_em'] ? 'Verificado em ' . e(dataBancoParaTela($t['verificado_em'])) : 'Não verificado' ?>
                </p>
            </a>
        </li>
<?php endforeach; ?>
    </ul>
<?php endif; ?>

    <p class="traj-rodape"><a href="<?= e(URL_INICIO) ?>">Voltar ao início</a></p>
</div>