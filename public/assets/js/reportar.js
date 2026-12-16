/* OpenWay - navegação acessível do formulário Avisar um problema */

(function () {
    'use strict';

    var form = document.getElementById('form-reportar');

    if (!form) return;

    var recursos = JSON.parse(
        document.getElementById('rep-recursos-json').textContent
    );

    var etapaAtual = 1;
    var categoriaSelecionada = '';
    var recursoSelecionado = null;

    var recursoId = document.getElementById('rep-recurso-id');

    var grupoLocais = form.querySelector('[data-location-group]');
    var opcoesLocais = form.querySelector('[data-location-options]');

    var botaoContinuar = form.querySelector('[data-next="2"]');


    /* ---------- Mensagens ---------- */

    function mensagem(etapa, texto) {

        var alvo = etapa.querySelector('[data-step-message]');

        if (alvo) {
            alvo.textContent = texto || '';
        }
    }


    /* ---------- Navegação entre etapas ---------- */

    
function irPara(numero) {

    etapaAtual = numero;

    // Identifica a estrutura completa do formulário
    var wizard = form.closest('.rep-wizard');

    // Exibe somente a etapa selecionada
    form.querySelectorAll('[data-step]').forEach(function (el) {
        el.hidden = Number(el.dataset.step) !== numero;
    });

    // Atualiza os indicadores das três etapas
    wizard.querySelectorAll('[data-step-indicator]').forEach(function (el) {

        var n = Number(el.dataset.stepIndicator);

        el.classList.toggle('is-atual', n === numero);
        el.classList.toggle('is-concluido', n < numero);

    });

    // Atualiza a barra de progresso
    var barra = wizard.querySelector('[data-progress-bar]');

    barra.style.width = (numero / 3 * 100) + '%';

    // Atualiza a acessibilidade do progresso
    var progresso = wizard.querySelector('[role="progressbar"]');

    progresso.setAttribute('aria-valuenow', String(numero));

    progresso.setAttribute(
        'aria-label',
        'Etapa ' + numero + ' de 3'
    );

    // Move o foco para o título da nova etapa
    var titulo = form.querySelector(
        '[data-step="' + numero + '"] h2'
    );

    if (titulo) {
        titulo.focus();
    }

    window.scrollTo({
        top: wizard.getBoundingClientRect().top + window.scrollY - 24,
        behavior: 'smooth'
    });
}



    /* ---------- Seleção de categoria e local ---------- */

    function selecionarCategoria(chave) {

        categoriaSelecionada = chave;

        recursoSelecionado = null;
        recursoId.value = '';

        botaoContinuar.disabled = true;

        form.querySelectorAll('[data-category]').forEach(function (btn) {

            btn.setAttribute(
                'aria-pressed',
                String(btn.dataset.category === chave)
            );

        });

        opcoesLocais.innerHTML = '';

        var encontrados = recursos.filter(function (item) {

            return item.categoria === chave;

        });

        encontrados.forEach(function (item) {

            var botao = document.createElement('button');

            botao.type = 'button';
            botao.className = 'rep-local-opcao';
            botao.dataset.resourceId = String(item.id);

            botao.setAttribute('aria-pressed', 'false');


            var marcador = document.createElement('span');

            marcador.className = 'rep-local-opcao__marcador';
            marcador.setAttribute('aria-hidden', 'true');


            var texto = document.createElement('span');

            texto.className = 'rep-local-opcao__texto';


            var nome = document.createElement('strong');

            nome.textContent = item.local_nome;


            var detalhe = document.createElement('small');

            detalhe.textContent =
                item.recurso_nome
                + (item.bloco ? ' · Bloco ' + item.bloco : '')
                + (item.andar ? ' · ' + item.andar + 'º andar' : '');


            texto.appendChild(nome);
            texto.appendChild(detalhe);

            botao.appendChild(marcador);
            botao.appendChild(texto);


            botao.addEventListener('click', function () {

                recursoSelecionado = item;

                recursoId.value = String(item.id);

                opcoesLocais.querySelectorAll('[data-resource-id]')
                    .forEach(function (opcao) {

                        opcao.setAttribute(
                            'aria-pressed',
                            String(opcao === botao)
                        );

                    });

                botaoContinuar.disabled = false;

                mensagem(
                    form.querySelector('[data-step="1"]'),
                    'Local selecionado. Você já pode continuar.'
                );

            });

            opcoesLocais.appendChild(botao);

        });

        grupoLocais.hidden = false;

        form.querySelector('[data-category-help]').textContent =
            encontrados.length
            + (encontrados.length === 1
                ? ' opção encontrada.'
                : ' opções encontradas.')
            + ' Agora escolha o local.';

        grupoLocais.querySelector('legend').focus?.();

    }


    form.querySelectorAll('[data-category]').forEach(function (btn) {

        btn.addEventListener('click', function () {

            selecionarCategoria(btn.dataset.category);

        });

    });


    /* ---------- Avançar ---------- */

    form.querySelectorAll('[data-next]').forEach(function (btn) {

        btn.addEventListener('click', function () {

            if (etapaAtual === 1 && !recursoSelecionado) {

                mensagem(
                    form.querySelector('[data-step="1"]'),
                    'Selecione o recurso e o local para continuar.'
                );

                return;
            }

            if (
                etapaAtual === 2
                && !form.querySelector(
                    'input[name="tipo_problema"]:checked'
                )
            ) {

                mensagem(
                    form.querySelector('[data-step="2"]'),
                    'Selecione o tipo de problema para continuar.'
                );

                return;
            }

            mensagem(
                form.querySelector('[data-step="' + etapaAtual + '"]'),
                ''
            );

            if (etapaAtual === 2) {
                atualizarResumo();
            }

            irPara(Number(btn.dataset.next));

        });

    });


    /* ---------- Voltar ---------- */

    form.querySelectorAll('[data-back]').forEach(function (btn) {

        btn.addEventListener('click', function () {

            irPara(Number(btn.dataset.back));

        });

    });


    /* ---------- Contador de caracteres ---------- */

    var descricao = document.getElementById('rep-descricao');

    if (descricao) {

        descricao.addEventListener('input', function () {

            form.querySelector('[data-char-count]').textContent =
                String(descricao.value.length);

        });

    }


    /* ---------- Resumo do aviso ---------- */

    function atualizarResumo() {

        var resumo = form.querySelector('[data-summary]');

        if (!resumo) return;

        var tipo = form.querySelector(
            'input[name="tipo_problema"]:checked'
        );

        var rotulo = tipo
            ? tipo.parentNode.querySelector('span').textContent
            : 'Não selecionado';


        resumo.innerHTML = '';


        var titulo = document.createElement('h3');

        titulo.textContent = 'Confira seu aviso';


        var local = document.createElement('p');

        local.textContent =
            'Local: '
            + (
                recursoSelecionado
                    ? recursoSelecionado.local_nome
                    : 'Não selecionado'
            );


        var recurso = document.createElement('p');

        recurso.textContent =
            'Recurso: '
            + (
                recursoSelecionado
                    ? recursoSelecionado.recurso_nome
                    : 'Não selecionado'
            );


        var problema = document.createElement('p');

        problema.textContent = 'Problema: ' + rotulo;


        resumo.appendChild(titulo);
        resumo.appendChild(local);
        resumo.appendChild(recurso);
        resumo.appendChild(problema);

    }


    /* ---------- Pré-visualização da foto ---------- */

    var inputFoto = document.getElementById('rep-foto');

    if (inputFoto) {

        inputFoto.addEventListener('change', function () {

            var arquivo = inputFoto.files && inputFoto.files[0];

            var preview = form.querySelector('[data-photo-preview]');

            if (!arquivo) {

                preview.hidden = true;

                return;

            }

            form.querySelector('[data-photo-name]').textContent =
                arquivo.name;

            var imagem = form.querySelector('[data-photo-image]');

            if (imagem.dataset.objectUrl) {

                URL.revokeObjectURL(imagem.dataset.objectUrl);

            }

            imagem.dataset.objectUrl = URL.createObjectURL(arquivo);

            imagem.src = imagem.dataset.objectUrl;

            preview.hidden = false;

        });


        form.querySelector('[data-remove-photo]')
            .addEventListener('click', function () {

                inputFoto.value = '';

               var imagem = form.querySelector('[data-photo-image]');

                if (imagem.dataset.objectUrl) {

                    URL.revokeObjectURL(imagem.dataset.objectUrl);

                }

                imagem.removeAttribute('src');

                delete imagem.dataset.objectUrl;

                form.querySelector('[data-photo-preview]').hidden = true;

            });

    }


    /* ---------- Envio do aviso ---------- */

var botaoFinalizar = form.querySelector('[data-finish]');

botaoFinalizar.addEventListener('click', function () {

    var etapa3 = form.querySelector('[data-step="3"]');

    // Confere se o recurso foi selecionado.
    if (!recursoId.value) {
        mensagem(etapa3, 'Selecione um recurso antes de concluir.');
        irPara(1);
        return;
    }

    // Confere se o tipo de problema foi selecionado.
    if (!form.querySelector('input[name="tipo_problema"]:checked')) {
        mensagem(etapa3, 'Selecione o tipo de problema antes de concluir.');
        irPara(2);
        return;
    }

    // Evita cliques repetidos durante o envio.
    botaoFinalizar.disabled = true;
    botaoFinalizar.textContent = 'Enviando aviso...';

    mensagem(etapa3, 'Estamos registrando seu aviso. Aguarde.');

    // Envia o formulário para o controller.
    form.requestSubmit();

});
})();