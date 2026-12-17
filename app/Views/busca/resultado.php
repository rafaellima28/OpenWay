<?php
$total = count($resultados);
$mostrarFiltros = $q !== '' && !$erro && ($total > 0 || $tipo !== '');
$iconePorTipo = ['bloco' => 'predio', 'sala' => 'entrada'];
?>
<div class="ini">

    <header class="busca-topo">
        <h1 id="titulo" tabindex="-1">Resultados da busca</h1>

        <label class="busca-label" for="busca-q">Buscar por bloco, sala ou recurso</label>
        <form class="ini-busca busca-form" data-recentes role="search" action="<?= BASE_URL ?>/index.php" method="get">
            <input type="hidden" name="pagina" value="buscar">
            <?= icone('busca') ?>
            <input id="busca-q" name="q" type="search" maxlength="60" autocomplete="off"
                   placeholder="Buscar bloco, sala ou recurso (ex.: rampa)" value="<?= e($q) ?>">
            <button class="ini-btn ini-btn--primario ini-busca-btn" type="submit">Buscar</button>
        </form>

<?php if ($q !== '' && !$erro): ?>
        <p class="busca-resumo" role="status">
            <?= $total ?> <?= $total === 1 ? 'local encontrado' : 'locais encontrados' ?> para “<?= e($q) ?>”<?= $tipo !== '' ? ' · ' . e($tiposFiltro[$tipo]) : '' ?>
<?php if ($total >= 30): ?>
            · Mostrando os 30 primeiros. Digite mais letras para refinar.
<?php endif; ?>
        </p>
<?php endif; ?>
    </header>

<?php if ($q === ''): ?>
    <p class="busca-resumo" role="status">Digite o nome de um bloco, sala ou recurso (como rampa ou banheiro) para buscar.</p>

<?php elseif ($erro): ?>
    <p class="ini-aviso ini-aviso--urgente" role="alert">
        <?= icone('alerta') ?>
        <span><strong>Não foi possível buscar agora.</strong> Tente novamente em instantes.</span>
    </p>

<?php else: ?>

<?php if ($mostrarFiltros): ?>
    <nav class="busca-filtros" aria-label="Filtrar por tipo de local">
<?php foreach (['' => 'Todos'] + $tiposFiltro as $valor => $rotulo): ?>
<?php $ativo = $tipo === (string) $valor; ?>
        <a class="busca-chip<?= $ativo ? ' busca-chip--ativo' : '' ?>"
           href="<?= e(url('buscar', $valor === '' ? ['q' => $q] : ['q' => $q, 'tipo' => $valor])) ?>"<?= $ativo ? ' aria-current="true"' : '' ?>>
<?php if ($ativo): ?>
            <?= icone('check') ?>
<?php endif; ?>
            <span><?= e($rotulo) ?></span>
        </a>
<?php endforeach; ?>
    </nav>
<?php endif; ?>

<?php if ($total > 0): ?>
    <div class="busca-grade">

        <ul class="busca-lista">
<?php foreach ($resultados as $local): ?>
<?php
            $meta = array_filter([
                $local['tipo'] ?? '',
                !empty($local['bloco']) ? (!empty($local['origem_mapa']) ? 'Localização: ' : 'Bloco: ') . $local['bloco'] : '',
                !empty($local['andar']) ? 'Andar/Piso: ' . $local['andar'] : '',
            ]);
            $chaveIcone = !empty($local['categoria_mapa']) ? $local['categoria_mapa'] : strtolower((string) $local['tipo']);
            $iconeLocal = $iconePorTipo[$chaveIcone] ?? 'pin';
            $listaRecursos = !empty($local['origem_mapa']) ? [] : ($recursos[(int) $local['id']] ?? []);
?>
            <li class="busca-item">
                <div class="busca-item-topo">
                    <span class="busca-icone"><?= icone($iconeLocal) ?></span>

                    <div class="busca-texto">
                        <h2 class="busca-nome"><?= e($local['nome']) ?></h2>
<?php if ($meta): ?>
                        <p class="busca-meta"><?= e(implode(' · ', $meta)) ?></p>
