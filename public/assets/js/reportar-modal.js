/* OpenWay - abre "Avisar um problema" como janela modal na própria tela.
   Sem JavaScript, os links continuam levando para a tela index.php?pagina=reportar. */
(function () {
    'use strict';

    var janela = document.getElementById('modal-reportar');
    if (!janela || typeof janela.showModal !== 'function') {
        return;
    }

    function abrir() {
        if (!janela.open) {
            janela.showModal();
        }
    }

    // Qualquer link para a tela "reportar" (menu, atalhos da home, busca) abre a janela.
    document.addEventListener('click', function (ev) {
        if (ev.defaultPrevented || ev.button !== 0 || ev.metaKey || ev.ctrlKey || ev.shiftKey || ev.altKey) {
            return;
        }

        var link = ev.target.closest('a[href]');
        if (!link) {
            return;
        }

        try {
            var url = new URL(link.href, window.location.href);
            if (url.origin === window.location.origin && url.searchParams.get('pagina') === 'reportar') {
                ev.preventDefault();
                abrir();
            }
        } catch (erro) {
            /* endereço inválido: deixa o link seguir normalmente */
        }
    });

    // Botão X e clique fora da janela (no fundo escurecido) fecham.
    janela.addEventListener('click', function (ev) {
        if (ev.target === janela || ev.target.closest('[data-fechar]')) {
            janela.close();
        }
    });

    // Vindo de uma tela que exige escolha (?avisar=1), abre sozinha e limpa o endereço.
    var params = new URLSearchParams(window.location.search);
    if (params.get('avisar') === '1') {
        abrir();
        params.delete('avisar');
        var resto = params.toString();
        window.history.replaceState(null, '', window.location.pathname + (resto ? '?' + resto : ''));
    }
})();