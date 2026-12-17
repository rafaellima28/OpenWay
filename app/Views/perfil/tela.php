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
                    <button class="pf-botao" type="button" data-abrir-editar-perfil>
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

                <button class="pf-acao" type="button" data-abrir-alterar-senha>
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
                    <form class="pf-acao-form" method="post" action="<?= e(url('sair')) ?>">
                        <input type="hidden" name="csrf" value="<?= e(gerarCsrf()) ?>">
                        <button class="pf-acao pf-acao--compacta" type="submit">
                            <img src="<?= e($img) ?>sair.svg" width="22" height="23" alt="">
                            <span class="pf-acao__texto">
                                <strong>Sair da conta</strong>
                                <small>Finalize sua sessão no OpenWay.</small>
                            </span>
                            <?= icone('chevron', 'pf-chevron') ?>
                        </button>
                    </form>

                    <button class="pf-acao pf-acao--compacta" type="button" data-abrir-sobre-openway aria-haspopup="dialog" aria-controls="modal-sobre-openway">
                        <img src="<?= e($img) ?>escudo.svg" width="24" height="24" alt="">
                        <span class="pf-acao__texto">
                            <strong>Sobre o OpenWay</strong>
                            <small>Conheça o projeto e saiba como seus dados são utilizados.</small>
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
                    <button class="pf-ver-todos" type="button" data-abrir-modal-lista="relatos" aria-haspopup="dialog" aria-controls="modal-todos-relatos">Ver todos <?= icone('chevron') ?></button>
                </div>

                <ul class="pf-linhas">
<?php if ($perfil['relatos_recentes']): ?>
<?php foreach ($perfil['relatos_recentes'] as $relato): ?>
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
                    <button class="pf-ver-todos" type="button" data-abrir-modal-lista="rotas" aria-haspopup="dialog" aria-controls="modal-todas-rotas">Ver todos <?= icone('chevron') ?></button>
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

