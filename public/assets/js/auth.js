// OpenWay - tela de acesso: mostrar/ocultar a senha e alternar entre login e cadastro

(function () {
    // ---------- Olho da senha (um no login e outro no cadastro) ----------
    document.querySelectorAll('.campo__olho').forEach(function (botao) {
        const campo = botao.closest('.campo').querySelector('.campo__entrada');

        botao.addEventListener('click', function () {
            const mostrando = campo.type === 'text';

            campo.type = mostrando ? 'password' : 'text';
            botao.setAttribute('aria-pressed', String(!mostrando));
            botao.setAttribute('aria-label', mostrando ? 'Mostrar senha' : 'Ocultar senha');
            botao.classList.toggle('campo__olho--ativo', !mostrando);
        });
    });

    // ---------- Troca de cartão com animação ----------
    const cartoes = Array.from(document.querySelectorAll('[data-cartao]'));

    // Ajuste aqui para deixar a animação mais rápida ou mais lenta (milissegundos)
    const TEMPO_SAIDA = 650;
    const TEMPO_ENTRADA = 750;

    // Quanto o cartão anda (em "px do design", como no auth.css)
    const RECUO = 45;           // para a esquerda, antes de sair
    const INICIO_ENTRADA = 120; // de onde o novo cartão vem, à direita

    // quem pediu menos movimento no sistema vê a troca direta
    const menosMovimento = window.matchMedia('(prefers-reduced-motion: reduce)');

    let visivel = cartoes.find(function (c) { return !c.hidden; }).dataset.cartao;
    let desejado = visivel;
    let trocaEmAndamento = null;

    function cartaoDe(nome) {
        return document.querySelector('[data-cartao="' + nome + '"]');
    }

    // O cartão inteiro recua um pouco para a esquerda e depois sai pela direita
    function animarSaida(cartao, u) {
        const ateSumir = window.innerWidth - cartao.getBoundingClientRect().left + 60 * u;

        return cartao.animate([
            { transform: 'translateX(0)', easing: 'cubic-bezier(0.33, 1, 0.68, 1)' },
            { transform: 'translateX(' + -RECUO * u + 'px)', offset: 0.35, easing: 'cubic-bezier(0.55, 0, 0.85, 0.35)' },
            { transform: 'translateX(' + ateSumir + 'px)' }
        ], { duration: TEMPO_SAIDA, fill: 'forwards' });
    }

    // O novo cartão vem da direita, aparecendo e desacelerando devagar
    function animarEntrada(cartao, u) {
        return cartao.animate([
            { transform: 'translateX(' + INICIO_ENTRADA * u + 'px)', opacity: 0 },
            { transform: 'translateX(0)', opacity: 1 }
        ], { duration: TEMPO_ENTRADA, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' });
    }

    async function executarTroca() {
        // o laço cobre o caso de a pessoa usar o Voltar do navegador no meio da animação
        while (visivel !== desejado) {
            const sai = cartaoDe(visivel);
            const entra = cartaoDe(desejado);
            const animar = !menosMovimento.matches && typeof sai.animate === 'function';
            const u = Math.min(window.innerWidth / 1672, window.innerHeight / 941);
            let saida = null;

            sai.inert = true; // evita cliques no cartão que está saindo

            if (animar) {
                saida = animarSaida(sai, u);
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
            document.title = entra.dataset.titulo;

            if (animar) {
                await animarEntrada(entra, u).finished;
            }
        }
    }

    function mostrar(nome) {
        desejado = nome;

        if (!trocaEmAndamento) {
            trocaEmAndamento = executarTroca().finally(function () {
                trocaEmAndamento = null;
            });
        }

        return trocaEmAndamento;
    }

    // Leva o foco para o primeiro campo visível do cartão
    function focar(nome) {
        const campo = cartaoDe(nome).querySelector('.campo__entrada:not([inert] *)');

        if (campo) {
            campo.focus({ preventScroll: true });
        }
    }

    document.addEventListener('click', function (evento) {
        const link = evento.target.closest('a[href*="pagina=login"], a[href*="pagina=cadastro"]');

        // Ctrl/Cmd/Shift + clique continua abrindo em outra aba ou janela
        if (!link || evento.ctrlKey || evento.metaKey || evento.shiftKey) {
            return;
        }

        const destino = link.href.includes('pagina=cadastro') ? 'cadastro' : 'login';

        evento.preventDefault();
        history.pushState(null, '', link.href);
        mostrar(destino).then(function () {
            focar(destino);
        });
    });

    // Botões Voltar/Avançar do navegador
    window.addEventListener('popstate', function () {
        const pagina = new URLSearchParams(location.search).get('pagina');

        mostrar(pagina === 'cadastro' ? 'cadastro' : 'login');
    });
})();