<?php
declare(strict_types=1);

/**
 * Tela inicial: "Do que você precisa agora?"
 */
class InicioController
{
    public function index(): void
    {
        $categorias = require BASE_PATH . '/config/categorias.php';
        $mapa = require BASE_PATH . '/config/mapa.php'; // planta e pontos da prévia do mapa

        $hora = (int) date('G');
        $saudacao = $hora < 12 ? 'Bom dia!' : ($hora < 18 ? 'Boa tarde!' : 'Boa noite!');

        // Avisos: ['titulo' => '', 'texto' => '', 'nivel' => 'informativo|urgente']
        // Atividade: ['icone' => 'alerta', 'texto' => '', 'quando' => '']
        // Se o banco estiver fora do ar, a tela abre normalmente, só sem esses blocos.
        $avisos = [];
        $atividades = [];

        try {
            $pdo = conectar();

            // Prévia do mapa: pontos do banco (se não houver nenhum, fica o de config/mapa.php)
            $pontosBanco = Local::pontosDoMapa($pdo, $mapa['camadas']);
            if ($pontosBanco !== []) {
                // Preserva os pontos fixos da planta e acrescenta os pontos vinculados ao banco.
                $mapa['pontos'] = array_replace($mapa['pontos'], $pontosBanco);
            }

            $avisos = Aviso::vigentes($pdo);
            $atividades = $this->atividades($pdo);
        } catch (Throwable $erro) {
            registrarErro($erro);
        }

        $tituloPagina = 'Início';
        $layout = 'app';
        $paginaAtual = 'inicio';
        $css = ['inicio.css'];
        $js = ['busca_recentes.js'];

        require BASE_PATH . '/app/Views/layouts/header.php';
        require BASE_PATH . '/app/Views/inicio/inicio.php';
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }

    /**
     * Transforma os avisos de problema mais recentes em linhas de "Atividade recente".
     *
     * @return array<int,array{icone:string,texto:string,quando:string}>
     */
    private function atividades(PDO $pdo): array
    {
        $problemas = require BASE_PATH . '/config/problemas.php';
        $linhas = [];

        foreach (Ocorrencia::recentes($pdo) as $o) {
            $tipo = $problemas[$o['tipo_problema']]['rotulo'] ?? 'Problema avisado';
            $linhas[] = [
                'icone'  => 'alerta',
                'texto'  => sprintf('%s: %s (%s)', $tipo, $o['recurso_nome'], $o['local_nome']),
                'quando' => tempoRelativo($o['created_at']),
            ];
        }

        return $linhas;
    }
}