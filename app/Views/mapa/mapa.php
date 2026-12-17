<?php
/**
 * Variáveis vindas do MapaController: $mapa, $camadas, $pontos, $destinos, $filtro,
 * $semPontos, $de, $para, $dadosJson, $iconeInterno.
 */
$larg = (int) $mapa['largura'];
$alt  = (int) $mapa['altura'];
$imagem = BASE_URL . '/assets/img/mapa/' . $mapa['imagem'];
?>
<div class="ini mapa">

    <header class="mapa-topo">
        <div>
            <h1 id="titulo" tabindex="-1">Mapa do campus</h1>
            <p class="mapa-intro">IFPE Igarassu. Veja banheiros, rampas, escadas, vagas PCD, pisos e o caminho da portaria até cada bloco.</p>
        </div>
    </header>

    <p class="ini-aviso" role="note">
        <?= icone('alerta') ?>
        <span><strong>Dados lidos da planta, ainda não verificados em campo.</strong> Medidas, inclinações e pisos serão confirmados no levantamento. Use como orientação e avise se algo estiver diferente.</span>
    </p>

<?php if ($semPontos !== ''): ?>
    <p class="ini-aviso" role="status">
        <?= icone('ajuda') ?>
        <span>Ainda não há pontos de “<?= e($semPontos) ?>” neste mapa. Mostrando todos os pontos.</span>
    </p>
<?php endif; ?>

    <div class="mapa-grade">

        <section class="mapa-principal" aria-labelledby="h-planta">
            <h2 id="h-planta" class="sr-only">Planta do campus</h2>

            <div class="mapa-filtros" role="group" aria-label="Mostrar no mapa">
<?php foreach ($camadas as $chave => $camada): ?>
<?php $ativa = $filtro === '' || $filtro === $chave; ?>
                <button class="mapa-chip" type="button" data-camada="<?= e($chave) ?>" aria-pressed="<?= $ativa ? 'true' : 'false' ?>" style="--cor: <?= e($camada['cor']) ?>">
                    <span class="mapa-chip-icone"><?= icone($camada['icone']) ?></span>
                    <span><?= e($camada['rotulo']) ?></span>
                </button>
<?php endforeach; ?>
                <button class="mapa-chip mapa-chip--caminhos" type="button" data-caminhos aria-pressed="true">
                    <span class="mapa-chip-icone"><?= icone('trajeto') ?></span>
                    <span>Passarelas</span>
                </button>
            </div>

            <div class="mapa-quadro" id="mapa-quadro" tabindex="0"
                 aria-label="Mapa do campus. Arraste para mover. Use as setas do teclado para mover e as teclas mais e menos para aproximar. A lista de pontos abaixo traz as mesmas informações em texto.">

                <svg id="mapa-svg" class="mapa-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 <?= $larg ?> <?= $alt ?>" role="group" aria-label="Planta do campus com pontos de acessibilidade">
                    <defs>
                        <pattern id="hachura-areia" width="14" height="14" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
                            <rect width="14" height="14" fill="#f3e3a8" fill-opacity=".55"/>
                            <line x1="0" y1="0" x2="0" y2="14" stroke="#8a6a12" stroke-width="3"/>
                        </pattern>
                    </defs>

                    <image href="<?= e($imagem) ?>" x="0" y="0" width="<?= $larg ?>" height="<?= $alt ?>" preserveAspectRatio="none"/>

                    <g id="camada-areas">
<?php foreach ($pontos as $id => $p): ?>
<?php if (!empty($p['area'])): ?>
                        <rect class="area" data-camada="<?= e($p['camada']) ?>" x="<?= (int) $p['area'][0] ?>" y="<?= (int) $p['area'][1] ?>" width="<?= (int) $p['area'][2] ?>" height="<?= (int) $p['area'][3] ?>" fill="url(#hachura-areia)" stroke="#8a6a12" stroke-width="2" stroke-dasharray="8 5"/>
<?php endif; ?>
<?php endforeach; ?>
                    </g>

                    <g id="camada-caminhos" aria-hidden="true"></g>
                    <g id="camada-rota" aria-hidden="true"></g>

                    <g id="camada-rotulos" aria-hidden="true">
<?php foreach ($destinos as $id => $d): ?>
<?php if (!empty($d[2])): ?>
                        <g class="rot" data-x="<?= (int) $d[2][0] ?>" data-y="<?= (int) $d[2][1] ?>" transform="translate(<?= (int) $d[2][0] ?> <?= (int) $d[2][1] ?>)">
                            <rect class="rot-fundo" x="0" y="-11" width="0" height="22" rx="11"/>
                            <text class="rot-texto" x="0" y="4" text-anchor="middle"><?= e($d[0]) ?></text>
                        </g>
<?php endif; ?>
<?php endforeach; ?>
                    </g>

                    <g id="camada-pontos">
