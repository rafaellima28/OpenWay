
<?php


class PerfilController
{
    private const TIPOS = [
        'visual' => 'Visual',
        'auditiva' => 'Auditiva',
        'fisica_motora' => 'Física ou motora',
        'intelectual' => 'Intelectual',
        'outra' => 'Outra',
        'nao_informar' => 'Prefiro não informar',
    ];

private const PREFERENCIAS = [
        'evitar_escadas' => 'Evitar escadas',
        'priorizar_rampas' => 'Priorizar rampas',
        'priorizar_elevadores' => 'Priorizar elevadores',
        'evitar_piso_irregular' => 'Evitar pisos irregulares',
        'evitar_caminhos_longos' => 'Preferir caminhos mais curtos',
        'priorizar_piso_tatil' => 'Priorizar piso tátil',
    ];

    public function index(): void
    {
        $this->exigirLogin();

        try {
            $usuario = Usuario::buscarPerfil(
                conectar(),
                (int) $_SESSION['usuario_id']
            );
        } catch (Throwable $erro) {
            registrarErro($erro);
            http_response_code(500);
            echo 'Não foi possível carregar seu perfil.';
            return;
        }

        if (!$usuario) {
            http_response_code(404);
            echo 'Perfil não encontrado.';
            return;
        }

        $usuario['deficiencia'] = json_decode(
            (string) ($usuario['deficiencia'] ?? '[]'),
            true
        ) ?: [];

        $usuario['preferencias_rota'] = json_decode(
            (string) ($usuario['preferencias_rota'] ?? '[]'),
            true
        ) ?: [];

        $tipos = self::TIPOS;
        $preferencias = self::PREFERENCIAS;

        if (($_GET['parcial'] ?? '') === '1') {
            require BASE_PATH . '/app/Views/perfil/perfil.php';
            return;
        }

        $tituloPagina = 'Meu perfil';
        $layout = 'app';
        $paginaAtual = 'perfil';
        $css = ['perfil.css'];
        $js = [];

        require BASE_PATH . '/app/Views/layouts/header.php';
        require BASE_PATH . '/app/Views/perfil/perfil.php';
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }

