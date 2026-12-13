<?php
/**
 * Lado esquerdo das telas de login e cadastro (fundo decorativo + apresentação do OpenWay).
 * Usa a variável $img (pasta de imagens) definida pela tela que inclui este arquivo.
 */

/** @var string $img */

?>
    <!-- Decoração de fundo -->
    <img class="tela__arco" src="<?= $img ?>/arco.svg" alt="">
    <img class="tela__nuvem-topo" src="<?= $img ?>/nuvem-superior.png" alt="">
    <img class="tela__nuvens" src="<?= $img ?>/nuvens-campus.png" alt="">
    <img class="tela__campus" src="<?= $img ?>/campus.png" alt="Ilustração do campus do IFPE Igarassu">

    <!-- Lado esquerdo: apresentação -->
    <section class="apresentacao">

        <header class="marca">
            <img class="marca__simbolo" src="<?= $img ?>/logo.svg" alt="">
            <div>
                <p class="marca__nome">OpenWay</p>
                <p class="marca__local">IFPE Igarassu</p>
            </div>
        </header>

        <h1 class="destaque">
            <span class="destaque__linha">Seu caminho</span>
            <span class="destaque__linha destaque__linha--azul">começa aqui.</span>
        </h1>

        <p class="intro">
            Explore o campus do IFPE Igarassu com<br>
            mais <strong>autonomia, acessibilidade e inclusão.</strong>
        </p>

        <ul class="pontos">
            <li class="ponto">
                <img class="ponto__icone" src="<?= $img ?>/mapa.svg" alt="">
                <div>
                    <p class="ponto__titulo">Mapa interativo do campus</p>
                    <p class="ponto__texto">Encontre salas, setores e recursos acessíveis.</p>
                </div>
            </li>
            <li class="ponto">
                <img class="ponto__icone" src="<?= $img ?>/acessibilidade.svg" alt="">
                <div>
                    <p class="ponto__titulo">Recursos de acessibilidade</p>
                    <p class="ponto__texto">Veja a disponibilidade e o status dos recursos.</p>
                </div>
            </li>
            <li class="ponto">
                <img class="ponto__icone" src="<?= $img ?>/inclusao.svg" alt="">
                <div>
                    <p class="ponto__titulo">Mais inclusão no campus</p>
                    <p class="ponto__texto">Um IFPE mais acessível para todos.</p>
                </div>
            </li>
        </ul>

    </section>
