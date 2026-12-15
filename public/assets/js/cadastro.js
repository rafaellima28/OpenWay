// OpenWay - cadastro em 3 passos: troca de passo com animação e validação de cada passo

(function () {
    const form = document.getElementById('form-cadastro');

    if (!form) {
        return;
    }

    const paineis = Array.from(form.querySelectorAll('.painel'));
    const indicadores = Array.from(document.querySelectorAll('.passos .passo'));
    const total = paineis.length;
    let atual = Number(form.dataset.passoInicial) || 1;

    // Mostra o passo `numero`: o atual fica no centro e os outros esperam nos lados
    function mostrar(numero, moverFoco) {
        atual = numero;

        paineis.forEach(function (painel, i) {
            const n = i + 1;

            painel.classList.toggle('painel--atual', n === numero);
            painel.classList.toggle('painel--antes', n < numero);
            painel.classList.toggle('painel--depois', n > numero);

            // painéis fora do centro não podem receber foco nem ser lidos
            painel.inert = n !== numero;
            painel.setAttribute('aria-hidden', String(n !== numero));
        });

        indicadores.forEach(function (indicador, i) {
            const ativo = i + 1 === numero;

            indicador.classList.toggle('passo--ativo', ativo);

            if (ativo) {
                indicador.setAttribute('aria-current', 'step');
            } else {
                indicador.removeAttribute('aria-current');
            }
        });

        if (moverFoco) {
            const painel = paineis[numero - 1];
            // passo 1: vai para o primeiro campo; nos outros, para o título (leitores de tela leem a pergunta)
            const alvo = numero === 1
                ? painel.querySelector('input')
                : painel.querySelector('.painel__titulo');

            if (alvo) {
                alvo.focus({ preventScroll: true });
            }
        }
    }

        // Confirmação da senha: precisa ser igual à senha (a mensagem aparece como a de qualquer campo)
    function conferirSenhas() {
        const senha = form.elements.senha;
        const confirmacao = form.elements.confirmar_senha;

        if (!senha || !confirmacao) {
            return;
        }

        confirmacao.setCustomValidity(
            confirmacao.value !== '' && confirmacao.value !== senha.value ? 'As senhas não são iguais.' : ''
        );
    }

    ['senha', 'confirmar_senha'].forEach(function (nome) {
        if (form.elements[nome]) {
            form.elements[nome].addEventListener('input', conferirSenhas);
        }
    });

    // Confere os campos do painel; mostra a mensagem do navegador no primeiro problema
    function validar(painel) {
        conferirSenhas();

        const campos = Array.from(painel.querySelectorAll('input'));

        for (const campo of campos) {
            if (!campo.checkValidity()) {
                campo.reportValidity();
                return false;
            }
        }

        // pelo menos uma caixa marcada (a opção "Prefiro não informar" existe para quem não quer responder)
        const caixas = Array.from(painel.querySelectorAll('input[type="checkbox"]'));

        if (caixas.length > 0 && !caixas.some(function (c) { return c.checked; })) {
            caixas[0].setCustomValidity('Selecione pelo menos uma opção.');
            caixas[0].reportValidity();
            return false;
        }

        return true;
    }

    // some o aviso das caixas assim que a pessoa marca alguma
    form.querySelectorAll('input[type="checkbox"]').forEach(function (caixa) {
        caixa.addEventListener('change', function () {
            form.querySelectorAll('input[type="checkbox"]').forEach(function (c) {
                c.setCustomValidity('');
            });
        });
    });

    function avancar() {
        if (atual < total && validar(paineis[atual - 1])) {
            mostrar(atual + 1, true);
        }
    }

    function voltar() {
        if (atual > 1) {
            mostrar(atual - 1, true);
        }
    }

    // ---------- Aviso de cadastro concluído ----------
    
    // ---------- Aviso de cadastro concluído ----------
    
    // ---------- Aviso de cadastro concluído ----------
    const cartao = form.closest('.cartao');
    const sucesso = document.getElementById('cadastro-sucesso');
    const botaoContinuar = document.getElementById('cadastro-continuar');

    // Exibe a animação e direciona para o login manual.
    function concluir(destino) {
        botaoContinuar.href = destino;

        cartao.classList.add('cartao--concluido');
        cartao.setAttribute('aria-labelledby', 'titulo-sucesso');

        sucesso.hidden = false;

        document.getElementById('titulo-sucesso').focus({
            preventScroll: true
        });
    }



    // Deixa o cadastro zerado, no passo 1, para a próxima vez
    function reiniciar() {
        cartao.classList.remove('cartao--concluido');
        cartao.setAttribute('aria-labelledby', 'titulo-cadastro');
        sucesso.hidden = true;

                window.OpenWayAcesso.mostrarErro(cartao, '');

        form.reset();
        conferirSenhas();
        form.querySelectorAll('.campo__olho--ativo').forEach(function (olho) {
            olho.click(); // volta a esconder a senha
        });
        mostrar(1, false);
    }

    // só reinicia depois que o cartão saiu da tela (assim o aviso não pisca durante a animação)
    new MutationObserver(function () {
        if (cartao.hidden && cartao.classList.contains('cartao--concluido')) {
            reiniciar();
        }
    }).observe(cartao, { attributes: true, attributeFilter: ['hidden'] });

    form.addEventListener('click', function (evento) {
        const botao = evento.target.closest('[data-acao]');

        if (!botao) {
            return;
        }

        if (botao.dataset.acao === 'avancar') {
            avancar();
        } else if (botao.dataset.acao === 'voltar') {
            voltar();
        }
    });

        let enviando = false;

    form.addEventListener('submit', async function (evento) {
        evento.preventDefault();

        // Enter dentro de um campo: nos passos 1 e 2 isso significa "Continuar"
        if (atual < total) {
            avancar();
            return;
        }

        if (enviando) {
            return;
        }

        // Finalizar: confere todos os passos antes de enviar
        for (let i = 0; i < total; i++) {
            if (!validar(paineis[i])) {
                mostrar(i + 1, false);
                validar(paineis[i]);
                return;
            }
        }

        const botao = form.querySelector('button[type="submit"]');

        enviando = true;
        botao.disabled = true;
        window.OpenWayAcesso.mostrarErro(cartao, '');

        const resultado = await window.OpenWayAcesso.enviar(form);

        enviando = false;
        botao.disabled = false;

        if (resultado && resultado.dados.ok) {
            form.elements.senha.value = ''; // a senha não precisa mais ficar no formulário
            form.elements.confirmar_senha.value = '';
            concluir(resultado.dados.redirect);
            return;
        }

        // Recusado: mostra o primeiro erro e volta para o passo onde está o problema
        const dados = resultado ? resultado.dados : {};
                const mensagem = dados.mensagem || Object.values(dados.erros || {})[0] || window.OpenWayAcesso.mensagemDeFalha;

        window.OpenWayAcesso.mostrarErro(cartao, mensagem);
        mostrar(dados.passo || 1, true);
    });

    mostrar(atual, false);
})();
