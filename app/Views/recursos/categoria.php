<?php
/**
 * Variáveis vindas do CategoriaController:
 * $modo ('indice'|'lista'|'invalida'), $erro, $categorias, $categoriaChave, $categoria,
 * $resumo, $recursos, $blocos, $contagem, $total, $paginaNum, $paginas,
 * $status, $bloco, $ordem, $ordens, $statusRecurso
 */

$plural = static fn (int $n, string $um, string $varios): string => $n === 1 ? $um : $varios;

// Como cada status aparece no texto corrido ("2 funcionando · 1 com problema")
$statusTexto = [
    'funcionando'    => ['funcionando', 'funcionando'],
    'com_problema'   => ['com problema', 'com problema'],
    'interditado'    => ['interditado', 'interditados'],
    'nao_verificado' => ['não verificado', 'não verificados'],
];

$iconeLocal = [
    'bloco'        => 'predio',
    'sala'         => 'entrada',
    'area_externa' => 'mapa',
    'portaria'     => 'pin',
];

// Monta o endereço desta tela trocando só o que mudou (e omitindo o que é padrão)
$montar = static function (array $troca = []) use ($categoriaChave, $status, $bloco, $ordem): string {
    $parametros = array_merge(
        [
            'categoria' => $categoriaChave,
            'status'    => $status,
            'bloco'     => $bloco,
            'ordem'     => $ordem === 'status' ? '' : $ordem,
            'p'         => '',
        ],
        $troca
    );

    return url('recursos', array_filter(
        $parametros,
        static fn ($valor) => $valor !== '' && $valor !== null && $valor !== 1
    ));
};

$filtrando = $status !== '' || $bloco !== '';
?>
<div class="ini rec">

<?php if ($modo === 'indice'): ?>

    <header class="rec-topo">
        <h1 id="titulo" tabindex="-1">Recursos do campus</h1>
        <p>Escolha o tipo de recurso de acessibilidade que você procura.</p>
    </header>

<?php if ($erro): ?>
    <p class="ini-aviso ini-aviso--urgente" role="alert">
        <?= icone('alerta') ?>
        <span><strong>Não foi possível carregar os recursos agora.</strong> Tente novamente em instantes.</span>
    </p>
<?php else: ?>
    <ul class="rec-categorias">
<?php foreach ($categorias as $chaveCat => $cat): ?>
<?php
        $dados = $resumo[$chaveCat] ?? ['total' => 0];
        $qtd = (int) $dados['total'];
        $partes = [];
        foreach ($statusTexto as $chaveStatus => $textos) {
            $n = (int) ($dados[$chaveStatus] ?? 0);
            if ($n > 0) {
                $partes[] = $n . ' ' . $plural($n, $textos[0], $textos[1]);
            }
        }
?>
        <li>
            <a class="rec-categoria" href="<?= e(url('recursos', ['categoria' => $chaveCat])) ?>">
                <span class="rec-categoria-icone"><?= icone($cat['icone']) ?></span>
                <span class="rec-categoria-texto">
                    <strong><?= e($cat['rotulo']) ?></strong>
                    <span><?= $qtd === 0 ? 'Nenhum recurso cadastrado' : $qtd . ' ' . $plural($qtd, 'recurso', 'recursos') ?></span>
<?php if ($partes): ?>
                    <small><?= e(implode(' · ', $partes)) ?></small>
<?php endif; ?>
                </span>
                <?= icone('chevron', 'rec-categoria-seta') ?>
            </a>
        </li>
<?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php elseif ($modo === 'invalida'): ?>

    <section class="ini-cartao rec-estado">
        <?= icone('busca') ?>
        <h1 id="titulo" tabindex="-1">Categoria não encontrada</h1>
        <p>Essa categoria de recurso não existe. Escolha uma das categorias do campus.</p>
        <a class="ini-btn ini-btn--primario" href="<?= e(url('recursos')) ?>">Ver todas as categorias</a>
    </section>