    public function salvar(): void
    {
        $this->exigirLogin();

        if (!validarCsrf((string) ($_POST['csrf'] ?? ''))) {
            $this->responderSalvar(400, [
                'ok' => false,
                'mensagem' => 'Sua sessão expirou. Atualize a página.'
            ]);
        }

        $id = (int) $_SESSION['usuario_id'];

        $nomeCompleto = trim((string) ($_POST['nome'] ?? ''));
        if (array_key_exists('sobrenome', $_POST)) {
            $nome = $nomeCompleto;
            $sobrenome = trim((string) $_POST['sobrenome']);
        } else {
            $partesNome = preg_split('/\s+/', $nomeCompleto, 2) ?: [];
            $nome = trim((string) ($partesNome[0] ?? ''));
            $sobrenome = trim((string) ($partesNome[1] ?? ''));
        }
        $deficienciaOutra = trim((string) ($_POST['deficiencia_outra'] ?? ''));

        $deficiencia = array_values(array_intersect(
            (array) ($_POST['deficiencia'] ?? []),
            array_keys(self::TIPOS)
        ));

        $preferencias = array_values(array_intersect(
            (array) ($_POST['preferencias_rota'] ?? []),
            array_keys(self::PREFERENCIAS)
        ));

        $contatoNome = trim(
            (string) ($_POST['contato_emergencia_nome'] ?? '')
        );

        $contatoTelefone = preg_replace(
            '/[^0-9+()\- ]/',
            '',
            (string) ($_POST['contato_emergencia_telefone'] ?? '')
        );

        $vinculo = ($_POST['vinculo_ifpe'] ?? '0') === '1' ? 1 : 0;

        if (
            $nome === '' ||
            mb_strlen($nome) > 120 ||
            mb_strlen($sobrenome) > 120 ||
            mb_strlen($deficienciaOutra) > 160 ||
            (in_array('outra', $deficiencia, true) && $deficienciaOutra === '') ||
            mb_strlen($contatoNome) > 120 ||
            mb_strlen($contatoTelefone) > 30
        ) {
            $this->responderSalvar(422, [
                'ok' => false,
                'mensagem' => 'Confira os campos. Nome é obrigatório e os demais devem respeitar os limites indicados.'
            ]);
        }

        try {
            $pdo = conectar();
            $foto = null;

            if (
                isset($_FILES['foto']) &&
                $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE
            ) {
                $foto = $this->salvarFoto($_FILES['foto']);
            }

            Usuario::atualizarPerfil($pdo, $id, [
                'nome' => $nome,
                'sobrenome' => $sobrenome,
                'deficiencia' => json_encode(
                    $deficiencia,
                    JSON_THROW_ON_ERROR
                ),
                'deficiencia_outra' => in_array('outra', $deficiencia, true) ? $deficienciaOutra : null,
                'preferencias_rota' => json_encode(
                    $preferencias,
                    JSON_THROW_ON_ERROR
                ),
                'vinculo_ifpe' => $vinculo,
                'contato_emergencia_nome' => $contatoNome ?: null,
                'contato_emergencia_telefone' => $contatoTelefone ?: null,
                'foto_perfil' => $foto,
            ]);

            $_SESSION['usuario_nome'] = $nome;

            $this->responderSalvar(200, [
                'ok' => true,
                'mensagem' => 'Perfil atualizado com sucesso.',
                'nome' => $nome,
                'nome_completo' => trim($nome . ' ' . $sobrenome),
                'vinculo_ifpe' => $vinculo
            ]);

        } catch (InvalidArgumentException $erro) {
            $this->responderSalvar(422, [
                'ok' => false,
                'mensagem' => $erro->getMessage()
            ]);

        } catch (Throwable $erro) {
            registrarErro($erro);

            $this->responderSalvar(500, [
                'ok' => false,
                'mensagem' => 'Não foi possível salvar seu perfil. Tente novamente.'
            ]);
        }
    }

    public function senha(): void
    {
        $this->exigirLogin();

        header('Content-Type: application/json; charset=utf-8');

        if (!validarCsrf((string) ($_POST['csrf'] ?? ''))) {
            $this->responder(400, [
                'ok' => false,
                'mensagem' => 'Sessão expirada.'
            ]);
        }

        $atual = (string) ($_POST['senha_atual'] ?? '');
        $nova = (string) ($_POST['nova_senha'] ?? '');
        $confirmar = (string) ($_POST['confirmar_senha'] ?? '');

        if ($nova !== $confirmar) {
            $this->responder(422, [
                'ok' => false,
                'mensagem' => 'A confirmação não corresponde à nova senha.'
            ]);
        }

        if (strlen($nova) < 8 || strlen($nova) > 200 || !preg_match('/(?=.*[A-Za-z])(?=.*\d).{8,}/', $nova)) {
            $this->responder(422, [
                'ok' => false,
                'mensagem' => 'A senha deve ter entre 8 e 200 caracteres e incluir letras e números.'
            ]);
        }

        try {
            $pdo = conectar();

            $hash = Usuario::buscarHashSenha(
                $pdo,
                (int) $_SESSION['usuario_id']
            );

            if (!$hash || !password_verify($atual, $hash)) {
                $this->responder(422, [
                    'ok' => false,
                    'mensagem' => 'A senha atual não confere.'
                ]);
            }

            Usuario::alterarSenha(
                $pdo,
                (int) $_SESSION['usuario_id'],
                $nova
            );

            $this->responder(200, [
                'ok' => true,
                'mensagem' => 'Senha alterada com sucesso.'
            ]);

        } catch (Throwable $erro) {
            registrarErro($erro);

            $this->responder(500, [
                'ok' => false,
                'mensagem' => 'Não foi possível alterar a senha.'
            ]);
        }
    }

