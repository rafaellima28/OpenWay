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
        $categorias = require BASE_PATH . '/config/categorias.php';

        if ($q !== '') {
            // A planta é uma fonte de dados independente: seus pontos continuam
            // pesquisáveis mesmo quando não há conexão com o banco relacional.
            $mapa = require BASE_PATH . '/config/mapa.php';
            $fixos = $tipo === '' ? Local::buscarPontosFixos($q, $mapa) : [];
            $locais = [];

            try {
                $pdo = conectar();
                $locais = Local::buscar(
                    $pdo,
                    $q,
                    $tipo,
                    30,
                    Local::categoriasDoTermo($q, $categorias)
                );
            } catch (Throwable $e) {
                registrarErro($e);
                error_log(
                    '[OpenWay - Busca] '
                    . $e->getMessage()
                    . ' em '
                    . $e->getFile()
                    . ':'
                    . $e->getLine()
                );
                $erro = $fixos === [];
            }

            $resultados = array_slice(array_merge($fixos, $locais), 0, 30);

            if ($pdo instanceof PDO && $locais !== []) {
                try {
                    $idsLocais = array_values(array_filter(array_column($locais, 'id'), static fn ($id): bool => $id !== null));
                    $recursos = $idsLocais !== []
                        ? Local::recursosDosLocais($pdo, $idsLocais)
                        : [];
                } catch (Throwable $e) {
                    registrarErro($e);
                    $recursosOk = false;
                }
            }
        }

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
        $pontoChave = is_string($_GET['ponto'] ?? null) ? $_GET['ponto'] : '';

        if ($pontoChave !== '') {
            $mapa = require BASE_PATH . '/config/mapa.php';
            if (isset($mapa['pontos'][$pontoChave])) {
                $ponto = $mapa['pontos'][$pontoChave];
                $camada = (string) ($ponto['camada'] ?? '');
                $local = [
                    'id' => null,
                    'nome' => (string) ($ponto['nome'] ?? $pontoChave),
                    'tipo' => $camada,
                    'bloco' => (string) ($ponto['local'] ?? ''),
                    'andar' => (string) ($ponto['piso'] ?? ''),
                    'descricao' => (string) ($ponto['texto'] ?? ''),
                    'ponto_chave' => $pontoChave,
                    'categoria_mapa' => $camada,
                    'origem_mapa' => true,
                ];
            }
        }

        try {
            if ($local === null && $id !== false && $id !== null && $id > 0) {
                $pdo = conectar();
                $local = Local::buscarPorId($pdo, $id);

                if ($local !== null) {
                    $recursos = Local::recursosDoLocal($pdo, (int) $local['id']);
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