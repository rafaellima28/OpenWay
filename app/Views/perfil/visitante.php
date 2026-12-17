<?php
/**
 * Estado visitante da tela Meu perfil.
 * Os botões utilizam o fluxo de autenticação existente e retornam ao perfil.
 */
$imgVisitante = BASE_URL . '/assets/img/perfil/visitante/';
?>

<div class="pfv">
    <header class="pfv-topo">
        <h1>Meu <span>perfil</span></h1>
        <p>Entre na sua conta para gerenciar seus dados e acompanhar sua participação no OpenWay.</p>
    </header>

    <section class="pfv-acesso" aria-labelledby="pfv-acesso-titulo">
        <img
            class="pfv-acesso__ilustracao"
            src="<?= e($imgVisitante) ?>ilustracao-perfil-mobilidade.svg"
            width="260"
            height="200"
            alt=""
        >

        <h2 id="pfv-acesso-titulo">Acesse sua conta para explorar todos os recursos</h2>
        <p>
            Ao entrar ou criar uma conta no OpenWay IFPE Igarassu, você terá acesso completo a
            todas as ferramentas de acessibilidade e mobilidade do campus.
        </p>

        <div class="pfv-acesso__botoes">
            <a class="pfv-botao pfv-botao--primario"
               href="<?= e(url('login', ['voltar' => 'perfil'])) ?>">
                Entrar
            </a>
            <a class="pfv-botao pfv-botao--contorno"
               href="<?= e(url('cadastro', ['voltar' => 'perfil'])) ?>">
                Criar conta
            </a>
        </div>
    </section>

    <section class="pfv-recursos" aria-label="Recursos disponíveis no OpenWay">
        <article class="pfv-recurso">
            <span class="pfv-recurso__icone">
                <img src="<?= e($imgVisitante) ?>estrela.svg" width="27" height="26" alt="">
            </span>
            <h2>Rotas favoritas</h2>
            <p>Salve seus trajetos acessíveis preferidos pelo campus para acesso rápido.</p>
        </article>

        <article class="pfv-recurso">
            <span class="pfv-recurso__icone">
                <img src="<?= e($imgVisitante) ?>alerta.svg" width="27" height="25" alt="">
            </span>
            <h2>Relatos no campus</h2>
            <p>Reporte obstáculos, pisos irregulares ou problemas de sinalização e acompanhe o status.</p>
        </article>

        <article class="pfv-recurso">
            <span class="pfv-recurso__icone">
                <img src="<?= e($imgVisitante) ?>acessibilidade.svg" width="27" height="27" alt="">
            </span>
            <h2>Perfil de acessibilidade</h2>
            <p>Personalize suas preferências de locomoção e gerencie seus dados acadêmicos.</p>
        </article>
    </section>
</div>