    public function excluir(): void
    {
        $this->exigirLogin();

        header('Content-Type: application/json; charset=utf-8');

        if (!validarCsrf((string) ($_POST['csrf'] ?? ''))) {
            $this->responder(400, [
                'ok' => false,
                'mensagem' => 'Sessão expirada.'
            ]);
        }

        $senha = (string) ($_POST['senha_confirmacao'] ?? '');

        try {
            $pdo = conectar();

            $hash = Usuario::buscarHashSenha(
                $pdo,
                (int) $_SESSION['usuario_id']
            );

            if (!$hash || !password_verify($senha, $hash)) {
                $this->responder(422, [
                    'ok' => false,
                    'mensagem' => 'Senha incorreta.'
                ]);
            }

            Usuario::excluirConta(
                $pdo,
                (int) $_SESSION['usuario_id']
            );

            $_SESSION = [];
            session_regenerate_id(true);

            $this->responder(200, [
                'ok' => true,
                'redirect' => url('inicio')
            ]);

        } catch (Throwable $erro) {
            registrarErro($erro);

            $this->responder(500, [
                'ok' => false,
                'mensagem' => 'Não foi possível excluir a conta. Verifique se existem registros vinculados.'
            ]);
        }
    }

    public function foto(): void
    {
        $this->exigirLogin();

        $foto = Usuario::buscarFoto(
            conectar(),
            (int) $_SESSION['usuario_id']
        );

        if (!$foto) {
            http_response_code(404);
            exit;
        }

        $caminho = BASE_PATH . '/storage/uploads/perfil/' . $foto;

        if (!is_file($caminho)) {
            http_response_code(404);
            exit;
        }

        $info = getimagesize($caminho);

        if (!$info) {
            http_response_code(404);
            exit;
        }

        header('Content-Type: ' . $info['mime']);
        header('Cache-Control: private, max-age=300');

        readfile($caminho);
        exit;
    }

    private function salvarFoto(array $arquivo): string
    {
        if (
            $arquivo['error'] !== UPLOAD_ERR_OK ||
            $arquivo['size'] > 2 * 1024 * 1024
        ) {
            throw new InvalidArgumentException(
                'A foto deve ter no máximo 2 MB.'
            );
        }

        $info = @getimagesize($arquivo['tmp_name']);

        if (
            !$info ||
            !in_array(
                $info['mime'],
                ['image/jpeg', 'image/png', 'image/webp'],
                true
            )
        ) {
            throw new InvalidArgumentException(
                'Envie uma imagem JPG, PNG ou WebP válida.'
            );
        }

        $ext = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ][$info['mime']];

        $dir = BASE_PATH . '/storage/uploads/perfil';

        if (
            !is_dir($dir) &&
            !mkdir($dir, 0700, true) &&
            !is_dir($dir)
        ) {
            throw new RuntimeException(
                'Não foi possível criar a pasta de fotos.'
            );
        }

        $nome = bin2hex(random_bytes(16)) . '.' . $ext;

        if (!move_uploaded_file($arquivo['tmp_name'], $dir . '/' . $nome)) {
            throw new RuntimeException(
                'Não foi possível salvar a foto.'
            );
        }

        return $nome;
    }

    private function exigirLogin(): void
    {
        if (!usuarioLogado()) {
            http_response_code(401);
            header('Location: ' . url('inicio'));
            exit;
        }
    }

    private function responderSalvar(int $status, array $dados): never
    {
        if (!querJson()) {
            $_SESSION['perfil_flash'] = [
                'tipo' => $status >= 400 ? 'erro' : 'sucesso',
                'mensagem' => (string) ($dados['mensagem'] ?? ''),
            ];
            header('Location: ' . url('perfil'));
            exit;
        }

        $this->responder($status, $dados);
    }

    private function responder(int $status, array $dados): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $dados,
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );

        exit;
    }
}
