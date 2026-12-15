<?php
/** Cartão de login (incluído por auth/acesso.php). Usa $img, $csrf e $tela. */

/** @var string $img */
/** @var string $csrf */
/** @var string $tela */
/** @var string|null $erroLogin  mensagem de erro (só quando o login foi recusado sem JavaScript) */
/** @var array<string,mixed> $antigo o que a pessoa digitou (nunca a senha) */

?>
<section class="cartao cartao--login" data-cartao="login" aria-labelledby="titulo-login"
         data-titulo="Login · <?= e(APP_NOME) ?>" <?= $tela === 'login' ? '' : 'hidden' ?>>
    <h2 class="cartao__titulo" id="titulo-login">Bem-vindo(a) ao OpenWay!</h2>
    <p class="cartao__subtitulo" data-subtitulo<?= empty($erroLogin) ? '' : ' hidden' ?>>Faça login para acessar o mapa do campus.</p>
    <!-- Erro do login: ocupa o lugar do subtítulo (o cartão tem altura fixa). O auth.js preenche; sem JavaScript o servidor já manda pronto -->
    <p class="cartao__subtitulo cartao__subtitulo--erro" role="alert" data-erro-login<?= empty($erroLogin) ? ' hidden' : '' ?>><?= e($erroLogin ?? '') ?></p>

    <form class="form" id="form-login" action="<?= BASE_URL ?>/index.php?pagina=login" method="post" novalidate>
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

        <div class="campo">
            <img class="campo__icone campo__icone--usuario" src="<?= $img ?>/usuario.svg" alt="">
            <label class="sr-only" for="login-email">E-mail</label>
            <input class="campo__entrada" type="email" id="login-email" name="email"
                   placeholder="E-mail" autocomplete="username" required
                   value="<?= e($tela === 'login' ? (string) ($antigo['email'] ?? '') : '') ?>">
        </div>

        <div class="campo">
            <img class="campo__icone campo__icone--senha" src="<?= $img ?>/senha.svg" alt="">
            <label class="sr-only" for="login-senha">Senha</label>
            <input class="campo__entrada" type="password" id="login-senha" name="senha"
                   placeholder="Senha" autocomplete="current-password" required>
            <button class="campo__olho" type="button"
                    aria-label="Mostrar senha" aria-pressed="false">
                <img src="<?= $img ?>/ocultar-senha.svg" alt="">
            </button>
        </div>

        <div class="form__opcoes">
            <label class="lembrar">
                <input class="lembrar__caixa" type="checkbox" name="lembrar" value="1">
                <span>Lembrar meu acesso</span>
            </label>
            <!-- TODO: trocar "#" pela tela de recuperação de senha -->
            <a class="link link--sublinhado" href="#">Esqueceu sua senha?</a>
        </div>

        <button class="botao" type="submit">
            <img src="<?= $img ?>/entrar.svg" alt="">
            <span>Entrar</span>
        </button>

        <div class="separador"><span>Ou acesse com</span></div>

        <!-- TODO: ligar os três botões ao login social quando existir -->
        <div class="sociais">
            <button class="social" type="button">
                <img src="<?= $img ?>/google.svg" alt="">
                <span>Google</span>
            </button>
            <button class="social" type="button">
                <img src="<?= $img ?>/facebook.svg" alt="">
                <span>Facebook</span>
            </button>
            <button class="social" type="button">
                <img src="<?= $img ?>/x.svg" alt="">
                <span>Twitter</span>
            </button>
        </div>

        <p class="cartao__troca">Não tem uma conta? <a class="link link--forte" href="<?= BASE_URL ?>/index.php?pagina=cadastro" data-ir-para="cadastro">Cadastre-se</a></p>
    </form>
</section>