<?php endif; ?>
                    </div>

                    <div class="busca-botoes">
<?php if (!empty($local['origem_mapa'])): ?>
                        <a class="ini-btn ini-btn--primario" href="<?= e(url('local', ['ponto' => $local['ponto_chave']])) ?>">
                            Ver ficha do local
                            <span class="sr-only"> de <?= e($local['nome']) ?></span>
                        </a>
                        <a class="ini-btn ini-btn--contorno" href="<?= e(url('mapa', ['ponto' => $local['ponto_chave']])) ?>">
<?php else: ?>
                        <a class="ini-btn ini-btn--primario" href="<?= e(url('local', ['id' => $local['id']])) ?>">
                            Ver ficha do local
                            <span class="sr-only"> de <?= e($local['nome']) ?></span>
                        </a>
                        <a class="ini-btn ini-btn--contorno" href="<?= e(url('mapa', ['local' => $local['id']])) ?>">
<?php endif; ?>
                            Ver no mapa<span class="sr-only"> de <?= e($local['nome']) ?></span>
                        </a>
                    </div>
                </div>

<?php if (!empty($local['descricao'])): ?>
                <p class="busca-descricao"><?= e($local['descricao']) ?></p>
<?php endif; ?>

<?php if ($recursosOk): ?>
<?php if ($listaRecursos): ?>
                <h3 class="busca-sub">Recursos de acessibilidade neste local</h3>
                <ul class="busca-recursos">
<?php foreach ($listaRecursos as $recurso): ?>
<?php
                    $st = $statusRecurso[$recurso['status_oficial']] ?? $statusRecurso['nao_verificado'];
                    $iconeRecurso = $categorias[$recurso['categoria']]['icone'] ?? 'pin';
                    $data = dataBancoParaTela($recurso['verificado_em'] ?? null);
?>
                    <li class="busca-recurso">
                        <span class="busca-recurso-nome">
                            <?= icone($iconeRecurso) ?>
                            <?= e($recurso['nome']) ?>
                        </span>
                        <span class="busca-recurso-status">
                            <span class="selo selo--<?= e($st[2]) ?>">
                                <?= icone($st[1]) ?>
                                <?= e($st[0]) ?>
                            </span>
<?php $verificadoEm = $recurso['verificado_em'] ?? null; require BASE_PATH . '/app/Views/local/_selo_verificacao.php'; ?>
<?php if ($data !== ''): ?>
                            <span class="busca-recurso-data">verificado em <?= e($data) ?></span>
<?php endif; ?>
                        </span>
                    </li>
<?php endforeach; ?>
                </ul>
<?php else: ?>
                <p class="busca-sem-recursos">Nenhum recurso de acessibilidade cadastrado neste local ainda.</p>
<?php endif; ?>
<?php endif; ?>
            </li>
<?php endforeach; ?>
        </ul>

        <aside class="busca-lateral" aria-label="Informações do campus">
            <section class="ini-cartao ini-contribua" aria-labelledby="h-contribua">
                <h2 id="h-contribua">Ajude a manter o guia atualizado</h2>
                <p>Encontrou um bebedouro quebrado ou uma rampa interditada? Avise para a equipe do campus.</p>
                <a class="ini-btn ini-btn--claro" href="<?= e(url('reportar')) ?>">Avisar um problema</a>
            </section>
        </aside>

    </div>

<?php else: ?>
    <section class="ini-cartao busca-vazio" aria-labelledby="h-vazio">
        <span class="busca-vazio-icone"><?= icone('busca') ?></span>
        <h2 id="h-vazio">Nenhum local encontrado para “<?= e($q) ?>”</h2>
        <p>Confira se o nome do bloco ou da sala está certo, ou tente buscar só pelo bloco.</p>
        <div class="busca-botoes busca-botoes--centro">
            <a class="ini-btn ini-btn--primario" href="<?= e(URL_MAPA) ?>">Ver tudo no mapa</a>
            <a class="ini-btn ini-btn--contorno" href="<?= e(URL_INICIO) ?>">Voltar ao início</a>
        </div>
    </section>
<?php endif; ?>

<?php endif; ?>

</div>