<?php else: ?>

    <a class="rec-voltar" href="<?= e(url('recursos')) ?>">
        <?= icone('chevron') ?>
        Todas as categorias
    </a>

    <header class="rec-cabecalho">
        <span class="rec-cabecalho-icone"><?= icone($categoria['icone']) ?></span>
        <div>
            <h1 id="titulo" tabindex="-1"><?= e($categoria['rotulo']) ?></h1>
            <p>Recursos cadastrados no campus, com a situação informada pela equipe.</p>
        </div>
    </header>

<?php if ($erro): ?>
    <p class="ini-aviso ini-aviso--urgente" role="alert">
        <?= icone('alerta') ?>
        <span><strong>Não foi possível carregar a lista agora.</strong> Tente novamente em instantes.</span>
    </p>
<?php else: ?>

    <nav class="busca-filtros" aria-label="Filtrar por situação">
<?php
    $todos = array_sum($contagem);
    $opcoes = ['' => ['Todos', $todos]];
    foreach ($statusRecurso as $chaveStatus => $dadosStatus) {
        $opcoes[$chaveStatus] = [$dadosStatus[0], $contagem[$chaveStatus] ?? 0];
    }
?>
<?php foreach ($opcoes as $valor => [$rotulo, $qtd]): ?>
<?php $ativo = $status === (string) $valor; ?>
        <a class="busca-chip<?= $ativo ? ' busca-chip--ativo' : '' ?>"
           href="<?= e($montar(['status' => (string) $valor])) ?>"<?= $ativo ? ' aria-current="true"' : '' ?>>
<?php if ($ativo): ?>
            <?= icone('check') ?>
<?php endif; ?>
            <span><?= e($rotulo) ?></span>
            <span class="rec-chip-n"><?= (int) $qtd ?><span class="sr-only"> <?= $plural((int) $qtd, 'recurso', 'recursos') ?></span></span>
        </a>
<?php endforeach; ?>
    </nav>

    <form class="rec-opcoes" method="get" action="<?= BASE_URL ?>/index.php">
        <input type="hidden" name="pagina" value="recursos">
        <input type="hidden" name="categoria" value="<?= e($categoriaChave) ?>">
<?php if ($status !== ''): ?>
        <input type="hidden" name="status" value="<?= e($status) ?>">
<?php endif; ?>

<?php if ($blocos): ?>
        <div class="rec-campo">
            <label for="rec-bloco">Bloco</label>
            <select id="rec-bloco" name="bloco">
                <option value="">Todos os blocos</option>
<?php foreach ($blocos as $b): ?>
                <option value="<?= e($b) ?>"<?= $b === $bloco ? ' selected' : '' ?>>Bloco <?= e($b) ?></option>
<?php endforeach; ?>
            </select>
        </div>
<?php endif; ?>

        <div class="rec-campo">
            <label for="rec-ordem">Ordenar por</label>
            <select id="rec-ordem" name="ordem">
<?php foreach ($ordens as $valor => $rotulo): ?>
                <option value="<?= e($valor) ?>"<?= $valor === $ordem ? ' selected' : '' ?>><?= e($rotulo) ?></option>
<?php endforeach; ?>
            </select>
        </div>

        <button class="ini-btn ini-btn--contorno" type="submit">Aplicar</button>
<?php if ($filtrando): ?>
        <a class="rec-limpar" href="<?= e(url('recursos', array_filter(['categoria' => $categoriaChave, 'ordem' => $ordem === 'status' ? '' : $ordem]))) ?>">Limpar filtros</a>
<?php endif; ?>
    </form>

    <p class="busca-resumo" role="status">
        <?= $total ?> <?= $plural($total, 'recurso encontrado', 'recursos encontrados') ?>
<?php if ($status !== ''): ?>
        · <?= e($statusRecurso[$status][0]) ?>
<?php endif; ?>
<?php if ($bloco !== ''): ?>
        · Bloco <?= e($bloco) ?>
<?php endif; ?>
<?php if ($paginas > 1): ?>
        · Página <?= $paginaNum ?> de <?= $paginas ?>
<?php endif; ?>
    </p>

<?php if ($total === 0): ?>

    <section class="ini-cartao rec-estado">
        <?= icone($filtrando ? 'busca' : 'ajuda') ?>