<dialog class="pf-modal" id="modal-editar-perfil" aria-labelledby="pf-modal-titulo">
    <form class="pf-modal__cartao" id="form-editar-perfil" method="post" action="<?= e(url('perfil/salvar')) ?>">
        <input type="hidden" name="csrf" value="<?= e(gerarCsrf()) ?>">
        <button class="pf-modal__fechar" type="button" aria-label="Fechar" data-fechar-editar-perfil>×</button>
        <header class="pf-modal__cabecalho">
            <h2 id="pf-modal-titulo">Editar perfil</h2>
            <p>Atualize seus dados pessoais e preferências no OpenWay.</p>
        </header>
        <div class="pf-modal__conteudo" data-formulario-perfil>
            <label class="pf-modal__campo">
                <span class="sr-only">Nome completo</span>
                <img src="<?= e($img) ?>usuario.svg" alt="" width="24" height="24">
                <input type="text" name="nome" maxlength="241" required value="<?= e(trim((string) ($perfil['nome'] ?? ''))) ?>" placeholder="Seu nome completo">
            </label>
            <fieldset class="pf-modal__grupo">
                <legend>Vínculo com o IFPE</legend>
                <div class="pf-modal__opcoes pf-modal__opcoes--vinculo">
                    <label><input type="radio" name="vinculo_ifpe" value="1"<?= (($perfil['vinculo_ifpe'] ?? null) !== null ? (int) $perfil['vinculo_ifpe'] === 1 : str_contains((string) ($perfil['vinculo'] ?? ''), 'IFPE')) ? ' checked' : '' ?>><span>Vinculado ao IFPE</span></label>
                    <label><input type="radio" name="vinculo_ifpe" value="0"<?= (($perfil['vinculo_ifpe'] ?? null) !== null ? (int) $perfil['vinculo_ifpe'] === 0 : !str_contains((string) ($perfil['vinculo'] ?? ''), 'IFPE')) ? ' checked' : '' ?>><span>Público geral</span></label>
                </div>
            </fieldset>
            <fieldset class="pf-modal__grupo">
                <legend>Deficiências informada(s) <span class="pf-modal__info" title="Selecione todas as opções que se aplicam.">ⓘ</span></legend>
                <div class="pf-modal__opcoes pf-modal__opcoes--deficiencias">
                    <?php
                    $rotulosChave = ['Visual' => 'visual', 'Física ou motora' => 'fisica_motora', 'Auditiva' => 'auditiva', 'Intelectual' => 'intelectual', 'Outra' => 'outra'];
                    $selecionadas = (array) ($perfil['deficiencia_chaves'] ?? []);
                    if (!$selecionadas) {
                        foreach ((array) ($perfil['deficiencias'] ?? []) as $defAtual) {
                            $chaveAtual = $rotulosChave[$defAtual['rotulo'] ?? ''] ?? null;
                            if ($chaveAtual) $selecionadas[] = $chaveAtual;
                        }
                    }
                    ?>
                    <?php
                    $iconesDeficiencia = ['visual' => 'visual.svg', 'fisica_motora' => 'fisica-motora.svg', 'auditiva' => 'auditiva.svg', 'intelectual' => 'intelectual.svg', 'outra' => 'outra.svg'];
                    foreach (['visual' => 'Visual', 'fisica_motora' => 'Física ou motora', 'auditiva' => 'Auditiva', 'intelectual' => 'Intelectual', 'outra' => 'Outra'] as $chave => $rotulo): ?>
                    <label><input type="checkbox" name="deficiencia[]" value="<?= e($chave) ?>"<?= in_array($chave, $selecionadas, true) ? ' checked' : '' ?>><span><img src="<?= e($img . $iconesDeficiencia[$chave]) ?>" alt="" width="19" height="19"> <?= e($rotulo) ?></span></label>
                    <?php endforeach; ?>
                </div>
                <input class="pf-modal__outra" type="text" name="deficiencia_outra" maxlength="160" value="<?= e($perfil['deficiencia_outra'] ?? '') ?>" placeholder="Descreva sua deficiência"<?= in_array('outra', $selecionadas, true) ? '' : ' hidden' ?>>
            </fieldset>
        </div>
        <div class="pf-modal__feedback" id="pf-modal-feedback" role="status" aria-live="polite" hidden></div>
        <div class="pf-modal__acoes" data-acoes-perfil>
            <button class="pf-modal__salvar" type="submit">Salvar alterações</button>
            <button class="pf-modal__cancelar" type="button" data-fechar-editar-perfil>Cancelar</button>
        </div>
        <div class="pf-modal__sucesso" id="pf-modal-sucesso" hidden>
            <div class="sucesso__meio">
                <svg class="sucesso__icone" viewBox="0 0 96 96" aria-hidden="true" focusable="false">
                    <circle class="sucesso__circulo" cx="48" cy="48" r="46"/>
                    <path class="sucesso__check" d="M28 49.5l13.5 13.5L69 35.5" pathLength="1"/>
                </svg>
                <h2 class="sucesso__titulo">Perfil atualizado com sucesso!</h2>
                <p class="sucesso__descricao">Suas informações foram salvas.</p>
            </div>
            <button class="pf-modal__salvar" type="button" data-fechar-editar-perfil>Concluir</button>
        </div>
    </form>
</dialog>

