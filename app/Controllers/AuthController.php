<?php
declare(strict_types=1);

/**
 * Login e cadastro de usuários comuns (a gestão terá login próprio em admin/login).
 *
 * - GET login / cadastro   guarda o destino (?voltar=...) e abre a janela na tela de início;
 * - POST login / cadastro  o JS envia por fetch e recebe JSON ({ok, redirect} ou {ok:false, mensagem, erros, passo});
 *                          sem JavaScript, o erro é guardado na sessão (flash) e a janela reabre com ele;
 * - POST sair              encerra a sessão.
 */
class AuthController
{
    private const MAX_FALHAS        = 5;    // erros de senha seguidos
    private const BLOQUEIO_SEGUNDOS = 300;  // espera depois de errar demais

    public function login(): void
    {
        if (usuarioLogado()) {
            header('Location: ' . url('inicio'));
            exit;
        }

        if (metodoPost()) {
            $this->entrar();
            return;
        }

        $this->guardarDestino();
        $this->abrirJanela('login');
    }

    public function cadastro(): void
    {
        if (usuarioLogado()) {
            header('Location: ' . url('inicio'));
            exit;
        }

        if (metodoPost()) {
            $this->criarConta();
            return;
        }

        $this->guardarDestino();
        $this->abrirJanela('cadastro');
    
       
    }

    public function sair(): void
    {
        if (metodoPost() && validarCsrf((string) ($_POST['csrf'] ?? ''))) {
            unset($_SESSION['usuario_id'], $_SESSION['usuario_nome'], $_SESSION['modo_visitante'], $_SESSION['voltar'], $_SESSION['csrf']);
            session_regenerate_id(true);
        }

        header('Location: ' . url('inicio'));
        exit;
    }

    /* ---------- login ---------- */

    private function entrar(): void
    {
        $email  = mb_strtolower(trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : ''));
        $senha  = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';
        $antigo = ['email' => $email];

        if (!validarCsrf((string) ($_POST['csrf'] ?? ''))) {
            $this->recusar('login', 400, 'Sua sessão expirou. Tente entrar de novo.', [], $antigo);
        }

        $falta = ($_SESSION['login_bloqueado_ate'] ?? 0) - time();
        if ($falta > 0) {
            $minutos = (int) ceil($falta / 60);
            $this->recusar('login', 429, "Muitas tentativas. Tente de novo em $minutos min.", [], $antigo);
        }

        try {
            $pdo     = conectar();
            $usuario = $email !== '' ? Usuario::buscarPorEmail($pdo, $email) : null;

            // Confere a senha mesmo quando o e-mail não existe, para não revelar (pelo tempo) quais e-mails têm conta.
            $hash = $usuario['senha_hash'] ?? self::hashFalso();
            $ok   = password_verify($senha, $hash) && $usuario !== null && (int) $usuario['ativo'] === 1;

            if ($ok) {
                Usuario::registrarAcesso($pdo, (int) $usuario['id'], $senha, $usuario['senha_hash']);
            }
        } catch (Throwable $erro) {
            registrarErro($erro);
            $this->recusar('login', 500, 'Não foi possível entrar agora. Tente de novo.', [], $antigo);
        }

        if (!$ok) {
            $_SESSION['login_falhas'] = ($_SESSION['login_falhas'] ?? 0) + 1;

            if ($_SESSION['login_falhas'] >= self::MAX_FALHAS) {
                $_SESSION['login_bloqueado_ate'] = time() + self::BLOQUEIO_SEGUNDOS;
                $_SESSION['login_falhas']        = 0;
            }

            $this->recusar('login', 401, 'E-mail ou senha incorretos.', [], $antigo);
        }

