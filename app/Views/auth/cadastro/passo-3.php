<?php
/**
 * Cadastro - passo 3 de 3: Tipo de deficiência.
 * Incluído dentro de um <section class="painel"> de partials/cartao-cadastro.php.
 */
$tiposDeDeficiencia = [
    'visual'        => 'Visual',
    'auditiva'      => 'Auditiva',
    'fisica_motora' => 'Física ou motora',
    'intelectual'   => 'Intelectual',
    'outra'         => 'Outra',
    'nao_informar'  => 'Prefiro não informar',
];
?>
<div class="painel__corpo painel__corpo--deficiencia">
    <h3 class="painel__titulo" id="titulo-deficiencia" tabindex="-1">Qual é o seu tipo de deficiência?</h3>
    <p class="painel__dica">Você pode selecionar mais de uma opção.</p>

    <div class="opcoes opcoes--grade" role="group" aria-labelledby="titulo-deficiencia">
        <?php foreach ($tiposDeDeficiencia as $valor => $rotulo): ?>
            <label class="opcao">
                <input class="sr-only" type="checkbox" name="deficiencia[]" value="<?= e($valor) ?>"<?= in_array($valor, (array) ($antigo['deficiencia'] ?? []), true) ? ' checked' : '' ?>>
                <span class="opcao__marca opcao__marca--quadrada" aria-hidden="true"></span>
                <span class="opcao__texto"><?= e($rotulo) ?></span>
            </label>
        <?php endforeach; ?>
    </div>
</div>

<button class="botao botao--final" type="submit">
    <span>Finalizar cadastro</span>
</button>

<p class="cartao__troca">
    <button class="link link--sublinhado link--botao" type="button" data-acao="voltar">Voltar para vínculo com o IFPE</button>
</p>
