<?php

class ReportarController
{
    public function index(): void
    {
        if (usuarioLogado()) {
            header('Location: ' . url('reportar/novo'));
            exit;
        }

        $csrf = gerarCsrf();
        $urlEntrar = url('login', ['voltar' => 'reportar/novo']);
        $urlCadastro = url('cadastro', ['voltar' => 'reportar/novo']);

        $this->desenhar(
            'Avisar um problema',
            'reportar/acesso.php',
            compact('csrf', 'urlEntrar', 'urlCadastro'),
            ['inicio.css', 'reportar.css']
        );
    }

    public function visitante(): void
    {
        if (!metodoPost()) {
            header('Location: ' . url('reportar'));
            exit;
        }

        if (!validarCsrf((string) ($_POST['csrf'] ?? ''))) {
            http_response_code(400);
            exit('Sessão expirada. Volte e tente novamente.');
        }

        $_SESSION['modo_visitante'] = true;

        header('Location: ' . url('reportar/novo'));
        exit;
    }

    public function novo(): void
    {
        if (!podeAvisar()) {
            header('Location: ' . url('inicio', ['avisar' => 1]));
            exit;
        }

        $comConta = usuarioLogado();
        $categorias = require BASE_PATH . '/config/categorias.php';
        $problemas = require BASE_PATH . '/config/problemas.php';

        $erroCarregamento = null;
        $recursos = [];

        try {
            $recursos = Ocorrencia::recursosDisponiveis(conectar());
        } catch (Throwable $erro) {
            registrarErro($erro);
            $erroCarregamento =
                'Não foi possível carregar os recursos. Tente novamente.';
        }

        $categoriasDisponiveis = [];

        foreach ($recursos as $recurso) {
            $chave = (string) $recurso['categoria'];

            if (isset($categorias[$chave])) {
                $categoriasDisponiveis[$chave] = $categorias[$chave];
            }
        }

        $csrf = gerarCsrf();

        $this->desenhar(
            'Avisar um problema',
            'reportar/novo.php',
            compact(
                'comConta',
                'categoriasDisponiveis',
                'recursos',
                'problemas',
                'erroCarregamento',
                'csrf'
            ),
            ['reportar.css'],
            ['reportar.js']
        );
    }

    /**
     * Recebe e registra o aviso no MySQL.
     */
    public function salvar(): void
    {
        if (!metodoPost()) {
            header('Location: ' . url('reportar'));
            exit;
        }

        if (!podeAvisar()) {
            header('Location: ' . url('reportar'));
            exit;
        }

        if (!validarCsrf((string) ($_POST['csrf'] ?? ''))) {
            http_response_code(400);
            exit('Sessão expirada. Atualize a página e tente novamente.');
        }

        $usuarioId = usuarioLogado()
            ? (int) $_SESSION['usuario_id']
            : null;

        $problemas = require BASE_PATH . '/config/problemas.php';

        [$dados, $erros] = validarOcorrencia(
            $_POST,
            $_FILES['foto'] ?? null,
            $problemas,
            $usuarioId
        );

        if ($erros !== []) {
            http_response_code(422);
            header('Content-Type: text/plain; charset=utf-8');
            echo implode("\n", array_values($erros));
            exit;
        }

        $pdo = conectar();

        if (!Ocorrencia::recursoExiste(
            $pdo,
            (int) $dados['recurso_id']
        )) {
            http_response_code(422);
            exit('O recurso selecionado não está mais disponível.');
        }

        $fotoSalva = null;

        try {
            if ($usuarioId !== null) {
                $fotoSalva = $this->guardarFoto(
                    $_FILES['foto'] ?? null
                );
            }

            $dados['foto'] = $fotoSalva;

            $ocorrenciaId = Ocorrencia::criar($pdo, $dados);

            if ($ocorrenciaId < 1) {
                throw new RuntimeException(
                    'Não foi possível obter o ID da ocorrência.'
                );
            }

            $_SESSION['ocorrencia_confirmada'] = $ocorrenciaId;
            $_SESSION['ocorrencia_recurso']    = (int) $dados['recurso_id'];

            unset($_SESSION['modo_visitante']);

            header('Location: ' . url('reportar/confirmacao'));
            exit;

        } catch (Throwable $erro) {
            if ($fotoSalva !== null) {
                $caminho = BASE_PATH
                    . '/storage/uploads/ocorrencias/'
                    . $fotoSalva;

                if (is_file($caminho)) {
                    unlink($caminho);
                }
            }

            registrarErro($erro);

            http_response_code(500);
            exit(
                'Não foi possível enviar seu aviso. '
                . 'Verifique sua conexão e tente novamente.'
            );
        }
    }

    /**
     * Salva a imagem enviada por usuário autenticado.
     */
    private function guardarFoto(?array $arquivo): ?string
    {
        if (
            $arquivo === null
            || ($arquivo['error'] ?? UPLOAD_ERR_NO_FILE)
                === UPLOAD_ERR_NO_FILE
        ) {
            return null;
        }

        $erroFoto = validarFoto($arquivo);

        if ($erroFoto !== null) {
            throw new RuntimeException($erroFoto);
        }

        $info = getimagesize($arquivo['tmp_name']);

        if ($info === false || !isset(TIPOS_FOTO[$info['mime']])) {
            throw new RuntimeException('Formato de imagem inválido.');
        }

        $extensao = TIPOS_FOTO[$info['mime']];
        $pasta = BASE_PATH . '/storage/uploads/ocorrencias';

        if (
            !is_dir($pasta)
            && !mkdir($pasta, 0775, true)
            && !is_dir($pasta)
        ) {
            throw new RuntimeException(
                'Não foi possível criar a pasta de imagens.'
            );
        }

        $nome = bin2hex(random_bytes(16)) . '.' . $extensao;

        // Grava a foto de novo, só com os pixels: some o EXIF (GPS, modelo do celular, data).
        if (!salvarFotoSemExif(
            $arquivo['tmp_name'],
            $pasta . '/' . $nome,
            $info['mime']
        )) {
            throw new RuntimeException(
                'Não foi possível salvar a imagem.'
            );
        }

        return $nome;
    }

    /**
     * Exibe a confirmação apenas para um envio recém-registrado.
     */
    public function confirmacao(): void
    {
        $ocorrenciaId = $_SESSION['ocorrencia_confirmada'] ?? null;

        if (!is_int($ocorrenciaId) || $ocorrenciaId < 1) {
            header('Location: ' . url('inicio'));
            exit;
        }

        $recursoId = is_int($_SESSION['ocorrencia_recurso'] ?? null) ? $_SESSION['ocorrencia_recurso'] : 0;

        unset($_SESSION['ocorrencia_confirmada'], $_SESSION['ocorrencia_recurso']);

        $this->desenhar(
            'Aviso enviado',
            'reportar/confirmacao.php',
            compact('ocorrenciaId', 'recursoId'),
            ['reportar.css']
        );
    }

    private function desenhar(
        string $titulo,
        string $view,
        array $dados,
        array $css,
        array $js = []
    ): void {
        $tituloPagina = $titulo;
        $layout = 'app';
        $paginaAtual = 'reportar';

        extract($dados, EXTR_SKIP);

        require BASE_PATH . '/app/Views/layouts/header.php';
        require BASE_PATH . '/app/Views/' . $view;
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }
}