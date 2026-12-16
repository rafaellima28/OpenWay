<?php
/**
 * Assistente público para avisar um problema.
 *
 * @var bool $comConta
 * @var array<string,array<string,mixed>> $categoriasDisponiveis
 * @var array<int,array<string,mixed>> $recursos
 * @var array<string,array<string,string>> $problemas
 * @var string|null $erroCarregamento
 * @var string $csrf
 */

$recursosPorCategoria = [];

foreach ($recursos as $recurso) {
    $chave = (string) $recurso['categoria'];

    if (!isset($categoriasDisponiveis[$chave])) {
        continue;
    }

    $recursosPorCategoria[$chave][] = $recurso;
}
?>

<section class="rep-wizard" aria-labelledby="rep-titulo">

    <header class="rep-wizard__cabecalho">

        <a class="rep-voltar"
           href="<?= e(url('inicio')) ?>"
           aria-label="Voltar para o início">

            <span aria-hidden="true">←</span>
            Voltar

        </a>

        <p class="rep-eyebrow">
            CONTRIBUA COM A ACESSIBILIDADE DO CAMPUS
        </p>

        <h1 id="rep-titulo" tabindex="-1">
            Avisar um problema
        </h1>

        <p class="rep-intro">
            Conte para a equipe o que precisa de atenção.
            Seu aviso ajuda a manter as informações do campus atualizadas.
        </p>

    </header>


    <div class="rep-progresso" aria-label="Progresso do formulário">

        <div class="rep-progresso__passos" role="list">

            <div class="rep-progresso__passo is-atual"
                 data-step-indicator="1"
                 role="listitem">

                <span class="rep-progresso__numero">1</span>
                <span>Recurso e local</span>

            </div>

            <span class="rep-progresso__linha" aria-hidden="true"></span>

            <div class="rep-progresso__passo"
                 data-step-indicator="2"
                 role="listitem">

                <span class="rep-progresso__numero">2</span>
                <span>O problema</span>

            </div>

            <span class="rep-progresso__linha" aria-hidden="true"></span>

            <div class="rep-progresso__passo"
                 data-step-indicator="3"
                 role="listitem">

                <span class="rep-progresso__numero">3</span>
                <span>Foto e detalhes</span>

            </div>

        </div>

        <div class="rep-progresso__barra"
             role="progressbar"
             aria-valuemin="1"
             aria-valuemax="3"
             aria-valuenow="1"
             aria-label="Etapa 1 de 3">

            <span data-progress-bar></span>

        </div>

    </div>


    <?php if ($erroCarregamento !== null): ?>

        <div class="rep-alerta rep-alerta--erro" role="alert">
            <?= e($erroCarregamento) ?>
        </div>

    <?php elseif ($recursos === []): ?>

        <div class="rep-vazio" role="status">

            <span class="rep-vazio__icone" aria-hidden="true">ⓘ</span>

            <h2>Nenhum recurso cadastrado ainda</h2>

            <p>
                Quando a equipe cadastrar os recursos de acessibilidade
                do campus, você poderá selecioná-los aqui para avisar
                sobre um problema.
            </p>

            <a class="rep-botao rep-botao--secundario"
               href="<?= e(url('inicio')) ?>">
                Voltar ao início
            </a>

        </div>

    <?php else: ?>

        <script type="application/json" id="rep-recursos-json"><?=
            json_encode(
                $recursos,
                JSON_UNESCAPED_UNICODE
                | JSON_UNESCAPED_SLASHES
                | JSON_HEX_TAG
                | JSON_HEX_AMP
                | JSON_HEX_APOS
                | JSON_HEX_QUOT
            )
        ?></script>


        <form class="rep-formulario"
            id="form-reportar"
            method="POST"
            action="<?= e(url('reportar/salvar')) ?>"
            enctype="multipart/form-data"
            novalidate>

            <input type="hidden"
                   name="csrf"
                   value="<?= e($csrf) ?>">

            <input type="hidden"
                   name="recurso_id"
                   id="rep-recurso-id"
                   value="">


            <!-- ETAPA 1 -->

            <section class="rep-etapa"
                     data-step="1"
                     aria-labelledby="rep-etapa1-titulo">

                <div class="rep-etapa__cabecalho">

                    <span class="rep-etapa__rotulo">
                        ETAPA 1 DE 3
                    </span>

                    <h2 id="rep-etapa1-titulo" tabindex="-1">
                        Qual recurso está com problema?
                    </h2>

                    <p>
                        Primeiro, escolha o tipo de recurso.
                        Depois, vamos mostrar onde ele está localizado.
                    </p>

                </div>


                <fieldset class="rep-campo-grupo">

                    <legend>1. Selecione o recurso</legend>

                    <div class="rep-categorias">

                        <?php foreach ($categoriasDisponiveis as $chave => $categoria): ?>

                            <button class="rep-categoria"
                                    type="button"
                                    data-category="<?= e($chave) ?>"
                                    aria-pressed="false">

                                <span class="rep-categoria__icone"
                                      aria-hidden="true">

                                    <?= icone((string) ($categoria['icone'] ?? 'ajuda')) ?>

                                </span>

                                <span class="rep-categoria__texto">
                                    <?= e((string) $categoria['rotulo']) ?>
                                </span>

                                <span class="rep-categoria__check"
                                      aria-hidden="true">
                                    ✓
                                </span>

                            </button>

                        <?php endforeach; ?>

                    </div>

                    <p class="rep-ajuda-campo" data-category-help>
                        Escolha uma opção para ver os locais disponíveis.
                    </p>

                </fieldset>


                <fieldset class="rep-campo-grupo"
                          data-location-group
                          hidden>

                    <legend tabindex="-1">
                        2. Onde esse recurso está localizado?
                    </legend>

                    <p class="rep-ajuda-campo">
                        Selecione o local correspondente ao recurso
                        que você identificou.
                    </p>

                    <div class="rep-locais" data-location-options></div>

                </fieldset>


                <div class="rep-formulario__acoes">

                    <a class="rep-botao rep-botao--secundario"
                       href="<?= e(url('inicio')) ?>">
                        Cancelar
                    </a>

                    <button class="rep-botao rep-botao--primario"
                            type="button"
                            data-next="2"
                            disabled>

                        Continuar
                        <span aria-hidden="true">→</span>

                    </button>

                </div>

                <p class="rep-mensagem"
                   data-step-message
                   role="status"
                   aria-live="polite"></p>

            </section>


            <!-- ETAPA 2 -->

            <section class="rep-etapa"
                     data-step="2"
                     aria-labelledby="rep-etapa2-titulo"
                     hidden>

                <div class="rep-etapa__cabecalho">

                    <span class="rep-etapa__rotulo">
                        ETAPA 2 DE 3
                    </span>

                    <h2 id="rep-etapa2-titulo" tabindex="-1">
                        O que está acontecendo?
                    </h2>

                    <p>
                        Selecione a situação que melhor descreve o problema.
                    </p>

                </div>


                <fieldset class="rep-campo-grupo">

                    <legend>Tipo de problema</legend>

                    <div class="rep-problemas">

                        <?php foreach ($problemas as $chave => $problema): ?>

                            <label class="rep-opcao-problema">

                                <input type="radio"
                                       name="tipo_problema"
                                       value="<?= e($chave) ?>">

                                <span>
                                    <?= e((string) $problema['rotulo']) ?>
                                </span>

                            </label>

                        <?php endforeach; ?>

                    </div>

                </fieldset>


                <div class="rep-campo-grupo">

                    <label for="rep-descricao">
                        Descreva o problema
                        <span class="rep-opcional">(opcional)</span>
                    </label>

                    <textarea id="rep-descricao"
                              name="descricao"
                              rows="4"
                              maxlength="500"
                              placeholder="Conte o que aconteceu e como isso afeta o uso do recurso."></textarea>

                    <div class="rep-contador">
                        <span data-char-count>0</span>/500 caracteres
                    </div>

                </div>


                <div class="rep-formulario__acoes">

                    <button class="rep-botao rep-botao--secundario"
                            type="button"
                            data-back="1">

                        ← Voltar

                    </button>

                    <button class="rep-botao rep-botao--primario"
                            type="button"
                            data-next="3">

                        Continuar
                        <span aria-hidden="true">→</span>

                    </button>

                </div>

                <p class="rep-mensagem"
                   data-step-message
                   role="status"
                   aria-live="polite"></p>

            </section>


            <!-- ETAPA 3 -->

            <section class="rep-etapa"
                     data-step="3"
                     aria-labelledby="rep-etapa3-titulo"
                     hidden>

                <div class="rep-etapa__cabecalho">

                    <span class="rep-etapa__rotulo">
                        ETAPA 3 DE 3
                    </span>

                    <h2 id="rep-etapa3-titulo" tabindex="-1">
                        Foto e detalhes
                    </h2>

                    <p>
                        Uma imagem pode ajudar a equipe a entender
                        melhor a situação.
                    </p>

                </div>


                <?php if ($comConta): ?>

                    <div class="rep-campo-grupo">

                        <label for="rep-foto">
                            Adicionar uma foto
                            <span class="rep-opcional">(opcional)</span>
                        </label>

                        <label class="rep-upload" for="rep-foto">

                            <span class="rep-upload__icone" aria-hidden="true">
                                ＋
                            </span>

                            <strong>Escolher imagem</strong>

                            <small>
                                JPG, PNG ou WebP. Evite fotografar pessoas.
                            </small>

                        </label>

                        <input class="sr-only"
                               type="file"
                               id="rep-foto"
                               name="foto"
                               accept="image/jpeg,image/png,image/webp">

                        <div class="rep-preview"
                             data-photo-preview
                             hidden>

                            <img data-photo-image
                                 alt="Pré-visualização da foto selecionada">

                            <span data-photo-name></span>

                            <button type="button" data-remove-photo>
                                Remover foto
                            </button>

                        </div>

                    </div>

                <?php else: ?>

                    <div class="rep-aviso-visitante">

                        <strong>
                            Você está avisando sem conta.
                        </strong>

                        <p>
                            O envio sem conta não permite anexar foto.
                            Você ainda pode enviar a descrição do problema.
                        </p>

                    </div>

                <?php endif; ?>


                <div class="rep-resumo" data-summary></div>


                <div class="rep-formulario__acoes">

                    <button class="rep-botao rep-botao--secundario"
                            type="button"
                            data-back="2">

                        ← Voltar

                    </button>

                    <button class="rep-botao rep-botao--primario"
                            type="button"
                            data-finish>

                        Concluir aviso

                    </button>

                </div>

                <p class="rep-mensagem"
                   data-step-message
                   role="status"
                   aria-live="polite"></p>

            </section>

        </form>

    <?php endif; ?>

</section>