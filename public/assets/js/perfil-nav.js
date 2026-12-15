
(() => {
    const main = document.querySelector('.app-main');

    if (!main) return;

    async function abrirPerfil(url, addHistory = true) {
        try {
            const response = await fetch(
                url + (url.includes('?') ? '&' : '?') + 'parcial=1',
                {
                    headers: {
                        'X-Requested-With': 'fetch'
                    }
                }
            );

            if (!response.ok) {
                throw new Error();
            }

            const html = await response.text();

            main.innerHTML = html;

            document.title = 'Meu perfil · OpenWay';

            document.querySelectorAll('.menu-link').forEach(a => {
                a.removeAttribute('aria-current');
            });

            if (addHistory) {
                history.pushState(
                    { perfil: true },
                    '',
                    url
                );
            }

            if (window.OpenWayInitPerfil) {
                window.OpenWayInitPerfil(main);
            }

            main.focus({
                preventScroll: true
            });

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

        } catch {
            location.href = url;
        }
    }

    document.addEventListener('click', e => {
        const link = e.target.closest('[data-perfil-link]');

        if (link) {
            e.preventDefault();
            abrirPerfil(link.href);
        }
    });

    window.addEventListener('popstate', () => {
        if (location.search.includes('pagina=perfil')) {
            abrirPerfil(location.href, false);
        } else {
            location.reload();
        }
    });

})();
