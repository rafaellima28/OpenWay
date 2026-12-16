<?php
/**
 * Tela "Meu perfil" (visual). Variáveis vindas do PerfilTelaController: $perfil.
 * Os botões e linhas ainda não fazem nada (type="button"), são só o visual do layout.
 */
$img = BASE_URL . '/assets/img/perfil/';

$partesNome = preg_split('/\s+/', trim((string) $perfil['nome'])) ?: [];
$iniciais = mb_strtoupper(
    mb_substr((string) ($partesNome[0] ?? ''), 0, 1)
    . mb_substr((string) ($partesNome[count($partesNome) - 1] ?? ''), 0, 1)
);
?>
<div class="pf">

    <header class="pf-topo">
        <h1>Meu <span>perfil</span></h1>
        <p>Gerencie seus dados e acompanhe sua participação no OpenWay.</p>
    </header>

    <!-- Resumo -->
    <section class="pf-cartao pf-resumo" aria-label="Resumo da conta">
        <div class="pf-avatar" aria-hidden="true"><?= e($iniciais) ?></div>

        <div class="pf-identidade">
            <h2><?= e($perfil['nome']) ?></h2>
            <p><?= e($perfil['vinculo']) ?> · <?= e($perfil['campus']) ?></p>
<?php if ($perfil['conta_ativa']): ?>
            <span class="pf-selo"><i aria-hidden="true"></i>Conta ativa</span>
<?php endif; ?>
        </div>

        <ul class="pf-numeros">
<?php foreach ($perfil['resumo'] as $item): ?>
            <li>
                <span class="pf-numeros__icone"><img src="<?= e($img . $item['icone']) ?>" width="25" height="25" alt=""></span>
                <span class="pf-numeros__rotulo"><?= e($item['rotulo']) ?></span>
                <strong class="pf-numeros__valor"><?= (int) $item['valor'] ?></strong>
            </li>
<?php endforeach; ?>
        </ul>
    </section>

    <div class="pf-colunas">

        <!-- Coluna da esquerda -->
        <div class="pf-coluna">

            <section class="pf-cartao pf-dados" aria-labelledby="pf-dados-titulo">
                <div class="pf-cartao__topo">
                    <h2 id="pf-dados-titulo" class="pf-cartao__titulo">
                        <?= icone('usuario', 'pf-icone-titulo') ?>
                        Dados pessoais
                    </h2>
                    <button class="pf-botao" type="button">
                        <?= icone('editar') ?>
                        Editar dados
                    </button>
                </div>

                <dl class="pf-lista-dados">
                    <div><dt>Nome:</dt><dd><?= e($perfil['nome']) ?></dd></div>
                    <div><dt>E-mail:</dt><dd><?= e($perfil['email']) ?></dd></div>
                    <div><dt>Vínculo com o IFPE:</dt><dd><?= e($perfil['vinculo']) ?></dd></div>
                </dl>

                <div class="pf-bloco">
                    <h3 class="pf-bloco__titulo">
                        <img src="<?= e($img) ?>escudo.svg" width="24" height="24" alt="">
                        Deficiências informada(s)
                    </h3>
                    <ul class="pf-chips">
<?php if ($perfil['deficiencias']): ?>
<?php foreach ($perfil['deficiencias'] as $def): ?>
                        <li>
                            <img src="<?= e($img . $def['icone']) ?>" width="<?= (int) $def['largura'] ?>" height="<?= (int) $def['altura'] ?>" alt="">
                            <?= e($def['rotulo']) ?>
                        </li>
<?php endforeach; ?>
<?php else: ?>
                        <li class="pf-vazio">Você ainda não informou essa informação.</li>
