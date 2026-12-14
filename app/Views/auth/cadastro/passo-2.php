<?php
/**
 * Cadastro - passo 2 de 3: Vínculo com o IFPE.
 * Incluído dentro de um <section class="painel"> de partials/cartao-cadastro.php (usa $imgCadastro).
 */

/** @var string $imgCadastro */

?>
<div class="painel__corpo painel__corpo--vinculo">
    <h3 class="painel__titulo" id="titulo-vinculo" tabindex="-1">Você tem vínculo com o IFPE?</h3>
    <p class="painel__dica">Selecione uma opção.</p>

    <div class="opcoes opcoes--lista" role="radiogroup" aria-labelledby="titulo-vinculo">
        <label class="opcao">
            <input class="sr-only" type="radio" name="vinculo" value="sim" required<?= ($antigo['vinculo'] ?? '') === 'sim' ? ' checked' : '' ?>>
            <span class="opcao__marca opcao__marca--redonda" aria-hidden="true"></span>
            <span class="opcao__texto">Sim, tenho vínculo com o IFPE</span>
        </label>

        <label class="opcao">
            <input class="sr-only" type="radio" name="vinculo" value="nao" required<?= ($antigo['vinculo'] ?? '') === 'nao' ? ' checked' : '' ?>>
            <span class="opcao__marca opcao__marca--redonda" aria-hidden="true"></span>
            <span class="opcao__texto">Não, sou do público geral</span>
        </label>
    </div>
</div>

<button class="botao" type="button" data-acao="avancar">
    <span>Continuar</span>
    <img src="<?= $imgCadastro ?>/seta-direita.svg" alt="">
</button>

<p class="cartao__troca">
    <button class="link link--sublinhado link--botao" type="button" data-acao="voltar">Voltar para dados pessoais</button>
</p>