<dialog class="pf-modal pf-modal--senha" id="modal-alterar-senha" aria-labelledby="pf-senha-titulo">
    <form class="pf-modal__cartao" id="form-alterar-senha" method="post" action="<?= e(url('perfil/senha')) ?>">
        <input type="hidden" name="csrf" value="<?= e(gerarCsrf()) ?>">
        <button class="pf-modal__fechar" type="button" aria-label="Fechar" data-fechar-senha>×</button>
        <header class="pf-modal__cabecalho">
            <h2 id="pf-senha-titulo">Alterar senha</h2>
            <p>Mantenha sua conta segura atualizando sua senha periodicamente.</p>
        </header>
        <div class="pf-modal__conteudo" data-conteudo-senha>
            <?php foreach ([['senha_atual', 'Digite sua senha atual', 'current-password'], ['nova_senha', 'Nova senha (mínimo 8 caracteres)', 'new-password'], ['confirmar_senha', 'Confirmar nova senha', 'new-password']] as [$campo, $placeholder, $autocomplete]): ?>
                <label class="pf-senha__campo">
                    <img src="<?= e($img) ?>cadeado.svg" alt="" width="24" height="24">
                    <input type="password" name="<?= e($campo) ?>" placeholder="<?= e($placeholder) ?>" autocomplete="<?= e($autocomplete) ?>" required <?= $campo === 'nova_senha' ? 'minlength="8"' : '' ?>>
                    <button class="pf-senha__olho" type="button" aria-label="Mostrar senha" data-alternar-senha>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path class="pf-senha__olho-risco" d="M3 3l18 18"/></svg>
                    </button>
                </label>
            <?php endforeach; ?>
            <p class="pf-senha__dica">A senha deve conter pelo menos 8 caracteres, incluindo letras e números.</p>
        </div>
        <div class="pf-modal__feedback" data-feedback-senha role="status" aria-live="polite" hidden></div>
        <div class="pf-modal__acoes" data-acoes-senha>
            <button class="pf-modal__salvar" type="submit">Salvar nova senha</button>
            <button class="pf-modal__cancelar" type="button" data-fechar-senha>Cancelar</button>
        </div>
        <div class="pf-modal__sucesso" data-sucesso-senha hidden>
            <div class="sucesso__meio">
                <svg class="sucesso__icone" viewBox="0 0 96 96" aria-hidden="true" focusable="false">
                    <circle class="sucesso__circulo" cx="48" cy="48" r="46"/>
                    <path class="sucesso__check" d="M28 49.5l13.5 13.5L69 35.5" pathLength="1"/>
                </svg>
                <h2 class="sucesso__titulo">Senha alterada com sucesso!</h2>
                <p class="sucesso__descricao">Sua nova senha já está protegendo sua conta.</p>
            </div>
            <button class="pf-modal__salvar" type="button" data-fechar-senha>Concluir</button>
        </div>
    </form>
</dialog>

<dialog class="pf-modal pf-modal--sobre" id="modal-sobre-openway" aria-labelledby="sobre-openway-titulo">
    <div class="pf-modal__cartao pf-sobre__cartao">
        <button class="pf-modal__fechar" type="button" aria-label="Fechar" data-fechar-sobre-openway>×</button>
        <header class="pf-modal__cabecalho">
            <h2 id="sobre-openway-titulo">Sobre o OpenWay e seus dados</h2>
            <p>Conheça o projeto e entenda como suas informações fazem parte dele.</p>
        </header>

        <div class="pf-sobre__conteudo">
            <section class="pf-sobre__secao">
                <h3><img src="<?= e($img) ?>mapa.svg" alt=""> O que é o OpenWay?</h3>
                <p>O OpenWay é um guia de acessibilidade e mobilidade do IFPE Campus Igarassu. Ele reúne orientações sobre os espaços do campus, recursos de acessibilidade e trajetos, além de permitir que a comunidade comunique problemas encontrados.</p>
            </section>

            <section class="pf-sobre__secao">
                <h3><img src="<?= e($img) ?>usuario.svg" alt=""> Informações da sua conta</h3>
                <p>As informações que você cadastra — como nome, e-mail, vínculo com o IFPE e necessidades de acessibilidade informadas — são utilizadas para identificar sua conta e apresentar os dados correspondentes no seu perfil.</p>
                <p>Você pode revisar e atualizar as informações usando a opção <strong>Editar dados</strong> no seu perfil.</p>
            </section>

            <section class="pf-sobre__secao">
                <h3><img src="<?= e($img) ?>relatos.svg" alt=""> Relatos e contribuições</h3>
                <p>Quando você registra um problema no campus, as informações enviadas ajudam a documentar a situação e acompanhar seu andamento. Os relatos podem conter descrição e, quando disponível, uma foto do local.</p>
                <p>As informações de acessibilidade e as condições dos espaços são orientativas e podem mudar.</p>
            </section>

            <section class="pf-sobre__secao">
                <h3><img src="<?= e($img) ?>escudo.svg" alt=""> Proteção e cuidado com os dados</h3>
                <p>O projeto adota medidas técnicas como validação das solicitações, consultas parametrizadas ao banco e armazenamento de senhas em hash.</p>
                <p>Não compartilhe sua senha e encerre sua sessão em dispositivos compartilhados.</p>
            </section>

            <section class="pf-sobre__secao pf-sobre__nota">
                <h3><img src="<?= e($img) ?>visitante/acessibilidade.svg" alt=""> Nosso compromisso</h3>
                <p>O OpenWay busca tornar a circulação pelo campus mais acessível, com informações claras, recursos inclusivos e atenção aos relatos da comunidade.</p>
            </section>
        </div>

        <div class="pf-modal__acoes pf-sobre__acoes">
            <button class="pf-modal__salvar" type="button" data-fechar-sobre-openway>Entendi</button>
        </div>
    </div>
