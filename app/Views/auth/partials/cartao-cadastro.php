<?php
/**
 * Cartão de cadastro em 3 passos (incluído por auth/acesso.php). Usa $img, $csrf, $tela e $passo.
 *
 * Os três passos ficam dentro do mesmo formulário e o arquivo
 * public/assets/js/cadastro.js troca o passo visível (com animação) quando a
 * pessoa clica em "Continuar" ou em "Voltar". O conteúdo de cada passo está em
 * auth/cadastro/passo-N.php.
 */

/** @var string $csrf */
/** @var string $tela */
/** @var int $passo */

$errosCadastro = $errosCadastro ?? [];
$antigo        = $tela === 'cadastro' ? ($antigo ?? []) : [];
$erroCadastro  = $errosCadastro === [] ? null : (string) reset($errosCadastro); // mostra um erro de cada vez

$imgCadastro = BASE_URL . '/assets/img/cadastro';  // ícones só do cadastro

$nomesDosPassos = [
    1 => 'Dados pessoais',
    2 => 'Vínculo com o IFPE',
    3 => 'Tipo de deficiência',
];
?>
<section class="cartao cartao--cadastro" data-cartao="cadastro" aria-labelledby="titulo-cadastro"
         data-titulo="Cadastro · <?= e(APP_NOME) ?>" <?= $tela === 'cadastro' ? '' : 'hidden' ?>>
    <h2 class="cartao__titulo" id="titulo-cadastro">Crie sua conta no OpenWay</h2>
        <p class="cartao__subtitulo" data-subtitulo<?= $erroCadastro === null ? '' : ' hidden' ?>>Preencha seus dados para começar o cadastro.</p>
    <!-- Erro do cadastro: ocupa o lugar do subtítulo (o cartão tem altura fixa) -->
    <p class="cartao__subtitulo cartao__subtitulo--erro" role="alert" data-erro-cadastro<?= $erroCadastro === null ? ' hidden' : '' ?>><?= e($erroCadastro) ?></p>

    <!-- Indicador de passos: o passo atual fica azul e em destaque -->
    <ol class="passos" aria-label="Etapas do cadastro">
        <?php foreach ($nomesDosPassos as $numero => $nome): ?>
            <li class="passo<?= $numero === $passo ? ' passo--ativo' : '' ?>"
                <?= $numero === $passo ? 'aria-current="step"' : '' ?>>
                <span class="passo__numero"><?= $numero ?></span>
                <span class="passo__nome"><?= e($nome) ?></span>
            </li>
        <?php endforeach; ?>
    </ol>

    <form class="form" id="form-cadastro" data-passo-inicial="<?= $passo ?>"
          action="<?= BASE_URL ?>/index.php?pagina=cadastro" method="post" novalidate>
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

        <div class="palco">
            <?php foreach ($nomesDosPassos as $numero => $nome):
                $estado = $numero === $passo ? 'atual' : ($numero < $passo ? 'antes' : 'depois'); ?>
                <section class="painel painel--<?= $estado ?>" data-passo="<?= $numero ?>"
                         <?= $numero === $passo ? '' : 'inert aria-hidden="true"' ?>>
                    <?php require __DIR__ . '/../cadastro/passo-' . $numero . '.php'; ?>
                </section>
            <?php endforeach; ?>
        </div>
    </form>

    <!-- Aviso de conclusão: aparece no lugar do formulário depois do passo 3 -->
    <div class="sucesso" id="cadastro-sucesso" hidden>
        <div class="sucesso__meio">
            <svg class="sucesso__icone" viewBox="0 0 96 96" aria-hidden="true" focusable="false">
                <circle class="sucesso__circulo" cx="48" cy="48" r="46"/>
                <path class="sucesso__check" d="M28 49.5l13.5 13.5L69 35.5" pathLength="1"/>
            </svg>
            <h2 class="sucesso__titulo" id="titulo-sucesso" tabindex="-1">Cadastro concluído com sucesso</h2>
            <p class="sucesso__descricao">
                Sua conta foi criada! Agora faça login para acessar o OpenWay.
            </p>
        </div>

                <a class="botao sucesso__botao" id="cadastro-continuar" href="<?= e(url('inicio', ['acesso' => 'login'])) ?>">Fazer login</a>
    </div>
</section>
