<?php
/**
 * Tela "Pedir ajuda".
 *
 * Variáveis recebidas de AjudaController::index().
 *
 * @var array<string,array<string,string>> $situacoes situações com mensagem pronta
 * @var string                             $situacao  situação marcada
 * @var string                             $local     bloco/local digitado
 * @var string                             $mensagem  mensagem já montada
 * @var array<int,array<string,mixed>>     $contatos  contatos ativos do apoio
 * @var bool                               $erroBanco true se o banco falhou
 */
?>
<div class="aj">
    <header class="aj-topo">
        <h1 id="titulo" tabindex="-1">Pedir ajuda</h1>
        <p class="aj-lead">Escolha o que está acontecendo, diga onde você está e fale com o apoio do campus. A mensagem já vai pronta.</p>
    </header>

    <section class="aj-cartao" aria-labelledby="h-mensagem">
        <h2 id="h-mensagem">1. Monte sua mensagem</h2>

        <form class="aj-form" data-ajuda-form method="get" action="<?= BASE_URL ?>/index.php">
            <input type="hidden" name="pagina" value="ajuda">

            <fieldset class="aj-situacoes">
                <legend>Do que você precisa?</legend>
<?php foreach ($situacoes as $chave => $s): ?>
                <div class="aj-opcao">
                    <input type="radio" id="aj-s-<?= e($chave) ?>" name="situacao" value="<?= e($chave) ?>"
                           data-base="<?= e($s['base']) ?>" data-sufixo="<?= e($s['sufixo']) ?>"
                           <?= $situacao === $chave ? 'checked' : '' ?>>
                    <label for="aj-s-<?= e($chave) ?>">
                        <?= icone($s['icone']) ?>
                        <span><?= e($s['rotulo']) ?></span>
                    </label>
                </div>
<?php endforeach; ?>
            </fieldset>

            <div class="aj-campo">
                <label for="aj-local">Onde você está? <small>(bloco ou sala, opcional)</small></label>
                <input id="aj-local" name="local" type="text" maxlength="60" autocomplete="off"
                       placeholder="Ex.: bloco B" value="<?= e($local) ?>" data-ajuda-local>
                <p class="aj-dica">Você digita o local. O OpenWay não pede nem usa a localização do seu aparelho.</p>
            </div>

            <button class="ini-btn ini-btn--contorno" type="submit" data-ajuda-sem-js>Atualizar mensagem</button>
        </form>

        <div class="aj-previa">
            <p class="aj-previa-rotulo" id="aj-previa-rotulo">Mensagem que será enviada</p>
            <p class="aj-previa-texto" aria-labelledby="aj-previa-rotulo" data-ajuda-texto><?= e($mensagem) ?></p>
            <button class="ini-btn ini-btn--contorno" type="button" data-ajuda-copiar hidden>Copiar mensagem</button>
            <p class="sr-only" role="status" aria-live="polite" data-ajuda-status></p>
        </div>
    </section>

    <section aria-labelledby="h-contatos">
        <h2 id="h-contatos" class="aj-titulo-secao">2. Fale com o apoio do campus</h2>

<?php if ($erroBanco): ?>
        <p class="aj-msg aj-msg--erro" role="alert">
            <?= icone('alerta') ?>
            <span>Não foi possível carregar os contatos agora. Tente novamente em instantes.</span>
        </p>

<?php elseif ($contatos === []): ?>
        <div class="aj-cartao">
            <p class="aj-vazio"><strong>Os contatos do apoio ainda estão sendo confirmados com o campus.</strong></p>
            <p class="aj-vazio">Enquanto isso, procure um servidor ou a coordenação mais próxima. Você pode copiar a mensagem acima para mostrar a alguém.</p>
        </div>

<?php else: ?>
        <ul class="aj-contatos" role="list">
<?php foreach ($contatos as $c): ?>
<?php
    $digitosWhats = ContatoApoio::digitos($c['whatsapp'] ?? '');
    $linkWhats    = ContatoApoio::linkWhatsapp($c['whatsapp'] ?? '', $mensagem);
    $linkTel      = ContatoApoio::linkTelefone($c['telefone'] ?? '');
?>
            <li class="aj-contato">
                <div class="aj-contato-info">
                    <h3><?= e($c['nome']) ?></h3>
<?php if (!empty($c['funcao'])): ?>
                    <p class="aj-contato-funcao"><?= e($c['funcao']) ?></p>
<?php endif; ?>
<?php if (!empty($c['horario'])): ?>
                    <p class="aj-contato-horario"><?= icone('relogio') ?><span>Atendimento: <?= e($c['horario']) ?></span></p>
<?php endif; ?>
                </div>

                <div class="aj-contato-botoes">
<?php if ($linkWhats !== ''): ?>
                    <a class="ini-btn ini-btn--primario" href="<?= e($linkWhats) ?>" data-whatsapp="<?= e($digitosWhats) ?>"
                       target="_blank" rel="noopener noreferrer">
                        <span>WhatsApp com a mensagem pronta</span>
                        <span class="sr-only">(abre em nova aba)</span>
                    </a>
<?php endif; ?>
<?php if ($linkTel !== ''): ?>
                    <a class="ini-btn ini-btn--contorno" href="<?= e($linkTel) ?>">
                        <span>Ligar: <?= e($c['telefone']) ?></span>
                    </a>
<?php endif; ?>
<?php if ($linkWhats === '' && $linkTel === ''): ?>
                    <p class="aj-vazio">Contato sem telefone cadastrado.</p>
<?php endif; ?>
                </div>
            </li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
    </section>

    <aside class="aj-emergencia" aria-labelledby="h-emergencia">
        <h2 id="h-emergencia"><?= icone('alerta') ?><span>Emergência de saúde?</span></h2>
        <p>Não espere o apoio do campus: ligue para o SAMU.</p>
        <a class="ini-btn ini-btn--primario aj-btn-urgente" href="tel:192">Ligar para o SAMU: 192</a>
    </aside>

    <p class="aj-rodape">
        <a href="<?= e(URL_INICIO) ?>">Voltar ao início</a> ·
        <a href="<?= e(url('reportar')) ?>">Avisar um problema</a>
    </p>
</div>