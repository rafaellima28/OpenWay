// OpenWay - janela de acesso (login e cadastro): abrir, fechar, trocar de cartão e mostrar/ocultar a senha
// Sem JavaScript, os links para index.php?pagina=login e pagina=cadastro levam para a tela de início.

(function () {
    'use strict';

        // ---------- Envio dos formulários (login e cadastro) ----------
    // Manda o formulário por fetch e devolve {status, dados}, ou null se falhar (sem rede, resposta que não é JSON).
    window.OpenWayAcesso = {
        enviar: async function (form) {
            try {
                const resposta = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json' }
                });

                return { status: resposta.status, dados: await resposta.json() };
            } catch (erro) {
                return null;
            }
        },

        mensagemDeFalha: 'Sem conexão. Verifique a internet.',

        // Mostra (ou esconde, com texto vazio) o erro no lugar do subtítulo do cartão
        mostrarErro: function (cartao, texto) {
            const subtitulo = cartao.querySelector('[data-subtitulo]');
            const erro = cartao.querySelector('[data-erro-login], [data-erro-cadastro]');

            subtitulo.hidden = texto !== '';
            erro.hidden = texto === '';
            // limpa antes de escrever, para o leitor de tela anunciar também um erro repetido
            erro.textContent = '';
            if (texto !== '') {
                window.setTimeout(function () { erro.textContent = texto; }, 30);
            }
        }
    };

    const janela = document.getElementById('modal-acesso');

    if (!janela || typeof janela.showModal !== 'function') {
        return;
    }

    // ---------- Olho da senha (um no login e outro no cadastro) ----------
    janela.querySelectorAll('.campo__olho').forEach(function (botao) {
        const campo = botao.closest('.campo').querySelector('.campo__entrada');

        botao.addEventListener('click', function () {
            const mostrando = campo.type === 'text';

            campo.type = mostrando ? 'password' : 'text';
            botao.setAttribute('aria-pressed', String(!mostrando));
            botao.setAttribute('aria-label', mostrando ? 'Mostrar senha' : 'Ocultar senha');
            botao.classList.toggle('campo__olho--ativo', !mostrando);
        });
    });


        // ---------- Login: envia por fetch e mostra o erro dentro da janela ----------
    const formLogin = document.getElementById('form-login');

    if (formLogin) {
        const cartaoLogin = formLogin.closest('.cartao');
        const botaoLogin = formLogin.querySelector('button[type="submit"]');
        let enviando = false;

        formLogin.addEventListener('submit', async function (evento) {
            evento.preventDefault();

            if (enviando) {
                return;
            }

            const email = formLogin.elements.email;
            const senha = formLogin.elements.senha;

            if (!email.value.trim() || !senha.value) {
                window.OpenWayAcesso.mostrarErro(cartaoLogin, 'Informe seu e-mail e sua senha.');
                (email.value.trim() ? senha : email).focus();
                return;
            }

            enviando = true;
            botaoLogin.disabled = true;
            window.OpenWayAcesso.mostrarErro(cartaoLogin, '');

            const resultado = await window.OpenWayAcesso.enviar(formLogin);

            enviando = false;
            botaoLogin.disabled = false;

            if (resultado && resultado.dados.ok) {
                window.location.assign(resultado.dados.redirect);
                return;
            }

            window.OpenWayAcesso.mostrarErro(cartaoLogin, resultado
                ? (resultado.dados.mensagem || 'Não foi possível entrar. Tente de novo.')
                : window.OpenWayAcesso.mensagemDeFalha);

            senha.value = '';
            senha.focus();
        });
    }

    // ---------- Troca entre os cartões (login <-> cadastro) ----------
    const cartoes = Array.from(janela.querySelectorAll('[data-cartao]'));

    // Ajuste aqui para deixar a animação mais rápida ou mais lenta (milissegundos)
    const TEMPO_SAIDA = 180;
    const TEMPO_ENTRADA = 260;
    const DESLOCAMENTO = 40; // px que o cartão anda ao sair e ao entrar

    // quem pediu menos movimento no sistema vê a troca direta
    const menosMovimento = window.matchMedia('(prefers-reduced-motion: reduce)');

    let visivel = cartoes.find(function (c) { return !c.hidden; }).dataset.cartao;
    let desejado = visivel;
    let trocaEmAndamento = null;

    function cartaoDe(nome) {
        return janela.querySelector('[data-cartao="' + nome + '"]');
    }

    async function executarTroca() {
        // o laço cobre o caso de a pessoa clicar de novo no meio da animação
        while (visivel !== desejado) {
            const sai = cartaoDe(visivel);
            const entra = cartaoDe(desejado);
            const animar = !menosMovimento.matches && typeof sai.animate === 'function';

            let saida = null;

            sai.inert = true; // evita cliques no cartão que está saindo

            if (animar) {
                saida = sai.animate([
                    { opacity: 1, transform: 'none' },
                    { opacity: 0, transform: 'translateX(' + -DESLOCAMENTO + 'px)' }
                ], { duration: TEMPO_SAIDA, easing: 'ease-in', fill: 'forwards' });
                await saida.finished;
            }

            // o novo cartão só aparece depois que o outro saiu
            sai.hidden = true;
            sai.inert = false;
            if (saida) {
                saida.cancel();
            }

            entra.hidden = false;
            visivel = entra.dataset.cartao;

            if (animar) {
                await entra.animate([
                    { opacity: 0, transform: 'translateX(' + DESLOCAMENTO + 'px)' },
                    { opacity: 1, transform: 'none' }
                ], { duration: TEMPO_ENTRADA, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' }).finished;
            }
        }
    }

    function trocarPara(nome) {
        desejado = nome;

        if (!trocaEmAndamento) {
            trocaEmAndamento = executarTroca().finally(function () {
                trocaEmAndamento = null;
            });
        }

        return trocaEmAndamento;
    }

    // Com a janela fechada não há o que animar: já deixa o cartão certo à mostra
    function mostrarDireto(nome) {
        cartoes.forEach(function (c) {
            c.hidden = c.dataset.cartao !== nome;
            c.inert = false;
        });
        visivel = nome;
        desejado = nome;
    }

    // Leva o foco para o primeiro campo visível do cartão
    function focar(nome) {
        const campos = Array.from(cartaoDe(nome).querySelectorAll('.campo__entrada'));
        const campo = campos.find(function (c) { return !c.closest('[inert]'); });

        if (campo) {
            campo.focus({ preventScroll: true });
        }
    }

    // ---------- Abrir e fechar ----------
    function abrir(nome) {
        // se a janela "Avisar um problema" (ou outra) estiver aberta, fecha antes
        document.querySelectorAll('dialog[open]').forEach(function (d) {
            if (d !== janela) {
                d.close();
            }
        });

        if (janela.open) {
            return trocarPara(nome).then(function () { focar(nome); });
        }

        mostrarDireto(nome);
        janela.showModal();
        focar(nome);
    }

    // Avisa o servidor para onde voltar depois de entrar (?voltar=reportar/novo).
    // Quem guarda isso é o AuthController, na sessão; a resposta (um redirecionamento) é ignorada.
    function sincronizarDestino(endereco) {
        if (typeof fetch === 'function') {
            fetch(endereco, { credentials: 'same-origin', redirect: 'manual' }).catch(function () { /* sem problema */ });
        }
    }

    // Qualquer link para login ou cadastro (menu, janela "Avisar um problema", troca entre os cartões) abre a janela.
    document.addEventListener('click', function (evento) {
        if (evento.defaultPrevented || evento.button !== 0 || evento.metaKey || evento.ctrlKey || evento.shiftKey || evento.altKey) {
            return;
        }

        const link = evento.target.closest('a[href]');

        if (!link) {
            return;
        }

        let endereco;

        try {
            endereco = new URL(link.href, window.location.href);
        } catch (erro) {
            return; // endereço inválido: deixa o link seguir normalmente
        }

        const pagina = endereco.searchParams.get('pagina');

        if (endereco.origin !== window.location.origin || (pagina !== 'login' && pagina !== 'cadastro')) {
            return;
        }

        evento.preventDefault();

        // links de dentro da janela só trocam de cartão: não mexem no destino guardado
        if (!janela.contains(link)) {
            sincronizarDestino(endereco.href);
        }

        abrir(pagina);
    });

    // Botão X e clique no fundo escurecido fecham. Soltar o mouse fora depois de selecionar
    // texto num campo não conta como clique no fundo.
    let apertouNoFundo = false;

    janela.addEventListener('mousedown', function (evento) {
        apertouNoFundo = evento.target === janela;
    });

    janela.addEventListener('click', function (evento) {
        if ((evento.target === janela && apertouNoFundo) || evento.target.closest('[data-fechar-acesso]')) {
            janela.close();
        }
    });

    // Vindo de outro endereço (?acesso=login ou ?acesso=cadastro), abre sozinha e limpa o endereço.
    const params = new URLSearchParams(window.location.search);
    const acesso = params.get('acesso');

    if (acesso === 'login' || acesso === 'cadastro') {
        abrir(acesso);
        params.delete('acesso');

        const resto = params.toString();
        window.history.replaceState(null, '', window.location.pathname + (resto ? '?' + resto : ''));
    }
})();