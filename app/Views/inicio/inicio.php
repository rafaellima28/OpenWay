<div class="ini">

<?php if (!empty($avisos)): ?>
    <section class="ini-avisos" aria-label="Avisos do campus">
<?php foreach ($avisos as $aviso): ?>
        <p class="ini-aviso<?= ($aviso['nivel'] ?? '') === 'urgente' ? ' ini-aviso--urgente' : '' ?>">
            <?= icone('alerta') ?>
            <span><strong><?= e($aviso['titulo'] ?? '') ?></strong> <?= e($aviso['texto'] ?? '') ?></span>
        </p>
<?php endforeach; ?>
    </section>
<?php endif; ?>

    <header class="ini-topo">
        <div>
            <p class="ini-saudacao"><?= e($saudacao) ?></p>
            <h1 id="titulo" tabindex="-1">Do que você precisa agora?</h1>
        </div>

        <form class="ini-busca" data-recentes role="search" action="<?= BASE_URL ?>/index.php" method="get">
            <input type="hidden" name="pagina" value="buscar">
            <?= icone('busca') ?>
            <label class="sr-only" for="busca-q">Buscar bloco, sala ou recurso</label>
            <input id="busca-q" name="q" type="search" maxlength="60" autocomplete="off" placeholder="Buscar bloco, sala ou recurso (ex.: rampa)">
            <button class="ini-btn ini-btn--primario ini-busca-btn" type="submit">Buscar</button>
        </form>
    </header>

    <div class="ini-grade">
        <div class="ini-principal">

            <section aria-labelledby="h-atalhos">
                <h2 id="h-atalhos" class="sr-only">Atalhos por necessidade</h2>
                <ul class="ini-atalhos">
<?php foreach ($categorias as $chave => $categoria): ?>
<?php if (!empty($categoria['atalho'])): ?>
                    <li>
                        <a class="ini-atalho" href="<?= e(url('recursos', ['categoria' => $chave])) ?>">
                            <span class="ini-atalho-icone"><?= icone($categoria['icone']) ?></span>
                            <span><?= e($categoria['rotulo']) ?></span>
                        </a>
                    </li>
<?php endif; ?>
<?php endforeach; ?>
                    <li>
                        <a class="ini-atalho ini-atalho--destaque" href="<?= e(URL_MAPA) ?>">
                            <span class="ini-atalho-icone"><?= icone('mapa') ?></span>
                            <span>Ver tudo no mapa</span>
                        </a>
                    </li>
                </ul>
            </section>

            <section class="ini-cartao" aria-labelledby="h-mapa">
                <h2 id="h-mapa">Mapa do campus</h2>
                <div class="ini-mapa-mini">
                    <svg class="ini-mapa-mini-svg" viewBox="0 0 <?= (int) $mapa['largura'] ?> <?= (int) $mapa['altura'] ?>" role="group" aria-label="Prévia da planta do campus IFPE Igarassu com os pontos de acessibilidade">
                        <image href="<?= BASE_URL ?>/assets/img/mapa/planta-baixa-test.webp" width="<?= (int) $mapa['largura'] ?>" height="<?= (int) $mapa['altura'] ?>" preserveAspectRatio="none"/>
<?php foreach ($mapa['pontos'] as $ponto): ?>
<?php if (isset($ponto['x'], $ponto['y'], $mapa['camadas'][$ponto['camada']])): ?>
                        <a href="<?= e(url('mapa', ['categoria' => $ponto['camada']])) ?>">
<?php $comAviso = (int) ($ponto['avisos'] ?? 0) > 0; ?>
                            <title><?= e($ponto['nome'] . ($comAviso ? ' (com aviso de problema)' : '')) ?></title>
                            <circle cx="<?= (int) $ponto['x'] ?>" cy="<?= (int) $ponto['y'] ?>" r="<?= $comAviso ? 36 : 30 ?>" fill="<?= e($mapa['camadas'][$ponto['camada']]['cor']) ?>" stroke="<?= $comAviso ? '#b3261e' : '#fff' ?>" stroke-width="<?= $comAviso ? 14 : 8 ?>"/>
                        </a>
<?php endif; ?>
<?php endforeach; ?>
                    </svg>
                </div>
                <p class="ini-mapa-texto">Toque em um ponto para ver só aquele tipo de recurso, ou abra o mapa completo para traçar o caminho. Dados lidos da planta, ainda não verificados em campo.</p>
                <a class="ini-btn ini-btn--contorno" href="<?= e(URL_MAPA) ?>">Abrir mapa</a>
            </section>

            <div class="ini-acoes">
                <a class="ini-btn ini-btn--primario" href="<?= e(url('ajuda')) ?>">
                    <?= icone('ajuda') ?>
                    <span>Pedir ajuda</span>
                </a>
                <a class="ini-btn ini-btn--contorno" href="<?= e(url('reportar')) ?>">
                    <?= icone('alerta') ?>
                    <span>Avisar um problema</span>
                </a>
            </div>
        </div>

        <aside class="ini-lateral" aria-label="Informações do campus">

            <section class="ini-cartao" aria-labelledby="h-recursos">
                <h2 id="h-recursos">Recursos do campus</h2>
                <ul class="ini-recursos">
<?php foreach ($categorias as $chave => $categoria): ?>
                    <li>
                        <a class="ini-recurso" href="<?= e(url('recursos', ['categoria' => $chave])) ?>">
                            <?= icone($categoria['icone']) ?>
                            <span><?= e($categoria['rotulo']) ?></span>
                            <?= icone('chevron', 'ini-recurso-seta') ?>
                        </a>
                    </li>
<?php endforeach; ?>
                </ul>
            </section>

            <section class="ini-cartao" aria-labelledby="h-atividade">
                <h2 id="h-atividade">Atividade recente</h2>
<?php if (empty($atividades)): ?>
                <p class="ini-vazio">Ainda não há atividade. Quando alguém avisar um problema, ele aparece aqui.</p>
<?php else: ?>
                <ul class="ini-atividades">
<?php foreach ($atividades as $atividade): ?>
                    <li>
                        <?= icone($atividade['icone'] ?? 'alerta') ?>
                        <span>
                            <?= e($atividade['texto'] ?? '') ?>
                            <small><?= e($atividade['quando'] ?? '') ?></small>
                        </span>
                    </li>
<?php endforeach; ?>
                </ul>
<?php endif; ?>
            </section>

            <section class="ini-cartao ini-contribua" aria-labelledby="h-contribua">
                <h2 id="h-contribua">Ajude a manter o guia atualizado</h2>
                <p>Encontrou um bebedouro quebrado ou uma rampa interditada? Avise para a equipe do campus.</p>
                <a class="ini-btn ini-btn--claro" href="<?= e(url('reportar')) ?>">Avisar um problema</a>
            </section>

        </aside>
    </div>
</div>