</dialog>

<dialog class="pf-modal pf-modal--lista" id="modal-todos-relatos" aria-labelledby="modal-todos-relatos-titulo">
    <div class="pf-modal__cartao pf-lista-modal__cartao">
        <button class="pf-modal__fechar" type="button" aria-label="Fechar" data-fechar-modal-lista>×</button>
        <header class="pf-modal__cabecalho">
            <h2 id="modal-todos-relatos-titulo">Seus relatos</h2>
            <p>Acompanhe os problemas que você comunicou no campus.</p>
        </header>
        <?php if (!empty($perfil['relatos'])): ?>
        <ul class="pf-linhas pf-lista-modal__itens">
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
        </ul>
        <?php else: ?>
        <div class="pf-lista-modal__vazio" role="status">
            <img src="<?= e($img) ?>relatos.svg" width="42" height="42" alt="">
            <strong>Você ainda não registrou nenhum relato.</strong>
            <p>Quando você comunicar um problema no campus, ele aparecerá aqui.</p>
        </div>
        <?php endif; ?>
        <div class="pf-modal__acoes"><button class="pf-modal__salvar" type="button" data-fechar-modal-lista>Fechar</button></div>
    </div>
</dialog>

<dialog class="pf-modal pf-modal--lista" id="modal-todas-rotas" aria-labelledby="modal-todas-rotas-titulo">
    <div class="pf-modal__cartao pf-lista-modal__cartao">
        <button class="pf-modal__fechar" type="button" aria-label="Fechar" data-fechar-modal-lista>×</button>
        <header class="pf-modal__cabecalho">
            <h2 id="modal-todas-rotas-titulo">Rotas favoritas</h2>
            <p>Consulte os trajetos que você salvou para acessar rapidamente.</p>
        </header>
        <?php if (!empty($perfil['rotas'])): ?>
        <ul class="pf-linhas pf-lista-modal__itens">
            <?php foreach ($perfil['rotas'] as $rota): ?>
            <li><div class="pf-linha">
                <img src="<?= e($img) ?>pin.svg" width="24" height="24" alt="">
                <span class="pf-linha__texto"><strong><?= e($rota['origem']) ?> → <?= e($rota['destino']) ?></strong><small><?= e($rota['detalhe']) ?></small></span>
            </div></li>
            <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="pf-lista-modal__vazio" role="status">
            <img src="<?= e($img) ?>rotas-favoritas.svg" width="42" height="42" alt="">
            <strong>Você ainda não salvou nenhuma rota favorita.</strong>
            <p>Quando você favoritar um trajeto, ele ficará disponível nesta seção.</p>
        </div>
        <?php endif; ?>
        <div class="pf-modal__acoes"><button class="pf-modal__salvar" type="button" data-fechar-modal-lista>Fechar</button></div>
    </div>
</dialog>

<script src="<?= e(BASE_URL) ?>/assets/js/perfil-editar.js?v=7" defer></script>

