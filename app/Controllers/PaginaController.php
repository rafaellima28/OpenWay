<?php
declare(strict_types=1);

/**
 * Telas provisórias: existem só para nenhum botão levar a uma página quebrada.
 * Cada uma será trocada pelo seu controller definitivo (e removida daqui).
 */
class PaginaController
{
    public function mapa(): void
    {
        $this->emBreve('Mapa do campus', 'mapa', 'Aqui ficará o mapa do campus com os recursos de acessibilidade.');
    }

    public function buscar(): void
    {
        $this->emBreve('Buscar local', 'inicio', 'A busca por bloco ou sala ainda está em desenvolvimento.');
    }

    public function trajetos(): void
    {
        $this->emBreve('Trajetos', 'trajetos', 'Aqui ficarão os trajetos descritos passo a passo.');
    }

    public function ajuda(): void
    {
        $this->emBreve('Pedir ajuda', 'ajuda', 'Aqui ficarão os contatos do apoio do campus.');
    }

    public function reportar(): void
    {
        $this->emBreve('Avisar um problema', 'reportar', 'Aqui você poderá avisar sobre um recurso que não está funcionando.');
    }

    private function emBreve(string $titulo, string $atual, string $texto): void
    {
        $tituloPagina = $titulo;
        $layout = 'app';
        $paginaAtual = $atual;
        $css = ['inicio.css'];

        require BASE_PATH . '/app/Views/layouts/header.php';
        require BASE_PATH . '/app/Views/pagina/em_breve.php';
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }


        public function local(): void
    {
        $this->emBreve('Ficha do local', 'inicio', 'Aqui ficará a ficha completa do local, com os recursos de acessibilidade e as medidas.');
    }
}

