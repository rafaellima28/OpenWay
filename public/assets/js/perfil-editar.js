(function () {
    'use strict';

    const modal = document.getElementById('modal-editar-perfil');
    const form = document.getElementById('form-editar-perfil');
    if (!modal || !form || typeof modal.showModal !== 'function') return;

    const reduzido = window.matchMedia('(prefers-reduced-motion: reduce)');
    const feedback = document.getElementById('pf-modal-feedback');
    const acoes = form.querySelector('[data-acoes-perfil]');
    const sucesso = form.querySelector('#pf-modal-sucesso');
    const conteudo = form.querySelector('[data-formulario-perfil]');
    let fechando = false;
    let perfilAtualizado = false;

    function abrir() {
        document.querySelectorAll('dialog[open]').forEach(function (outro) {
            if (outro !== modal) outro.close();
        });
        feedback.hidden = true;
        sucesso.hidden = true;
        form.classList.remove('pf-modal__cartao--concluido');
        modal.classList.remove('pf-modal--concluido');
        conteudo.hidden = false;
        acoes.hidden = false;
        modal.classList.remove('pf-modal--saindo');
        modal.showModal();
        const primeiro = form.querySelector('input[name="nome"]');
        if (primeiro) primeiro.focus({ preventScroll: true });
    }

    function fechar() {
        if (fechando || !modal.open) return;
        if (reduzido.matches) { modal.close(); if (perfilAtualizado) window.location.reload(); return; }
        fechando = true;
        modal.classList.add('pf-modal--saindo');
        window.setTimeout(function () {
            modal.close();
            form.classList.remove('pf-modal__cartao--concluido');
            modal.classList.remove('pf-modal--concluido');
            modal.classList.remove('pf-modal--saindo');
            fechando = false;
            if (perfilAtualizado) window.location.reload();
        }, 180);
    }

    document.querySelectorAll('[data-abrir-editar-perfil]').forEach(function (botao) {
        botao.addEventListener('click', abrir);
    });
    modal.querySelectorAll('[data-fechar-editar-perfil]').forEach(function (botao) {
        botao.addEventListener('click', fechar);
    });
    modal.addEventListener('click', function (evento) {
        if (evento.target === modal) fechar();
    });
    modal.addEventListener('cancel', function (evento) {
        evento.preventDefault();
        fechar();
    });

    form.addEventListener('submit', async function (evento) {
        evento.preventDefault();
        feedback.hidden = true;
        const botao = form.querySelector('[type="submit"]');
        botao.disabled = true;
        try {
            const resposta = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'fetch' }
            });
            const dados = await resposta.json();
            if (!resposta.ok || !dados.ok) throw new Error(dados.mensagem || 'Não foi possível salvar as alterações.');

            const nome = document.querySelector('.pf-identidade h2');
            if (nome) nome.textContent = dados.nome_completo || dados.nome;
            const dadosNome = document.querySelector('.pf-lista-dados div:first-child dd');
            if (dadosNome) dadosNome.textContent = dados.nome_completo || dados.nome;
            const vinculo = document.querySelector('.pf-lista-dados div:nth-child(3) dd');
            if (vinculo) vinculo.textContent = dados.vinculo_ifpe ? 'Vínculo com o IFPE' : 'Público externo';

            perfilAtualizado = true;
            conteudo.hidden = true;
            acoes.hidden = true;
            sucesso.hidden = false;
            form.classList.add('pf-modal__cartao--concluido');
            modal.classList.add('pf-modal--concluido');
        } catch (erro) {
            feedback.textContent = erro.message || 'Erro de conexão. Tente novamente.';
            feedback.hidden = false;
        } finally {
            botao.disabled = false;
        }
    });

    const outra = form.querySelector('input[name="deficiencia"][value="outra"]');
    const descricao = form.querySelector('[name="deficiencia_outra"]');
    if (outra && descricao) {
        function alternarOutra() {
            descricao.hidden = !outra.checked;
            descricao.required = outra.checked;
            if (outra.checked) descricao.focus();
            else descricao.value = '';
        }
        outra.addEventListener('change', alternarOutra);
        descricao.hidden = !outra.checked;
        descricao.required = outra.checked;
    }

    const modalSenha = document.getElementById('modal-alterar-senha');
    const formSenha = document.getElementById('form-alterar-senha');
    if (modalSenha && formSenha && typeof modalSenha.showModal === 'function') {
        const feedbackSenha = formSenha.querySelector('[data-feedback-senha]');
        const conteudoSenha = formSenha.querySelector('[data-conteudo-senha]');
        const acoesSenha = formSenha.querySelector('[data-acoes-senha]');
        const sucessoSenha = formSenha.querySelector('[data-sucesso-senha]');
        let fechandoSenha = false;

        function abrirSenha() {
            document.querySelectorAll('dialog[open]').forEach(function (outro) {
                if (outro !== modalSenha) outro.close();
            });
            feedbackSenha.hidden = true;
            conteudoSenha.hidden = false;
            acoesSenha.hidden = false;
            sucessoSenha.hidden = true;
            formSenha.classList.remove('pf-modal__cartao--concluido');
            modalSenha.classList.remove('pf-modal--concluido');
            modalSenha.classList.remove('pf-modal--saindo');
            modalSenha.showModal();
            const primeiroCampo = formSenha.querySelector('[name="senha_atual"]');
            if (primeiroCampo) primeiroCampo.focus({ preventScroll: true });
        }

        function fecharSenha() {
            if (fechandoSenha || !modalSenha.open) return;
            if (reduzido.matches) {
                modalSenha.close();
                formSenha.classList.remove('pf-modal__cartao--concluido');
                modalSenha.classList.remove('pf-modal--concluido');
                formSenha.reset();
                return;
            }
            fechandoSenha = true;
            modalSenha.classList.add('pf-modal--saindo');
            window.setTimeout(function () {
                modalSenha.close();
                formSenha.classList.remove('pf-modal__cartao--concluido');
                modalSenha.classList.remove('pf-modal--concluido');
                modalSenha.classList.remove('pf-modal--saindo');
                fechandoSenha = false;
                formSenha.reset();
                formSenha.querySelectorAll('input[type="password"]').forEach(function (campo) { campo.type = 'password'; });
            }, 180);
        }

        document.querySelectorAll('[data-abrir-alterar-senha]').forEach(function (botao) {
            botao.addEventListener('click', abrirSenha);
        });
        modalSenha.querySelectorAll('[data-fechar-senha]').forEach(function (botao) {
            botao.addEventListener('click', fecharSenha);
        });
        modalSenha.addEventListener('click', function (evento) {
            if (evento.target === modalSenha) fecharSenha();
        });
        modalSenha.addEventListener('cancel', function (evento) {
            evento.preventDefault();
            fecharSenha();
        });

        formSenha.querySelectorAll('[data-alternar-senha]').forEach(function (botao) {
            botao.addEventListener('click', function () {
                const campo = botao.parentElement.querySelector('input');
                const mostrar = campo.type === 'password';
                campo.type = mostrar ? 'text' : 'password';
                botao.setAttribute('aria-label', mostrar ? 'Ocultar senha' : 'Mostrar senha');
                botao.classList.toggle('pf-senha__olho--ativo', mostrar);
            });
        });

        formSenha.addEventListener('submit', async function (evento) {
            evento.preventDefault();
            feedbackSenha.hidden = true;
            const nova = formSenha.querySelector('[name="nova_senha"]').value;
            const confirmar = formSenha.querySelector('[name="confirmar_senha"]').value;
            if (nova !== confirmar) {
                feedbackSenha.textContent = 'A confirmação não corresponde à nova senha.';
                feedbackSenha.hidden = false;
                return;
            }
            if (!/(?=.*[A-Za-z])(?=.*\d).{8,}/.test(nova)) {
                feedbackSenha.textContent = 'A senha deve ter pelo menos 8 caracteres, incluindo letras e números.';
                feedbackSenha.hidden = false;
                return;
            }

            const botao = formSenha.querySelector('[type="submit"]');
            botao.disabled = true;
            try {
                const resposta = await fetch(formSenha.action, {
                    method: 'POST',
                    body: new FormData(formSenha),
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'fetch' }
                });
                const dados = await resposta.json();
                if (!resposta.ok || !dados.ok) throw new Error(dados.mensagem || 'Não foi possível alterar a senha.');
                conteudoSenha.hidden = true;
                acoesSenha.hidden = true;
                sucessoSenha.hidden = false;
                formSenha.classList.add('pf-modal__cartao--concluido');
                modalSenha.classList.add('pf-modal--concluido');
            } catch (erro) {
                feedbackSenha.textContent = erro.message || 'Erro de conexão. Tente novamente.';
                feedbackSenha.hidden = false;
            } finally {
                botao.disabled = false;
            }
        });
    }
})();