<?php foreach ($pontos as $id => $p): ?>
<?php
    $camada = $camadas[$p['camada']];
    $oculto = $filtro !== '' && $filtro !== $p['camada'];
?>
                        <g class="pt<?= $oculto ? ' oculto' : '' ?>" data-ponto="<?= e((string) $id) ?>" data-camada="<?= e($p['camada']) ?>"
                           data-x="<?= (int) $p['x'] ?>" data-y="<?= (int) $p['y'] ?>"
                           transform="translate(<?= (int) $p['x'] ?> <?= (int) $p['y'] ?>) scale(1.6)"
                           role="button" tabindex="0" aria-pressed="false"
                           aria-label="<?= e($p['nome'] . ', ' . $camada['rotulo'] . '. Não verificado em campo.') ?>"
                           style="--cor: <?= e($camada['cor']) ?>">
                            <circle class="pt-toque" r="26"/>
                            <g class="pt-visual">
                                <circle class="pt-aro" r="22"/>
                                <circle class="pt-bola" r="17"/>
                                <g class="pt-icone" transform="translate(-10 -10) scale(0.8333)"><?= $iconeInterno($camada['icone']) ?></g>
                            </g>
                        </g>
<?php endforeach; ?>
                    </g>

                    <g id="camada-extremos" aria-hidden="true"></g>
                </svg>

                <div class="mapa-zoom" role="group" aria-label="Aproximar ou afastar">
                    <button type="button" id="zoom-mais" aria-label="Aproximar">+</button>
                    <button type="button" id="zoom-menos" aria-label="Afastar">−</button>
                    <button type="button" id="zoom-tudo" aria-label="Ver o campus inteiro"><?= icone('mapa') ?></button>
                </div>
            </div>

            <ul class="mapa-legenda" aria-label="Legenda do desenho">
                <li><span class="leg leg--rota"></span> Caminho escolhido</li>
                <li><span class="leg leg--passarela"></span> Passarelas cobertas e elevada</li>
                <li><span class="leg leg--areia"></span> Piso de areia compactada</li>
            </ul>

            <p class="mapa-fonte">Fonte: <?= e($mapa['fonte']) ?> Distâncias estimadas pela escala 1:250.</p>
        </section>

        <aside class="mapa-lateral" aria-label="Caminho e detalhes">

            <section class="ini-cartao" aria-labelledby="h-rota">
                <h2 id="h-rota">Caminho até o destino</h2>
                <div class="mapa-campos">
                    <label for="rota-de">De</label>
                    <select id="rota-de">
<?php foreach ($destinos as $id => $d): ?>
                        <option value="<?= e((string) $id) ?>"<?= $id === $de ? ' selected' : '' ?>><?= e($d[0]) ?></option>
<?php endforeach; ?>
                    </select>
                    <label for="rota-para">Para</label>
                    <select id="rota-para">
<?php foreach ($destinos as $id => $d): ?>
                        <option value="<?= e((string) $id) ?>"<?= $id === $para ? ' selected' : '' ?>><?= e($d[0]) ?></option>
<?php endforeach; ?>
                    </select>
                    <button class="ini-btn ini-btn--contorno" type="button" id="rota-inverter">Inverter</button>
                </div>

                <p id="rota-resumo" class="mapa-resumo" role="status" aria-live="polite"></p>
                <div id="rota-avisos"></div>
                <ol id="rota-passos" class="mapa-passos"></ol>
                <noscript><p class="mapa-vazio">Ative o JavaScript para ver o caminho passo a passo. A lista de pontos abaixo continua disponível.</p></noscript>
            </section>

            <section class="ini-cartao" id="ponto-detalhe" aria-labelledby="h-detalhe" aria-live="polite">
                <h2 id="h-detalhe">Detalhes do ponto</h2>
                <div id="ponto-corpo">
                    <p class="mapa-vazio">Toque ou clique em um ícone do mapa para ver o que a planta mostra naquele lugar.</p>
                </div>
            </section>

        </aside>
    </div>

    <section class="ini-cartao" aria-labelledby="h-lista">
        <h2 id="h-lista">Todos os pontos, em texto</h2>
<?php foreach ($camadas as $chave => $camada): ?>
<?php
    $itens = array_filter($pontos, static fn(array $p): bool => $p['camada'] === $chave);
    if ($itens === []) { continue; }
?>
        <h3 class="mapa-lista-titulo"><?= icone($camada['icone']) ?> <?= e($camada['rotulo']) ?></h3>
        <ul class="mapa-lista">
<?php foreach ($itens as $id => $p): ?>
            <li>
                <button class="mapa-item" type="button" data-ir="<?= e((string) $id) ?>">
                    <strong><?= e($p['nome']) ?></strong>
                    <small><?= e($p['local']) ?> · não verificado em campo</small>
                </button>
            </li>
<?php endforeach; ?>
        </ul>
<?php endforeach; ?>
    </section>

    <script type="application/json" id="mapa-dados"><?= $dadosJson ?></script>
</div>