<?php if ($filtrando): ?>
        <h2>Nenhum recurso com esses filtros</h2>
        <p>Tente outra situação ou outro bloco.</p>
        <a class="ini-btn ini-btn--primario" href="<?= e(url('recursos', ['categoria' => $categoriaChave])) ?>">Limpar filtros</a>
<?php else: ?>
        <h2>Nenhum recurso cadastrado nesta categoria</h2>
        <p>Quando a equipe do campus cadastrar, eles aparecem aqui.</p>
        <a class="ini-btn ini-btn--primario" href="<?= e(url('recursos')) ?>">Ver outras categorias</a>
<?php endif; ?>
    </section>

<?php else: ?>

    <ul class="rec-lista">
<?php foreach ($recursos as $recurso): ?>
<?php
        $st = $statusRecurso[$recurso['status_oficial']] ?? $statusRecurso['nao_verificado'];
        $data = dataBancoParaTela($recurso['verificado_em'] ?? null);
        $meta = array_filter([
            !empty($recurso['bloco']) ? 'Bloco ' . $recurso['bloco'] : '',
            !empty($recurso['andar']) ? 'Andar ' . $recurso['andar'] : '',
        ]);
?>
        <li class="rec-item">
            <span class="rec-item-icone"><?= icone($categoria['icone']) ?></span>

            <div class="rec-item-texto">
                <h2 class="rec-item-nome"><?= e($recurso['nome']) ?></h2>
                <p class="rec-item-local">
                    <?= icone($iconeLocal[$recurso['local_tipo']] ?? 'pin') ?>
                    <span>
                        <?= e($recurso['local_nome']) ?>
<?php if ($meta): ?>
                        <small><?= e(implode(' · ', $meta)) ?></small>
<?php endif; ?>
                    </span>
                </p>
                <p class="rec-item-estado">
                    <span class="selo selo--<?= e($st[2]) ?>">
                        <?= icone($st[1]) ?>
                        <?= e($st[0]) ?>
                    </span>
<?php $verificadoEm = $recurso['verificado_em'] ?? null; require BASE_PATH . '/app/Views/local/_selo_verificacao.php'; ?>
                    <span class="rec-item-data">
                        <?= $data !== '' ? 'verificado em ' . e($data) : 'ainda sem verificação' ?>
                    </span>
                </p>
            </div>

            <div class="rec-item-botoes">
                <a class="ini-btn ini-btn--primario" href="<?= e(url('recurso', ['id' => $recurso['id']])) ?>">
                    Ver detalhes<span class="sr-only"> de <?= e($recurso['nome']) ?></span>
                </a>
                <a class="ini-btn ini-btn--contorno" href="<?= e(url('local', ['id' => $recurso['local_id']])) ?>">
                    Ver local<span class="sr-only"> de <?= e($recurso['nome']) ?></span>
                </a>
            </div>
        </li>
<?php endforeach; ?>
    </ul>

<?php if ($paginas > 1): ?>
    <nav class="rec-paginas" aria-label="Páginas da lista">
<?php if ($paginaNum > 1): ?>
        <a class="ini-btn ini-btn--contorno" href="<?= e($montar(['p' => $paginaNum - 1])) ?>" rel="prev">Anterior</a>
<?php else: ?>
        <span></span>
<?php endif; ?>
        <span class="rec-paginas-atual">Página <?= $paginaNum ?> de <?= $paginas ?></span>
<?php if ($paginaNum < $paginas): ?>
        <a class="ini-btn ini-btn--contorno" href="<?= e($montar(['p' => $paginaNum + 1])) ?>" rel="next">Próxima</a>
<?php else: ?>
        <span></span>
<?php endif; ?>
    </nav>
<?php endif; ?>

<?php endif; ?>

    <section class="ini-cartao ini-contribua" aria-labelledby="h-contribua">
        <h2 id="h-contribua">Ajude a manter o guia atualizado</h2>
        <p>Encontrou um recurso com problema ou uma informação desatualizada? Avise para a equipe do campus.</p>
        <a class="ini-btn ini-btn--claro" href="<?= e(url('reportar')) ?>">Avisar um problema</a>
    </section>

<?php endif; ?>
<?php endif; ?>

</div>