<?php endif; ?>
                    </ul>
                </div>

                <button class="pf-acao" type="button">
                    <img src="<?= e($img) ?>cadeado.svg" width="28" height="28" alt="">
                    <span class="pf-acao__texto">
                        <strong>Alterar senha</strong>
                        <small>Mantenha sua conta segura alterando sua senha periodicamente.</small>
                    </span>
                    <?= icone('chevron', 'pf-chevron') ?>
                </button>
            </section>

            <section class="pf-cartao pf-seguranca" aria-labelledby="pf-seguranca-titulo">
                <h2 id="pf-seguranca-titulo" class="pf-cartao__titulo">
                    <img src="<?= e($img) ?>cadeado.svg" width="28" height="28" alt="">
                    Segurança e acesso
                </h2>

                <div class="pf-acoes-duplas">
                    <button class="pf-acao pf-acao--compacta" type="button">
                        <img src="<?= e($img) ?>sair.svg" width="22" height="23" alt="">
                        <span class="pf-acao__texto">
                            <strong>Sair da conta</strong>
                            <small>Finalize sua sessão no OpenWay.</small>
                        </span>
                        <?= icone('chevron', 'pf-chevron') ?>
                    </button>

                    <button class="pf-acao pf-acao--compacta" type="button">
                        <img src="<?= e($img) ?>escudo.svg" width="24" height="24" alt="">
                        <span class="pf-acao__texto">
                            <strong>Gerenciar privacidade</strong>
                            <small>Saiba mais sobre seus dados.</small>
                        </span>
                        <?= icone('chevron', 'pf-chevron') ?>
                    </button>
                </div>
            </section>
        </div>

        <!-- Coluna da direita -->
        <div class="pf-coluna">

            <section class="pf-cartao pf-relatos" aria-labelledby="pf-relatos-titulo">
                <div class="pf-cartao__topo">
                    <h2 id="pf-relatos-titulo" class="pf-cartao__titulo">
                        <img src="<?= e($img) ?>relatos.svg" width="28" height="28" alt="">
                        Seus relatos
                    </h2>
                    <button class="pf-ver-todos" type="button">Ver todos <?= icone('chevron') ?></button>
                </div>

                <ul class="pf-linhas">
<?php if ($perfil['relatos']): ?>
<?php foreach ($perfil['relatos'] as $relato): ?>
                    <li>
                        <div class="pf-linha">
                            <img src="<?= e($img) ?>pin.svg" width="24" height="24" alt="">
                            <span class="pf-linha__texto">
                                <strong><?= e($relato['titulo']) ?></strong>
                                <small><?= e($relato['local']) ?></small>
                            </span>
                            <span class="pf-situacao pf-situacao--<?= e($relato['tom']) ?>"><?= e($relato['situacao']) ?></span>
                        </div>
                    </li>
<?php endforeach; ?>
<?php else: ?>
                    <li class="pf-vazio">Você ainda não registrou nenhum relato no campus.</li>
<?php endif; ?>
                </ul>
            </section>

            <section class="pf-cartao pf-rotas" aria-labelledby="pf-rotas-titulo">
                <div class="pf-cartao__topo">
                    <h2 id="pf-rotas-titulo" class="pf-cartao__titulo">
                        <img src="<?= e($img) ?>rotas-favoritas.svg" width="26" height="26" alt="">
                        Rotas favoritas
                    </h2>
                    <button class="pf-ver-todos" type="button">Ver todos <?= icone('chevron') ?></button>
                </div>

                <ul class="pf-linhas">
<?php if ($perfil['rotas']): ?>
<?php foreach ($perfil['rotas'] as $rota): ?>
                    <li>
                        <div class="pf-linha">
                            <img src="<?= e($img) ?>pin.svg" width="24" height="24" alt="">
                            <span class="pf-linha__texto">
                                <strong><?= e($rota['origem']) ?> <span aria-hidden="true">→</span><span class="sr-only">para</span> <?= e($rota['destino']) ?></strong>
                                <small><?= e($rota['detalhe']) ?></small>
                            </span>
                        </div>
                    </li>
<?php endforeach; ?>
<?php else: ?>
                    <li class="pf-vazio">Você ainda não salvou nenhuma rota favorita.</li>
<?php endif; ?>
                </ul>
            </section>
        </div>

    </div>
</div>
