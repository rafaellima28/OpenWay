<?php
$categoria = $categorias[$recurso['categoria']] ?? null;

$status = $statusRecurso[$recurso['status_oficial']]
    ?? $statusRecurso['nao_verificado'];

$iconeRecurso = $categoria['icone'] ?? 'pin';

$dataVerificacao = dataBancoParaTela(
    $recurso['verificado_em'] ?? null
);

$medidas = [];

if (!empty($recurso['medidas'])) {
    $medidas = json_decode($recurso['medidas'], true);

    if (!is_array($medidas)) {
        $medidas = [];
    }
}

$tiposLocal = [
    'bloco' => 'Bloco',
    'sala' => 'Sala',
    'area_externa' => 'Área externa',
    'portaria' => 'Portaria',
];

?>

<div class="ini ficha">

<?php if ($erro): ?>

    <section class="ini-cartao ficha-estado" role="alert">
        <?= icone('alerta') ?>
        <h1>Não foi possível carregar o recurso</h1>
        <p>Tente novamente em instantes.</p>
        <a class="ini-btn ini-btn--primario" href="<?= e(url('inicio')) ?>">
            Voltar ao início
        </a>
    </section>

<?php elseif ($recurso === null): ?>

    <section class="ini-cartao ficha-estado">
        <?= icone('busca') ?>
        <h1>Recurso não encontrado</h1>
        <p>Esse recurso não existe ou não está disponível.</p>
        <a class="ini-btn ini-btn--primario" href="<?= e(url('inicio')) ?>">
            Voltar ao início
        </a>
    </section>

<?php else: ?>

    <a
        class="ficha-voltar"
        href="<?= e(url('local', ['id' => $recurso['local_id']])) ?>"
    >
        <?= icone('chevron') ?>
        Voltar à ficha do local
    </a>

    <header class="ficha-cabecalho">
        <span class="ficha-icone">
            <?= icone($iconeRecurso) ?>
        </span>

        <div>
            <?php if ($categoria !== null): ?>
                <a class="ficha-etiqueta" href="<?= e(url('recursos', ['categoria' => $recurso['categoria']])) ?>">
                    <?= e($categoria['rotulo']) ?>
                </a>
            <?php else: ?>
                <span class="ficha-etiqueta">Recurso de acessibilidade</span>
            <?php endif; ?>

            <h1 id="titulo" tabindex="-1">
                <?= e($recurso['nome']) ?>
            </h1>

            <span class="selo selo--<?= e($status[2]) ?>">
                <?= icone($status[1]) ?>
                <?= e($status[0]) ?>
            </span>

            <?php
            $verificadoEm = $recurso['verificado_em'] ?? null;
            require BASE_PATH . '/app/Views/local/_selo_verificacao.php';
            ?>
        </div>
    </header>

    <section class="ini-cartao ficha-secao" aria-labelledby="recurso-local">
        <h2 id="recurso-local">Onde encontrar</h2>

        <div class="ficha-local-vinculado">
            <span class="ficha-icone ficha-icone--pequeno">
                <?= icone('predio') ?>
            </span>

            <div>
                <strong><?= e($recurso['local_nome']) ?></strong>

                <p>
                    <?= e($tiposLocal[$recurso['local_tipo']] ?? 'Local') ?>

                    <?php if (!empty($recurso['bloco'])): ?>
                        · Bloco <?= e($recurso['bloco']) ?>
                    <?php endif; ?>

                    <?php if (!empty($recurso['andar'])): ?>
                        · <?= e($recurso['andar']) ?>
                    <?php endif; ?>
                </p>
            </div>

            <a
                class="ini-btn ini-btn--contorno"
                href="<?= e(url('local', ['id' => $recurso['local_id']])) ?>"
            >
                Ver local
            </a>
        </div>
    </section>

    <section class="ini-cartao ficha-secao" aria-labelledby="recurso-descricao">
        <h2 id="recurso-descricao">Descrição do recurso</h2>

        <?php if (!empty($recurso['descricao'])): ?>
            <p><?= nl2br(e($recurso['descricao'])) ?></p>
        <?php else: ?>
            <p class="ficha-texto-secundario">
                Ainda não existe uma descrição cadastrada para este recurso.
            </p>
        <?php endif; ?>
    </section>

    <section class="ini-cartao ficha-secao" aria-labelledby="recurso-caracteristicas">
        <h2 id="recurso-caracteristicas">Características e medidas</h2>

        <?php if (!empty($recurso['piso'])): ?>
            <div class="ficha-caracteristica">
                <span>Tipo de piso</span>
                <strong><?= e($recurso['piso']) ?></strong>
            </div>
        <?php endif; ?>

        <?php if ($medidas !== []): ?>

            <?php foreach ($medidas as $chave => $valor): ?>

                <?php if (is_scalar($valor) && (string) $valor !== ''): ?>

                    <div class="ficha-caracteristica">
                        <span>
                            <?= e(ucfirst(str_replace('_', ' ', (string) $chave))) ?>
                        </span>

                        <strong><?= e((string) $valor) ?></strong>
                    </div>

                <?php endif; ?>

            <?php endforeach; ?>

        <?php endif; ?>

        <?php if (empty($recurso['piso']) && $medidas === []): ?>
            <p class="ficha-texto-secundario">
                As características deste recurso ainda não foram cadastradas.
            </p>
        <?php endif; ?>
    </section>

    <section class="ini-cartao ficha-secao" aria-labelledby="recurso-verificacao">
        <h2 id="recurso-verificacao">Verificação de acessibilidade</h2>

        <div class="ficha-verificacao">
            <span class="selo selo--<?= e($status[2]) ?>">
                <?= icone($status[1]) ?>
                <?= e($status[0]) ?>
            </span>

            <?php if ($dataVerificacao !== ''): ?>
                <p>Última verificação: <?= e($dataVerificacao) ?></p>
            <?php else: ?>
                <p>Este recurso ainda não possui uma data de verificação registrada.</p>
            <?php endif; ?>

            <?php if (Local::verificacaoVencida($recurso['verificado_em'] ?? null)): ?>
                <div class="ini-aviso" role="status">
                    <?= icone('relogio') ?>
                    <span>
                        <strong>Verificação antiga.</strong>
                        Esta informação foi conferida há
                        <?= (int) Local::diasDesdeVerificacao($recurso['verificado_em']) ?> dias
                        (o ideal é menos de <?= (int) DIAS_VERIFICACAO_ANTIGA ?>).
                        Confirme no local antes de depender dela e, se estiver diferente,
                        <a href="<?= e(url('reportar')) ?>">avise a equipe</a>.
                    </span>
                </div>
            <?php endif; ?>
        </div>

        <p class="ficha-nota">
            As informações são orientativas e devem ser confirmadas
            presencialmente quando necessário.
        </p>
    </section>

    <div class="ficha-acoes">
        <a
            class="ini-btn ini-btn--primario"
            href="<?= e(url('local', ['id' => $recurso['local_id']])) ?>"
        >
            Voltar ao local
        </a>
    </div>

<?php endif; ?>

</div>