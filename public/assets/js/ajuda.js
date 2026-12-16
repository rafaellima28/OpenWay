(() => {
    'use strict';

    const form = document.querySelector('[data-ajuda-form]');
    if (!form) return;

    const campoLocal = form.querySelector('[data-ajuda-local]');
    const texto = document.querySelector('[data-ajuda-texto]');
    const botaoCopiar = document.querySelector('[data-ajuda-copiar]');
    const status = document.querySelector('[data-ajuda-status]');
    const botaoSemJs = form.querySelector('[data-ajuda-sem-js]');
    const linksWhats = document.querySelectorAll('[data-whatsapp]');

    // Com JavaScript, a mensagem muda na hora: o botão "Atualizar" some e o "Copiar" aparece.
    if (botaoSemJs) botaoSemJs.hidden = true;
    if (botaoCopiar) botaoCopiar.hidden = false;

    function montarMensagem() {
        const marcada = form.querySelector('input[name="situacao"]:checked');
        if (!marcada) return '';

        const base = marcada.dataset.base || 'Preciso de ajuda';
        const sufixo = marcada.dataset.sufixo || '';
        const local = campoLocal.value.replace(/[\u0000-\u001f\u007f]/g, ' ').trim().slice(0, 60);

        return base + (local !== '' ? sufixo.replace('%s', local) : '') + '.';
    }

    function atualizar() {
        const mensagem = montarMensagem();
        if (texto) texto.textContent = mensagem;

        linksWhats.forEach((link) => {
            link.href = 'https://wa.me/' + link.dataset.whatsapp + '?text=' + encodeURIComponent(mensagem);
        });
    }

    async function copiar() {
        const mensagem = montarMensagem();
        try {
            await navigator.clipboard.writeText(mensagem);
            status.textContent = 'Mensagem copiada.';
        } catch (erro) {
            const area = document.createElement('textarea');
            area.value = mensagem;
            area.setAttribute('readonly', '');
            area.style.position = 'fixed';
            area.style.opacity = '0';
            document.body.appendChild(area);
            area.select();
            const ok = document.execCommand && document.execCommand('copy');
            document.body.removeChild(area);
            status.textContent = ok ? 'Mensagem copiada.' : 'Não foi possível copiar. Selecione o texto e copie manualmente.';
        }
    }

    form.addEventListener('submit', (evento) => evento.preventDefault());
    form.addEventListener('change', atualizar);
    campoLocal.addEventListener('input', atualizar);
    if (botaoCopiar) botaoCopiar.addEventListener('click', copiar);

    atualizar();
})();