(function () {
    'use strict';
    const modal = document.getElementById('modal-sobre-openway');
    if (!modal || typeof modal.showModal !== 'function') return;

    const reduzido = window.matchMedia('(prefers-reduced-motion: reduce)');
    let fechando = false;

    function abrir() {
        document.querySelectorAll('dialog[open]').forEach(function (outro) {
            if (outro !== modal) outro.close();
        });
        modal.classList.remove('pf-modal--saindo');
        modal.showModal();
        const fecharBotao = modal.querySelector('[data-fechar-sobre-openway]');
        if (fecharBotao) fecharBotao.focus({ preventScroll: true });
    }

    function fechar() {
        if (fechando || !modal.open) return;
        if (reduzido.matches) {
            modal.close();
            return;
        }
        fechando = true;
        modal.classList.add('pf-modal--saindo');
        window.setTimeout(function () {
            modal.close();
            modal.classList.remove('pf-modal--saindo');
            fechando = false;
        }, 180);
    }

    document.querySelectorAll('[data-abrir-sobre-openway]').forEach(function (botao) {
        botao.addEventListener('click', abrir);
    });
    modal.querySelectorAll('[data-fechar-sobre-openway]').forEach(function (botao) {
        botao.addEventListener('click', fechar);
    });
    modal.addEventListener('click', function (evento) {
        if (evento.target === modal) fechar();
    });
    modal.addEventListener('cancel', function (evento) {
        evento.preventDefault();
        fechar();
    });
})();

