<?php
declare(strict_types=1);

/**
 * Locais do campus: por enquanto, só a busca (tela 3).
 * A ficha do local (tela 4) entra aqui depois.
 */
class LocalController
{
    public function buscar(): void
    {
        $q = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
        $q = trim(preg_replace('/\s+/u', ' ', $q) ?? '');
        preg_match('/^.{0,60}/us', $q, $parte);
        $q = $parte[0] ?? '';

        // Só aceita os filtros que existem; qualquer outro valor vira "Todos"
        $tipo = is_string($_GET['tipo'] ?? null) && isset(Local::TIPOS_FILTRO[$_GET['tipo']])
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
            } catch (Throwable $e) {
                registrarErro($e);
                $erro = true;
            }

            // Os recursos são buscados à parte: se falharem, os locais continuam aparecendo
            if (!$erro && $resultados !== []) {
                try {
                    $recursos = Local::recursosDosLocais($pdo, array_column($resultados, 'id'));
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
        $js = ['busca-recentes.js'];

        require BASE_PATH . '/app/Views/layouts/header.php';
        require BASE_PATH . '/app/Views/busca/resultado.php';
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }
}