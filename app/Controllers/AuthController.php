<?php

class AuthController
{
    /**
     * Abre a tela de acesso mostrando o login.
     * TODO: quando o login real existir, tratar o POST aqui (validar CSRF, buscar o usuário e abrir a sessão).
     */
    public function login(): void
    {
        $this->mostrarAcesso('login');
    }

    /**
     * Abre a mesma tela já no cadastro (para quem acessa o link direto).
     * TODO: tratar o POST de cada passo (validar CSRF e dados, guardar na sessão e avançar para o próximo passo).
     */
    public function cadastro(): void
    {
        $this->mostrarAcesso('cadastro');
    }

    private function mostrarAcesso(string $tela): void
    {
        $csrf  = gerarCsrf();
        $passo = 1;

        require BASE_PATH . '/app/Views/auth/acesso.php';
    }
}