(function () {
    'use strict';

    const config = {
        relatos: 'modal-todos-relatos',
        rotas: 'modal-todas-rotas'
    };
    const reduzido = window.matchMedia('(prefers-reduced-motion: reduce)');
    let fechando = false;
    let modalAtivo = null;
    let focoAnterior = null;

    function abrir(tipo) {
        const id = config[tipo];
        const modal = id ? document.getElementById(id) : null;
        if (!modal || typeof modal.showModal !== 'function') return;

        document.querySelectorAll('dialog[open]').forEach(function (outro) {
            if (outro !== modal) outro.close();
        });

        modalAtivo = modal;
        focoAnterior = document.activeElement;
        fechando = false;
        modal.classList.remove('pf-modal--saindo');
        modal.showModal();

        const fecharBotao = modal.querySelector('[data-fechar-modal-lista]');
        if (fecharBotao) fecharBotao.focus({ preventScroll: true });
    }

    function fechar(modal) {
        if (!modal || fechando || !modal.open) return;
        if (reduzido.matches) {
            modal.close();
            if (focoAnterior) focoAnterior.focus({ preventScroll: true });
            modalAtivo = null;
            return;
        }

        fechando = true;
        modal.classList.add('pf-modal--saindo');
        window.setTimeout(function () {
            modal.close();
            modal.classList.remove('pf-modal--saindo');
            fechando = false;
            if (focoAnterior) focoAnterior.focus({ preventScroll: true });
            modalAtivo = null;
        }, 180);
    }

    document.querySelectorAll('[data-abrir-modal-lista]').forEach(function (botao) {
        botao.addEventListener('click', function () {
            abrir(botao.getAttribute('data-abrir-modal-lista'));
        });
    });

    document.querySelectorAll('.pf-modal--lista').forEach(function (modal) {
        modal.querySelectorAll('[data-fechar-modal-lista]').forEach(function (botao) {
            botao.addEventListener('click', function () { fechar(modal); });
        });
        modal.addEventListener('click', function (evento) {
            if (evento.target === modal) fechar(modal);
        });
        modal.addEventListener('cancel', function (evento) {
            evento.preventDefault();
            fechar(modal);
        });
    });
})();
