
(() => {

    function initPerfil(root = document) {

        const message = (text, error = false) => {
            const el = root.querySelector('#perfil-mensagem');

            if (!el) return;

            el.textContent = text;
            el.classList.toggle('erro', error);

            el.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        };

        async function send(form, onSuccess) {

            const button = form.querySelector(
                'button[type="submit"]'
            );

            if (button) button.disabled = true;

            try {

                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'fetch'
                    }
                });

                const data = await response.json();

                if (!response.ok || !data.ok) {
                    throw new Error(
                        data.mensagem || 'Não foi possível concluir.'
                    );
                }

                if (onSuccess) {
                    onSuccess(data);
                } else {
                    message(data.mensagem);
                }

            } catch (error) {

                message(
                    error.message || 'Erro de conexão.',
                    true
                );

            } finally {

                if (button) button.disabled = false;

            }
        }

        const profile = root.querySelector('#form-perfil');

        if (profile && !profile.dataset.ready) {

            profile.dataset.ready = '1';

            profile.addEventListener('submit', e => {

                e.preventDefault();

                send(profile, data => {

                    message(data.mensagem);

                    const name = document.querySelector(
                        '.menu-conta__nome strong'
                    );

                    if (name) {
                        name.textContent = data.nome;
                    }

                });

            });
        }

        const photo = root.querySelector('#foto-perfil');

        if (photo && !photo.dataset.ready) {

            photo.dataset.ready = '1';

            photo.addEventListener('change', () => {

                const file = photo.files[0];

                if (!file) return;

                if (file.size > 2 * 1024 * 1024) {

                    message(
                        'A foto deve ter no máximo 2 MB.',
                        true
                    );

                    photo.value = '';
                    return;
                }

                if (![
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ].includes(file.type)) {

                    message(
                        'Selecione uma imagem JPG, PNG ou WebP.',
                        true
                    );

                    photo.value = '';
                    return;
                }

                const url = URL.createObjectURL(file);

                root.querySelector('#perfil-avatar').innerHTML =
                    `<img src="${url}" alt="Prévia da foto">`;

            });
        }

        const password = root.querySelector('#form-senha');

        if (password && !password.dataset.ready) {

            password.dataset.ready = '1';

            password.addEventListener('submit', e => {

                e.preventDefault();

                send(password, () => {

                    password.reset();

                    message('Senha alterada com sucesso.');

                });

            });
        }

        const remove = root.querySelector('#form-excluir');

        if (remove && !remove.dataset.ready) {

            remove.dataset.ready = '1';

            remove.addEventListener('submit', e => {

                e.preventDefault();

                if (!confirm(
                    'Tem certeza de que deseja excluir permanentemente sua conta?'
                )) {
                    return;
                }

                send(remove, data => {

                    location.href = data.redirect;

                });

            });
        }

    }

    window.OpenWayInitPerfil = initPerfil;

    document.addEventListener('DOMContentLoaded', () => {
        initPerfil(document);
    });

})();
