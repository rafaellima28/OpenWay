<?php
/**
 * Tela 8: trajeto passo a passo.
 *
 * Variáveis recebidas de TrajetoController::ver():
 *   $situacao  string  'ok', 'nao_encontrado' ou 'erro'
 *   (quando 'ok') $trajeto, $passos, $afetados (passos com recurso com problema/interditado), $estado
 */
$voltar = '<p><a class="traj-voltar" href="' . e(url('trajetos')) . '">' . icone('seta') . '<span>Voltar para trajetos</span></a></p>';
?>
<div class="traj">
<?php if ($situacao === 'nao_encontrado'): ?>
    <?= $voltar ?>
    <h1 class="traj-titulo" tabindex="-1" autofocus>Trajeto não encontrado</h1>
    <p class="traj-lead">Esse trajeto não existe ou não está mais publicado.</p>

<?php elseif ($situacao === 'erro'): ?>
    <?= $voltar ?>
    <h1 class="traj-titulo" tabindex="-1" autofocus>Não foi possível carregar agora</h1>
    <p class="traj-msg traj-msg--erro" role="alert"><?= icone('alerta') ?><span>Tente novamente em instantes.</span></p>

<?php else: ?>
<?php $selo = Trajeto::ESTADOS[$estado]; ?>
    <?= $voltar ?>

    <header class="traj-cab">
        <h1 class="traj-titulo" tabindex="-1" autofocus><?= e($trajeto['titulo']) ?></h1>
        <p class="traj-meta">De <?= e($trajeto['origem']) ?> até <?= e($trajeto['destino']) ?></p>
        <p><?php require __DIR__ . '/_selo.php'; ?></p>
        <p class="traj-cabmeta">
<?php if ($trajeto['verificado_em']): ?>
            Verificado em <?= e(dataBancoParaTela($trajeto['verificado_em'])) ?><?= $trajeto['verificado_por'] ? ' por ' . e($trajeto['verificado_por']) : '' ?>
<?php else: ?>
            Não verificado
<?php endif; ?>
        </p>
<?php if ($trajeto['resumo'] !== null && $trajeto['resumo'] !== ''): ?>
        <p class="traj-resumo"><?= e($trajeto['resumo']) ?></p>
<?php endif; ?>
    </header>

<?php if ($afetados !== []): ?>
    <section class="traj-alerta" aria-labelledby="alerta-titulo">
        <h2 id="alerta-titulo"><?= icone('alerta') ?><span>Atenção: há problema neste caminho</span></h2>
        <ul>
<?php foreach ($afetados as $a): ?>
            <li><a href="#passo-<?= (int) $a['posicao'] ?>">Passo <?= (int) $a['posicao'] ?>: <?= e($a['recurso_nome']) ?> (<?= e(Trajeto::STATUS_RECURSO[$a['recurso_status']]['texto'] ?? '') ?>)</a></li>
<?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<?php if ($passos === []): ?>
    <p class="traj-msg">Este trajeto ainda não tem passos publicados.</p>
<?php else: ?>
    <ol class="traj-passos" role="list">
<?php foreach ($passos as $n => $p): ?>
<?php
    $numero = $n + 1;
    $grav = $p['recurso_status'] !== null ? Trajeto::gravidade((string) $p['recurso_status']) : 0;
    $classePasso = $grav >= 3 ? ' traj-passo--interditado' : ($grav === 2 ? ' traj-passo--atencao' : '');
?>
        <li class="traj-passo<?= $classePasso ?>" id="passo-<?= $numero ?>">
            <span class="traj-num" aria-hidden="true"><?= $numero ?></span>
            <div class="traj-passo-corpo">
                <p class="traj-texto"><?= e($p['texto']) ?></p>

<?php if ($p['foto'] !== null && nomeFotoValido((string) $p['foto'])): ?>
                <figure class="traj-foto">
                    <img src="<?= e(url('foto-trajeto', ['arquivo' => $p['foto']])) ?>"
                         alt="<?= e($p['foto_alt'] ?: 'Foto do passo ' . $numero) ?>" loading="lazy">
                </figure>
<?php endif; ?>

<?php if ($p['aviso'] !== null && $p['aviso'] !== ''): ?>
                <p class="traj-aviso"><?= icone('alerta') ?><span><strong>Barreira:</strong> <?= e($p['aviso']) ?></span></p>
<?php endif; ?>

<?php if ($p['recurso_status'] !== null): ?>
<?php $selo = Trajeto::STATUS_RECURSO[$p['recurso_status']] ?? Trajeto::STATUS_RECURSO['nao_verificado']; ?>
                <p class="traj-recurso">
                    <!-- TODO: transformar o nome em link para a ficha do recurso (tela 4) -->
                    <span class="traj-recurso-nome"><?= e($p['recurso_nome']) ?></span>
                    <?php require __DIR__ . '/_selo.php'; ?>
                    <span class="traj-recurso-data"><?= $p['recurso_verificado_em'] ? 'Verificado em ' . e(dataBancoParaTela($p['recurso_verificado_em'])) : 'Não verificado' ?></span>
                </p>
<?php endif; ?>
            </div>
        </li>
<?php endforeach; ?>
    </ol>
<?php endif; ?>

    <section class="traj-fim" aria-labelledby="fim-titulo">
        <h2 id="fim-titulo">Você chegou ao destino</h2>
        <p><?= e($trajeto['destino']) ?></p>
        <div class="traj-acoes">
            <a class="traj-btn" href="<?= e(url('reportar')) ?>">Avisar um problema neste trecho</a>
            <a class="traj-btn traj-btn--secundario" href="<?= e(url('ajuda')) ?>">Pedir ajuda</a>
            <a class="traj-btn traj-btn--secundario" href="<?= e(url('trajetos')) ?>">Voltar para trajetos</a>
        </div>
    </section>
<?php endif; ?>
</div>