        $this->abrirSessao((int) $usuario['id'], (string) $usuario['nome']);
        $this->concluir();
    }

    /* ---------- cadastro ---------- */

    private function criarConta(): void
    {
        [$dados, $erros] = validarCadastro($_POST);
        $antigo = [
            'nome'        => $dados['nome'],
            'email'       => $dados['email'],
            'vinculo'     => is_string($_POST['vinculo'] ?? null) ? $_POST['vinculo'] : '',
            'deficiencia' => $dados['deficiencia'],
        ];

        if (!validarCsrf((string) ($_POST['csrf'] ?? ''))) {
            $this->recusar('cadastro', 400, 'Sua sessão expirou. Tente de novo.', [], $antigo, 1);
        }

        if ($erros !== []) {
            $this->recusar('cadastro', 422, null, $erros, $antigo, passoDoPrimeiroErro($erros));
        }

        try {
            $pdo = conectar();

            if (Usuario::buscarPorEmail($pdo, $dados['email']) !== null) {
                $this->recusar('cadastro', 409, null, ['email' => 'Este e-mail já tem cadastro. Faça login.'], $antigo, 1);
            }

            Usuario::criar($pdo, $dados);
        } catch (PDOException $erro) {
            // Duas pessoas cadastrando o mesmo e-mail ao mesmo tempo: a chave única barra a segunda.
            if ($erro->getCode() === '23000') {
                $this->recusar('cadastro', 409, null, ['email' => 'Este e-mail já tem cadastro. Faça login.'], $antigo, 1);
            }

            registrarErro($erro);
            $this->recusar('cadastro', 500, 'Não foi possível criar a conta. Tente de novo.', [], $antigo, 3);
        } catch (Throwable $erro) {
            registrarErro($erro);
            $this->recusar('cadastro', 500, 'Não foi possível criar a conta. Tente de novo.', [], $antigo, 3);
        }
            // Conta criada, mas a pessoa NÃO entra sozinha: ela vai para o login e entra com e-mail e senha.
            // O e-mail já vem preenchido no login (vale uma vez só; a senha nunca é guardada).
            // O destino guardado em $_SESSION['voltar'] (ex.: avisar um problema) continua valendo
            // e é usado quando ela fizer o login.
            $_SESSION['acesso_flash'] = [
                'tela'     => 'login',
                'passo'    => 1,
                'mensagem' => null,
                'erros'    => [],
                'antigo'   => ['email' => $dados['email']],
            ];

            $destino = url('inicio', ['acesso' => 'login']);

            if (querJson()) {
                $this->json(200, ['ok' => true, 'redirect' => $destino]);
            }

            header('Location: ' . $destino);
            exit;
    

    }

    /* ---------- respostas ---------- */

    /** Deu certo: JSON para o fetch, redirecionamento sem JavaScript. */
    private function concluir(): never
    {
        $destino = urlDepoisDoAcesso();

        if (querJson()) {
            $this->json(200, ['ok' => true, 'redirect' => $destino]);
        }

        header('Location: ' . $destino);
        exit;
    }

    /**
     * Deu errado: devolve a mensagem ao modal (JSON) ou, sem JavaScript, guarda o resultado
     * na sessão e reabre a janela. Nunca devolve a senha.
     */
    private function recusar(string $tela, int $status, ?string $mensagem, array $erros, array $antigo, int $passo = 1): never
    {
        if (querJson()) {
            $this->json($status, [
                'ok'       => false,
                'mensagem' => $mensagem,
                'erros'    => $erros,
                'passo'    => $passo,
            ]);
        }

        $_SESSION['acesso_flash'] = [
            'tela'     => $tela,
            'passo'    => $passo,
            'mensagem' => $mensagem,
            'erros'    => $erros,
            'antigo'   => $antigo,
        ];

        header('Location: ' . url('inicio', ['acesso' => $tela]));
        exit;
    }

    private function json(int $status, array $corpo): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($corpo, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        exit;
    }

    /* ---------- apoio ---------- */

    /** Abre a sessão da pessoa. O id da sessão é trocado para evitar fixação de sessão. */
    private function abrirSessao(int $id, string $nome): void
    {
        session_regenerate_id(true);

        unset($_SESSION['login_falhas'], $_SESSION['login_bloqueado_ate'], $_SESSION['modo_visitante']);
        $_SESSION['usuario_id']   = $id;      // inteiro: é o que usuarioLogado() confere
        $_SESSION['usuario_nome'] = $nome;
    }

    /** Guarda para onde voltar depois de entrar (?voltar=...). Sem o parâmetro, não há destino guardado. */
    private function guardarDestino(): void
    {
        if (is_string($_GET['voltar'] ?? null)) {
            $_SESSION['voltar'] = destinoSeguro($_GET['voltar']);
        } else {
            unset($_SESSION['voltar']);
        }
    }

    /** Leva para a tela de início com a janela pedida aberta. */
    private function abrirJanela(string $tela): never
    {
        header('Location: ' . url('inicio', ['acesso' => $tela]));
        exit;
    }

    private static function hashFalso(): string
    {
        static $hash = null;

        return $hash ??= password_hash('senha-que-ninguem-usa', PASSWORD_DEFAULT);
    }
}