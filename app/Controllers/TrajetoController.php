<?php

/**
 * Telas públicas de trajetos: lista (tela 7), passo a passo (tela 8) e entrega das fotos.
 * As telas são montadas no servidor e não dependem de JavaScript.
 */
class TrajetoController
{
    /** ?pagina=trajetos */
    public function lista(): void
    {
        $trajetos = [];
        $erroBanco = false;

        try {
            $trajetos = Trajeto::listar(conectar());
        } catch (Throwable $erro) {
            registrarErro($erro); // o detalhe técnico vai para storage/logs/erro.log
            $erroBanco = true;
        }

        $this->desenhar('trajetos/lista', 'Trajetos', [
            'trajetos'  => $trajetos,
            'erroBanco' => $erroBanco,
        ], $erroBanco ? 500 : 200);
    }

    /** ?pagina=trajeto&id=N */
    public function ver(): void
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($id === false) {
            $this->telaVer('nao_encontrado', 404);
            return;
        }

        try {
            $pdo = conectar();
            $trajeto = Trajeto::buscar($pdo, $id);

            if ($trajeto === null) {
                $this->telaVer('nao_encontrado', 404);
                return;
            }

            $passos = Trajeto::passos($pdo, $id);
        } catch (Throwable $erro) {
            registrarErro($erro);
            $this->telaVer('erro', 500);
            return;
        }

        // Passos cujo recurso está com problema ou interditado: vão para o alerta do topo.
        $afetados = [];
        foreach ($passos as $indice => $passo) {
            if ($passo['recurso_status'] !== null && Trajeto::gravidade((string) $passo['recurso_status']) >= 2) {
                $passo['posicao'] = $indice + 1; // o link do alerta aponta para #passo-N
                $afetados[] = $passo;
            }
        }

        $this->telaVer('ok', 200, [
            'trajeto'  => $trajeto,
            'passos'   => $passos,
            'afetados' => $afetados,
            'estado'   => Trajeto::estadoDoTrajeto($trajeto, $passos),
        ]);
    }

    /** ?pagina=foto-trajeto&arquivo=NOME (só entrega fotos de trajetos publicados) */
    public function foto(): void
    {
        $arquivo = is_string($_GET['arquivo'] ?? null) ? $_GET['arquivo'] : '';

        if (!nomeFotoValido($arquivo)) {
            responderTexto(404, 'Foto não encontrada.');
        }

        try {
            $publicada = Trajeto::fotoPublicada(conectar(), $arquivo);
        } catch (Throwable $erro) {
            registrarErro($erro);
            responderTexto(500, 'Não foi possível carregar a foto agora.');
        }

        if (!$publicada) {
            responderTexto(404, 'Foto não encontrada.');
        }

        enviarFotoUpload('trajetos', $arquivo);
    }

    /**
     * @param array<string,mixed> $dados
     */
    private function telaVer(string $situacao, int $status, array $dados = []): void
    {
        $titulos = [
            'ok'             => $dados['trajeto']['titulo'] ?? 'Trajeto',
            'nao_encontrado' => 'Trajeto não encontrado',
            'erro'           => 'Trajeto',
        ];

        $this->desenhar('trajetos/ver', $titulos[$situacao], $dados + ['situacao' => $situacao], $status);
    }

    /**
     * Monta a tela no layout do app (menu lateral), como os outros controllers.
     *
     * @param array<string,mixed> $variaveis
     */
    private function desenhar(string $view, string $tituloPagina, array $variaveis, int $status): void
    {
        http_response_code($status);
        extract($variaveis, EXTR_SKIP);

        $layout = 'app';
        $paginaAtual = 'trajetos';
        $css = ['inicio.css', 'trajetos.css'];

        require BASE_PATH . '/app/Views/layouts/header.php';
        require BASE_PATH . "/app/Views/$view.php";
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }
}