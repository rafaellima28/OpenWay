<?php

$tipos = [
    'bloco' => 'Bloco',
    'sala' => 'Sala',
    'area_externa' => 'Área externa',
    'portaria' => 'Portaria',
    'entrada' => 'Entrada',
    'banheiro' => 'Banheiros',
    'rampa' => 'Rampa',
    'vaga_pcd' => 'Vaga PCD',
    'escada' => 'Escada',
    'atencao' => 'Ponto de atenção',
    'piso_areia' => 'Piso de areia',
];

$tipoChave = $local['tipo'] ?? '';

$tipoLocal = $tipos[$tipoChave] ?? 'Local';

$icones = [
    'bloco' => 'predio',
    'sala' => 'entrada',
    'area_externa' => 'mapa',
    'portaria' => 'pin',
    'entrada' => 'entrada',
    'banheiro' => 'banheiro',
    'rampa' => 'rampa',
    'vaga_pcd' => 'vaga_pcd',
    'escada' => 'escada',
    'atencao' => 'alerta',
    'piso_areia' => 'piso_areia',
];

$iconeLocal = $icones[$tipoChave] ?? 'pin';

?>

<div class="ini ficha">

<?php if ($erro): ?>

    <section class="ini-cartao ficha-estado" role="alert">
        <?= icone('alerta') ?>
        <h1>Não foi possível carregar o local</h1>
        <p>Tente novamente em instantes.</p>
        <a class="ini-btn ini-btn--primario" href="<?= e(url('buscar')) ?>">
            Voltar à busca
        </a>
    </section>

<?php elseif ($local === null): ?>

    <section class="ini-cartao ficha-estado">
        <?= icone('busca') ?>
        <h1>Local não encontrado</h1>
        <p>Esse local não existe ou não está disponível no momento.</p>
        <a class="ini-btn ini-btn--primario" href="<?= e(url('inicio')) ?>">
            Voltar ao início
        </a>
    </section>

<?php else: ?>

    <a class="ficha-voltar" href="<?= e(url('buscar')) ?>">
        <?= icone('chevron') ?>
        Voltar à busca
    </a>

    <header class="ficha-cabecalho">
        <span class="ficha-icone">
            <?= icone($iconeLocal) ?>
        </span>

        <div>
            <span class="ficha-etiqueta"><?= e($tipoLocal) ?></span>
            <h1 id="titulo" tabindex="-1"><?= e($local['nome']) ?></h1>
            <p>Informações sobre este ambiente do campus.</p>
        </div>
    </header>

    <section class="ini-cartao ficha-secao" aria-labelledby="ficha-info">
        <div class="ficha-secao-titulo">
            <h2 id="ficha-info">Informações do local</h2>
        </div>

        <dl class="ficha-dados">

            <?php if (!empty($local['bloco'])): ?>
                <div>
                    <dt><?= !empty($local['origem_mapa']) ? 'Localização' : 'Bloco' ?></dt>
                    <dd><?= e($local['bloco']) ?></dd>
                </div>
            <?php endif; ?>

            <?php if (!empty($local['andar'])): ?>
                <div>
                    <dt><?= !empty($local['origem_mapa']) ? 'Piso' : 'Andar' ?></dt>
                    <dd><?= e($local['andar']) ?></dd>
                </div>
            <?php endif; ?>

            <div>
                <dt><?= !empty($local['origem_mapa']) ? 'Categoria do ponto' : 'Tipo de ambiente' ?></dt>
                <dd><?= e($tipoLocal) ?></dd>
            </div>

        </dl>

        <?php if (!empty($local['descricao'])): ?>
            <div class="ficha-descricao">
                <h3>Descrição</h3>
                <p><?= nl2br(e($local['descricao'])) ?></p>
            </div>
        <?php endif; ?>
    </section>

    <section class="ficha-secao" aria-labelledby="ficha-recursos">
        <div class="ficha-secao-titulo">
            <div>
                <h2 id="ficha-recursos">Recursos de acessibilidade</h2>
                <p>Recursos cadastrados neste ambiente.</p>
            </div>

            <span class="ficha-contagem">
                <?= count($recursos) ?>
                <?= count($recursos) === 1 ? 'recurso' : 'recursos' ?>
            </span>
        </div>

        <?php if ($recursos === []): ?>

            <div class="ini-cartao ficha-vazio">
                <?= icone('ajuda') ?>
                <h3>Nenhum recurso cadastrado</h3>
                <p>
                    Ainda não existem recursos de acessibilidade
                    registrados para este local.
                </p>
            </div>

        <?php else: ?>

            <div class="ficha-recursos">

                <?php foreach ($recursos as $recurso): ?>

                    <?php
                    $categoria = $categorias[$recurso['categoria']] ?? null;
                    $status = $statusRecurso[$recurso['status_oficial']]
                        ?? $statusRecurso['nao_verificado'];

                    $dataVerificacao = dataBancoParaTela(
                        $recurso['verificado_em'] ?? null
                    );

                    $iconeRecurso = $categoria['icone'] ?? 'pin';
                    ?>

                    <article class="ini-cartao ficha-recurso-card">

                        <div class="ficha-recurso-icone">
                            <?= icone($iconeRecurso) ?>
                        </div>

                        <div class="ficha-recurso-conteudo">
                            <span class="ficha-etiqueta">
                                <?= e($categoria['rotulo'] ?? 'Recurso de acessibilidade') ?>
                            </span>

                            <h3><?= e($recurso['nome']) ?></h3>

                            <span class="selo selo--<?= e($status[2]) ?>">
                                <?= icone($status[1]) ?>
                                <?= e($status[0]) ?>
                            </span>

                            <?php
                            $verificadoEm = $recurso['verificado_em'] ?? null;
                            require BASE_PATH . '/app/Views/local/_selo_verificacao.php';
                            ?>

                            <?php if ($dataVerificacao !== ''): ?>
                                <small>
                                    Verificado em <?= e($dataVerificacao) ?>
                                </small>
                            <?php endif; ?>
                        </div>

                        <a
                            class="ini-btn ini-btn--contorno"
                            href="<?= e(url('recurso', ['id' => $recurso['id']])) ?>"
                        >
                            Ver detalhes
                            <span class="sr-only">
                                de <?= e($recurso['nome']) ?>
                            </span>
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>
    </section>

    <div class="ficha-acoes">
        <a class="ini-btn ini-btn--primario" href="<?= e(url('buscar')) ?>">
            Voltar à busca
        </a>
    </div>

<?php endif; ?>

</div>