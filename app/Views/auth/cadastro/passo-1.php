<?php
/**
 * Cadastro - passo 1 de 3: Dados pessoais.
 * Incluído dentro de um <section class="painel"> de partials/cartao-cadastro.php (usa $img e $imgCadastro).
 */

/** @var string $imgCadastro */
/** @var string $img */
/** @var array<string,mixed> $antigo */
?>
<div class="painel__corpo painel__corpo--dados">
    <div class="campo">
        <img class="campo__icone campo__icone--usuario" src="<?= $img ?>/usuario.svg" alt="">
        <label class="sr-only" for="nome">Nome</label>
        <input class="campo__entrada" type="text" id="nome" name="nome"
               placeholder="Nome" autocomplete="name" maxlength="120" required
               value="<?= e((string) ($antigo['nome'] ?? '')) ?>">
    </div>

    <div class="campo">
        <img class="campo__icone campo__icone--email" src="<?= $imgCadastro ?>/email.svg" alt="">
        <label class="sr-only" for="email">E-mail</label>
        <input class="campo__entrada" type="email" id="email" name="email"
               placeholder="E-mail" autocomplete="email" maxlength="150" required
               value="<?= e((string) ($antigo['email'] ?? '')) ?>">
    </div>

    <div class="campo">
        <img class="campo__icone campo__icone--senha" src="<?= $img ?>/senha.svg" alt="">
        <label class="sr-only" for="cadastro-senha">Senha</label>
        <input class="campo__entrada" type="password" id="cadastro-senha" name="senha"
               placeholder="Senha (mínimo 8 caracteres)" autocomplete="new-password"
               minlength="8" maxlength="72" required>
        <button class="campo__olho" type="button"
                aria-label="Mostrar senha" aria-pressed="false">
            <img src="<?= $img ?>/ocultar-senha.svg" alt="">
        </button>
    </div>

        <div class="campo">
        <img class="campo__icone campo__icone--senha" src="<?= $img ?>/senha.svg" alt="">
        <label class="sr-only" for="cadastro-confirmar-senha">Confirmar senha</label>
        <input class="campo__entrada" type="password" id="cadastro-confirmar-senha" name="confirmar_senha"
               placeholder="Confirmar senha" autocomplete="new-password"
               minlength="8" maxlength="72" required>
        <button class="campo__olho" type="button"
                aria-label="Mostrar senha" aria-pressed="false">
            <img src="<?= $img ?>/ocultar-senha.svg" alt="">
        </button>
    </div>
</div>

<button class="botao" type="button" data-acao="avancar">
    <span>Continuar</span>
    <img src="<?= $imgCadastro ?>/seta-direita.svg" alt="">
</button>

<p class="cartao__troca">Já tem uma conta? <a class="link link--forte" href="<?= BASE_URL ?>/index.php?pagina=login" data-ir-para="login">Faça login</a></p>
