
/* OpenWay - transição entre páginas do layout principal.
 * Mantém a navegação PHP tradicional e coordena saída,
 * indicador e entrada.
 */
(function () {
    'use strict';

    var CHAVE = 'openway-transicao-navegacao';
    var DURACAO_SAIDA = 130;

    var REDUZIR = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    var corpo = document.body;
    var principal = document.querySelector('.app-main');

    var indicador = document.querySelector(
        '.menu-link[aria-current="page"] .menu-indicador'
    );

    if (!corpo || !principal) {
        return;
    }

    function lerEstado() {
        try {
            var bruto = sessionStorage.getItem(CHAVE);

            if (!bruto) {
                return null;
            }

            sessionStorage.removeItem(CHAVE);

            return JSON.parse(bruto);
        } catch (erro) {
            return null;
        }
    }

    function aplicarEntrada() {
        var estado = lerEstado();

        if (!estado || estado.destino !== window.location.href) {
            return;
        }

        if (!REDUZIR) {
            corpo.classList.add('pagina-entrando');


            if (
                indicador &&
                estado.indicador &&
                typeof indicador.animate === 'function'
            ) {
                var atual = indicador.getBoundingClientRect();

                var dx = estado.indicador.left - atual.left;
                var dy = estado.indicador.top - atual.top;

                if (Math.abs(dx) > 1 || Math.abs(dy) > 1) {
                    indicador.animate(
                        [
                            {
                                transform: 'translate(' + dx + 'px, ' + dy + 'px)'
                            },
                            {
                                transform: 'translate(0px, 0px)'
                            }
                        ],
                        {
                            duration: 360,
                            easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                            fill: 'none'
                        }
                    );
                }
            }

            window.setTimeout(function () {
                corpo.classList.remove('pagina-entrando');
            }, 420);
        }
    }

    aplicarEntrada();

    document.addEventListener('click', function (evento) {
        if (
            REDUZIR ||
            evento.defaultPrevented ||
            evento.button !== 0 ||
            evento.metaKey ||
            evento.ctrlKey ||
            evento.shiftKey ||
            evento.altKey
        ) {
            return;
        }

        var link = evento.target.closest('a.menu-link');

        if (!link || link.target || link.hasAttribute('download')) {
            return;
        }

        var destino;

        try {
            destino = new URL(link.href, window.location.href);
        } catch (erro) {
            return;
        }

        if (
            destino.origin !== window.location.origin ||
            destino.href === window.location.href
        ) {
            return;
        }

        var retangulo = indicador
            ? indicador.getBoundingClientRect()
            : null;

        var estado = {
            destino: destino.href,

            indicador: retangulo
                ? {
                    left: retangulo.left,
                    top: retangulo.top
                }
                : null
        };

        try {
            sessionStorage.setItem(CHAVE, JSON.stringify(estado));
        } catch (erro) {
            return;
        }

        evento.preventDefault();

        corpo.classList.add('pagina-saindo');

        window.setTimeout(function () {
            window.location.assign(destino.href);
        }, DURACAO_SAIDA);
    });
})();
