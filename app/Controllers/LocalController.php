<?php


class LocalController
{
    /**
     * Tela de resultados da busca.
     */
    public function buscar(): void
    {
        $q = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
        $q = trim(preg_replace('/\s+/u', ' ', $q) ?? '');

        preg_match('/^.{0,60}/us', $q, $parte);
        $q = $parte[0] ?? '';

        $tipo = is_string($_GET['tipo'] ?? null)
            && isset(Local::TIPOS_FILTRO[$_GET['tipo']])
                ? $_GET['tipo']
                : '';

        $resultados = [];
        $recursos = [];
        $erro = false;
        $recursosOk = true;
        $pdo = null;

        if ($q !== '') {
            try {
                $pdo = conectar();
                $resultados = Local::buscar($pdo, $q, $tipo);
            }  catch (Throwable $e) {
                registrarErro($e);

                error_log(
                    '[OpenWay - Ficha] '
                    . $e->getMessage()
                    . ' em '
                    . $e->getFile()
                    . ':'
                    . $e->getLine()
                );

                  $erro = true;
                }

            if (!$erro && $resultados !== []) {
                try {
                    $recursos = Local::recursosDosLocais(
                        $pdo,
                        array_column($resultados, 'id')
                    );
                } catch (Throwable $e) {
                    registrarErro($e);
                    $recursosOk = false;
                }
            }
        }

        $categorias = require BASE_PATH . '/config/categorias.php';
        $tiposFiltro = Local::TIPOS_FILTRO;
        $statusRecurso = Local::STATUS_RECURSO;

        $tituloPagina = 'Resultados da busca';
        $layout = 'app';
        $paginaAtual = 'inicio';
        $css = ['inicio.css', 'busca.css'];
        $js = ['busca_recentes.js'];

        require BASE_PATH . '/app/Views/layouts/header.php';
        require BASE_PATH . '/app/Views/busca/resultado.php';
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }

    /**
     * Ficha detalhada de um local.
     */
    public function ficha(): void
    {
        $id = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $local = null;
        $recursos = [];
        $erro = false;

        try {
            if ($id !== false && $id !== null && $id > 0) {
                $pdo = conectar();

                $local = Local::buscarPorId($pdo, $id);

                if ($local !== null) {
                    $recursos = Local::recursosDoLocal(
                        $pdo,
                        (int) $local['id']
                    );
                }
            }
        } catch (Throwable $e) {
            registrarErro($e);
            $erro = true;
        }

        $categorias = require BASE_PATH . '/config/categorias.php';
        $statusRecurso = Local::STATUS_RECURSO;

        if (!$erro && $local === null) {
            http_response_code(404);
        }

        $tituloPagina = $local
            ? $local['nome']
            : 'Ficha do local';

        $layout = 'app';
        $paginaAtual = 'inicio';
        $css = ['inicio.css', 'busca.css', 'fichas.css'];

        require BASE_PATH . '/app/Views/layouts/header.php';
        require BASE_PATH . '/app/Views/local/ficha.php';
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }

    /**
     * Ficha detalhada de um recurso.
     */
    public function fichaRecurso(): void
    {
        $id = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $recurso = null;
        $erro = false;

        try {
            if ($id !== false && $id !== null && $id > 0) {
                $recurso = Local::recursoPorId(conectar(), $id);
            }
        } catch (Throwable $e) {
            registrarErro($e);
            $erro = true;
        }

        $categorias = require BASE_PATH . '/config/categorias.php';
        $statusRecurso = Local::STATUS_RECURSO;

        if (!$erro && $recurso === null) {
            http_response_code(404);
        }

        $tituloPagina = $recurso
            ? $recurso['nome']
            : 'Ficha do recurso';

        $layout = 'app';
        $paginaAtual = 'inicio';
        $css = ['inicio.css', 'busca.css', 'fichas.css'];

        require BASE_PATH . '/app/Views/layouts/header.php';
        require BASE_PATH . '/app/Views/local/recurso.php';
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }
}