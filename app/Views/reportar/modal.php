<?php
/**
 * Janela "Avisar um problema" (modal). Incluída no fim de layouts/menu.php,
 * por isso aparece em qualquer tela com menu, em cima da própria página.
 * Só é desenhada para quem ainda não pode avisar (sem conta e sem ter escolhido "sem conta").
 * É desenhada para qualquer pessoa sem conta, e abre a cada clique em "Avisar um problema".
 */
$repCsrf        = gerarCsrf();
$repUrlEntrar   = url('login', ['voltar' => 'reportar/novo']);
$repUrlCadastro = url('cadastro', ['voltar' => 'reportar/novo']);
?>
<dialog id="modal-reportar" class="rep-modal" aria-labelledby="rep-modal-titulo">
    <div class="rep-modal__caixa">
        <header class="rep-modal__topo">
            <button class="rep-modal__fechar" type="button" data-fechar aria-label="Fechar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>

            <h2 id="rep-modal-titulo">Avisar um problema</h2>
            <p>Viu algo que não está funcionando? Seu aviso ajuda a gestão a corrigir e outras pessoas a se planejar.</p>

            <!-- Caminho que termina num ponto com problema -->
            <svg class="rep-modal__caminho" viewBox="0 0 480 64" preserveAspectRatio="xMaxYMid slice" aria-hidden="true" focusable="false">
                <path d="M-10 46 C 50 46, 70 18, 140 24 S 250 54, 320 36 S 400 14, 430 30"
                      fill="none" stroke="#fff" stroke-opacity=".55" stroke-width="3.5"
                      stroke-linecap="round" stroke-dasharray="0.1 10"/>
                <circle cx="22" cy="44" r="6" fill="#fff"/>
                <circle cx="448" cy="30" r="17" fill="#ffd34d"/>
                <path d="M448 21.5v10" stroke="#4a3800" stroke-width="3.4" stroke-linecap="round"/>
                <circle cx="448" cy="38" r="2.1" fill="#4a3800"/>
            </svg>
        </header>

        <div class="rep-modal__corpo">
            <section class="rep-modal__bloco" aria-labelledby="rep-com-conta">
                <h3 id="rep-com-conta">Com conta</h3>
                <ul class="rep-modal__vantagens">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                        Anexe uma foto do problema
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                        Acompanhe o andamento do aviso
                    </li>
                </ul>
                <div class="rep-modal__acoes">
                    <a class="ini-btn ini-btn--primario" href="<?= e($repUrlEntrar) ?>" autofocus>Entrar</a>
                    <a class="ini-btn ini-btn--contorno" href="<?= e($repUrlCadastro) ?>">Criar conta</a>
                </div>
            </section>

            <p class="rep-modal__ou" aria-hidden="true">ou</p>

            <form method="post" action="<?= e(url('reportar/visitante')) ?>">
                <input type="hidden" name="csrf" value="<?= e($repCsrf) ?>">
                <button class="rep-modal__visitante" type="submit">
                    <span class="rep-modal__visitante-texto">
                        <strong>Continuar sem conta</strong>
                        <small>Avise agora, sem foto e com limite de envios</small>
                    </span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
                </button>
            </form>
        </div>
    </div>
</dialog>
<script src="<?= BASE_URL ?>/assets/js/reportar-modal.js" defer></script>