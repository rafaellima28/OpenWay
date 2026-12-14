<?php
declare(strict_types=1);

/**
 * "Avisar um problema": porta de entrada do aviso.
 *
 * - reportar            tela com Entrar / Criar conta / Continuar sem conta
 * - reportar/visitante  (POST) liga o modo visitante e segue para o aviso
 * - reportar/novo       formulário do aviso (tela 5, ainda em desenvolvimento)
 *
 * A regra é checada AQUI, no servidor: quem chamar reportar/novo direto, sem
 * conta e sem ter escolhido "Continuar sem conta", volta para a tela de escolha.
 */
class ReportarController
{
    public function index(): void
    {
        // Só quem tem conta pula a escolha. Sem conta, a escolha aparece sempre.
        if (usuarioLogado()) {
            header('Location: ' . url('reportar/novo'));
            exit;
        }

        $csrf        = gerarCsrf();
        $urlEntrar   = url('login', ['voltar' => 'reportar/novo']);
        $urlCadastro = url('cadastro', ['voltar' => 'reportar/novo']);

        $this->desenhar('Avisar um problema', 'reportar/acesso.php', compact('csrf', 'urlEntrar', 'urlCadastro'), ['inicio.css', 'reportar.css']);
    }

    public function visitante(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            header('Location: ' . url('reportar'));
            exit;
        }

        if (!validarCsrf((string) ($_POST['csrf'] ?? ''))) {
            http_response_code(400);
            header('Content-Type: text/plain; charset=utf-8');
            echo 'Sessão expirada. Volte e tente de novo.';
            exit;
        }

        $_SESSION['modo_visitante'] = true;

        header('Location: ' . url('reportar/novo'));
        exit;
    }

    public function novo(): void
    {
               if (!podeAvisar()) {
            // Abre a home já com a janela de escolha aberta.
            header('Location: ' . url('inicio', ['avisar' => 1]));
            exit;
        }
        $comConta = usuarioLogado();
        $texto = $comConta
            ? 'Aqui ficará o aviso em 3 etapas. Você está avisando com sua conta: poderá anexar foto e acompanhar o andamento.'
            : 'Aqui ficará o aviso em 3 etapas. Você está avisando sem conta: o aviso não aceita foto e tem limite de envios.';

        $this->desenhar('Avisar um problema', 'pagina/em_breve.php', ['texto' => $texto], ['inicio.css']);
    }

    /**
     * @param array<string,mixed> $dados
     * @param string[]            $css
     */
    private function desenhar(string $titulo, string $view, array $dados, array $css): void
    {
        $tituloPagina = $titulo;
        $layout       = 'app';
        $paginaAtual  = 'reportar';
        extract($dados, EXTR_SKIP);

        require BASE_PATH . '/app/Views/layouts/header.php';
        require BASE_PATH . '/app/Views/' . $view;
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }
}