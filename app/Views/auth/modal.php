<?php
/**
 * Janela modal de acesso: login e cadastro (substitui a antiga tela cheia auth/acesso.php).
 * Incluída no fim de layouts/menu.php, por isso abre em cima de qualquer tela com menu
 * (inclusive a de início). Os dois cartões ficam na mesma janela e só um aparece por vez;
 * public/assets/js/auth.js abre a janela e faz a troca entre eles.
 *
 * Roda dentro de uma função para não misturar suas variáveis ($img, $csrf...) com as da tela.
 */
(static function (): void {
    $img   = BASE_URL . '/assets/img/login';
    $csrf  = gerarCsrf();
    $tela  = 'login'; // cartão que aparece ao abrir (o auth.js troca quando preciso)
    $passo = 1;       // passo em que o cadastro abre
        // Resultado de um login/cadastro recusado enviado sem JavaScript (o AuthController guarda na sessão).
    // Com JavaScript, os erros chegam por fetch e este bloco não é usado. Vale uma vez só.
    $erroLogin     = null;
    $errosCadastro = [];
    $antigo        = [];

    if (is_array($_SESSION['acesso_flash'] ?? null)) {
        $flash = $_SESSION['acesso_flash'];
        unset($_SESSION['acesso_flash']);

        $tela   = ($flash['tela'] ?? '') === 'cadastro' ? 'cadastro' : 'login';
        $passo  = max(1, min(3, (int) ($flash['passo'] ?? 1)));
        $antigo = is_array($flash['antigo'] ?? null) ? $flash['antigo'] : [];

        if ($tela === 'login') {
            $erroLogin = is_string($flash['mensagem'] ?? null) ? $flash['mensagem'] : null;
        } else {
            $errosCadastro = is_array($flash['erros'] ?? null) ? $flash['erros'] : [];
            if (is_string($flash['mensagem'] ?? null)) {
                $errosCadastro['geral'] = $flash['mensagem'];
            }
        }
    }
?>
<dialog id="modal-acesso" class="modal-acesso" aria-label="Acesso ao OpenWay">
    <button class="modal-acesso__fechar" type="button" data-fechar-acesso aria-label="Fechar">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
    </button>

    <?php require __DIR__ . '/partials/cartao-login.php'; ?>

    <?php require __DIR__ . '/partials/cartao-cadastro.php'; ?>
</dialog>
<script src="<?= BASE_URL ?>/assets/js/auth.js" defer></script>
<script src="<?= BASE_URL ?>/assets/js/cadastro.js" defer></script>
<?php
})();