<?php
declare(strict_types=1);

/**
 * Lista de recursos por categoria.
 *
 * TELA PROVISÓRIA: ocupa o lugar do mapa enquanto a planta do campus não existe.
 * Quando o mapa estiver pronto, ele entra por cima: os atalhos da tela inicial
 * voltam a apontar para 'mapa' (ver o TODO em app/Views/inicio/inicio.php).
 * Esta lista continua útil como alternativa em texto ao mapa (leitor de tela,
 * quem prefere lista), então não precisa ser apagada.
 *
 *   index.php?pagina=recursos                       -> todas as categorias, com contagem
 *   index.php?pagina=recursos&categoria=rampa       -> recursos da categoria
 *
 * Filtros opcionais (todos validados no servidor; valor inválido é ignorado):
 *   status = funcionando | com_problema | interditado | nao_verificado
 *   bloco  = um dos blocos que têm recursos da categoria
 *   ordem  = status | nome | local | recente
 *   p      = número da página
 */
class CategoriaController
{
    private const POR_PAGINA = 12;

    public function index(): void
    {
        $categorias = require BASE_PATH . '/config/categorias.php';
        $statusRecurso = Local::STATUS_RECURSO;
        $ordens = Local::ORDENS_RECURSO;

        $categoriaChave = $this->texto('categoria', 50);

        // Estado da tela: 'indice' (todas as categorias), 'lista' ou 'invalida'
        $modo = $categoriaChave === '' ? 'indice' : (isset($categorias[$categoriaChave]) ? 'lista' : 'invalida');

        $categoria = $categorias[$categoriaChave] ?? null;
        $erro = false;

        $resumo = [];
        $recursos = [];
        $blocos = [];
        $contagem = [];
        $total = 0;
        $paginaNum = 1;
        $paginas = 1;

        $status = '';
        $bloco = '';
        $ordem = 'status';

        try {
            if ($modo === 'indice') {
                $resumo = Local::resumoPorCategoria(conectar());
            }

            if ($modo === 'lista') {
                $pdo = conectar();

                $blocos = Local::blocosDaCategoria($pdo, $categoriaChave);

                $status = $this->texto('status', 20);
                $status = isset($statusRecurso[$status]) ? $status : '';

                $bloco = $this->texto('bloco', 40);
                $bloco = in_array($bloco, $blocos, true) ? $bloco : '';

                $ordem = $this->texto('ordem', 20);
                $ordem = isset($ordens[$ordem]) ? $ordem : 'status';

                $contagem = Local::contagemPorStatus($pdo, $categoriaChave, $bloco);
                $total = $status === ''
                    ? array_sum($contagem)
                    : $contagem[$status];

                $paginas = max(1, (int) ceil($total / self::POR_PAGINA));
                $pedida = filter_var($_GET['p'] ?? 1, FILTER_VALIDATE_INT);
                $paginaNum = min($paginas, max(1, $pedida === false ? 1 : $pedida));

                $recursos = Local::recursosDaCategoria(
                    $pdo,
                    $categoriaChave,
                    $status,
                    $bloco,
                    $ordem,
                    self::POR_PAGINA,
                    ($paginaNum - 1) * self::POR_PAGINA
                );
            }
        } catch (Throwable $e) {
            registrarErro($e);
            $erro = true;
        }

        if ($modo === 'invalida') {
            http_response_code(404);
        } elseif ($erro) {
            http_response_code(500);
        }

        $tituloPagina = $modo === 'lista'
            ? $categoria['rotulo']
            : 'Recursos do campus';

        $layout = 'app';
        $paginaAtual = 'inicio';
        $css = ['inicio.css', 'busca.css', 'recursos.css'];

        require BASE_PATH . '/app/Views/layouts/header.php';
        require BASE_PATH . '/app/Views/recursos/categoria.php';
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }

    /**
     * Lê um parâmetro de texto da URL: sem espaços nas pontas e com tamanho máximo.
     */
    private function texto(string $nome, int $max): string
    {
        $valor = $_GET[$nome] ?? '';

        if (!is_string($valor)) {
            return '';
        }

        // preg_match com /u corta em caracteres (UTF-8) sem depender da extensão mbstring
        preg_match('/^.{0,' . $max . '}/us', trim($valor), $parte);

        return $parte[0] ?? '';
    }
}