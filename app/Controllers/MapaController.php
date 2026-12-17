<?php
declare(strict_types=1);

/**
 * Tela "Mapa do campus": planta do IFPE Igarassu com pontos de acessibilidade
 * (banheiros, rampas, escadas, vagas PCD, pisos) e caminho passo a passo.
 *
 * Os dados ficam em config/mapa.php. Parâmetros opcionais na URL:
 *   ?categoria=rampa      mostra só essa camada (os atalhos da tela inicial já usam isso)
 *   ?de=portaria&para=bib abre já com o caminho traçado
 */
class MapaController
{
    public function index(): void
    {
        $mapa = require BASE_PATH . '/config/mapa.php';
        $categoriasApp = require BASE_PATH . '/config/categorias.php';

        $camadas  = $mapa['camadas'];
        // Os pontos vêm do banco (recursos + posição dos locais). Se o banco falhar ou não tiver
        // nenhum ponto com posição, usa os pontos de config/mapa.php para o mapa nunca ficar vazio.
        $pontos = $mapa['pontos'];

        try {
            $doBanco = Local::pontosDoMapa(conectar(), $camadas);
            if ($doBanco !== []) {
                // Os pontos relacionais complementam, não substituem, os pontos fixos da planta.
                $pontos = array_replace($pontos, $doBanco);
            }
        } catch (Throwable $erro) {
            registrarErro($erro);
        }

        $destinos = $mapa['destinos'];

        // Camada pedida pela URL (só vale se existir no mapa)
        $categoria = $this->texto('categoria');
        $filtro = isset($camadas[$categoria]) ? $categoria : '';
        $semPontos = ($filtro === '' && $categoria !== '' && isset($categoriasApp[$categoria]))
            ? (string) $categoriasApp[$categoria]['rotulo']
            : '';

        // Ponto a destacar ao abrir: ?ponto=<id do recurso> ou ?local=<id do local> (vem da busca e do aviso enviado)
        $selecionado = '';
        $pedidoPontoRaw = is_string($_GET['ponto'] ?? null) ? $_GET['ponto'] : '';
        $pedidoPonto = filter_var($pedidoPontoRaw, FILTER_VALIDATE_INT);
        $pedidoLocal = filter_var($_GET['local'] ?? null, FILTER_VALIDATE_INT);

        foreach ($pontos as $chavePonto => $ponto) {
            if (
                ($pedidoPontoRaw !== '' && (string) $chavePonto === $pedidoPontoRaw)
                || ($pedidoPonto !== false && $pedidoPonto !== null && ($ponto['recurso_id'] ?? 0) === $pedidoPonto)
                || ($pedidoLocal !== false && $pedidoLocal !== null && ($ponto['local_id'] ?? 0) === $pedidoLocal)
            ) {
                $selecionado = (string) $chavePonto;
                break;
            }
        }

        // Origem e destino do caminho (só valem se existirem)
        $de   = $this->texto('de');
        $para = $this->texto('para');
        $de   = isset($destinos[$de]) ? $de : 'portaria';
        $para = isset($destinos[$para]) && $para !== $de ? $para : ($de === 'salas' ? 'bib' : 'salas');

        // Dados que o JavaScript usa (o texto de cada ponto vai junto)
        $dadosJs = [
            'largura'  => $mapa['largura'],
            'altura'   => $mapa['altura'],
            'metros'   => $mapa['metros_por_unidade'],
            'nos'      => $mapa['nos'],
            'trechos'  => $mapa['trechos'],
            'destinos' => $destinos,
            'camadas'  => $camadas,
            'pontos'   => $pontos,
            'de'       => $de,
            'para'     => $para,
            'filtro'   => $filtro,
            'selecionado' => $selecionado,
            'status'   => array_map(static fn (array $s): string => $s[0], Local::STATUS_RECURSO),
            'urlAvisar' => url('reportar'),
        ];
        $dadosJson = json_encode(
            $dadosJs,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );
        if ($dadosJson === false) {
            $dadosJson = '{}';
        }

        // Miolo do ícone (sem o <svg> externo), para desenhar dentro do mapa
        $iconeInterno = static function (string $nome): string {
            $svg = icone($nome);
            return (string) preg_replace('~^<svg[^>]*>|</svg>$~', '', $svg);
        };

        $tituloPagina = 'Mapa do campus';
        $layout = 'app';
        $paginaAtual = 'mapa';
        $css = ['inicio.css', 'mapa.css'];
        $js = ['mapa.js'];

        require BASE_PATH . '/app/Views/layouts/header.php';
        require BASE_PATH . '/app/Views/mapa/mapa.php';
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }

    private function texto(string $chave): string
    {
        $valor = $_GET[$chave] ?? '';
        return is_string($valor) ? substr($valor, 0, 40) : '';
    }
}
