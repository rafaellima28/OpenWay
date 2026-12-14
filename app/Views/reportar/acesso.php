<?php
/**
 * Tela de escolha antes de avisar um problema.
 *
 * @var string $csrf
 * @var string $urlEntrar
 * @var string $urlCadastro
 */
?>
<div class="ini rep">
    <section class="ini-cartao rep-cartao" aria-labelledby="titulo">
        <header class="rep-topo">
            <span class="rep-icone" aria-hidden="true"><?= icone('alerta') ?></span>
            <div>
                <h1 id="titulo" tabindex="-1">Avisar um problema</h1>
                <p>Viu algo que não está funcionando? Seu aviso ajuda a gestão a corrigir e outras pessoas a se planejar.</p>
            </div>
        </header>

        <div class="rep-bloco">
            <h2>Com conta</h2>
            <p>Anexe uma foto e acompanhe o andamento do seu aviso.</p>
            <div class="rep-acoes">
                <a class="ini-btn ini-btn--primario" href="<?= e($urlEntrar) ?>">Entrar</a>
                <a class="ini-btn ini-btn--contorno" href="<?= e($urlCadastro) ?>">Criar conta</a>
            </div>
        </div>

        <div class="rep-bloco rep-bloco--visitante">
            <h2>Sem conta</h2>
            <p>Você pode avisar agora. O aviso não aceita foto e tem limite de envios.</p>
            <form method="post" action="<?= e(url('reportar/visitante')) ?>">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <button class="ini-btn rep-btn-visitante" type="submit">Continuar sem conta</button>
            </form>
        </div>
    </section>
</div>