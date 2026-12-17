
<section class="confirmacao-aviso">
    <div class="confirmacao-aviso__card">

        <div class="confirmacao-aviso__icone">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M5 12.5L10 17L19 7"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2.5"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>
        </div>

        <span class="confirmacao-aviso__etiqueta">
            AVISO REGISTRADO
        </span>

        <h1> Aviso enviado com sucesso! </h1>

        <p class="confirmacao-aviso__descricao">
            Obrigado por contribuir com a acessibilidade do campus!
            Sua ocorrência foi registrada e será analisada pela
            equipe responsável.
        </p>

        <div class="confirmacao-aviso__protocolo">
            <span>Número do registro</span>
            <strong>
                #<?= htmlspecialchars(
                    (string) $ocorrenciaId,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </strong>
        </div>

        <p class="confirmacao-aviso__orientacao">
            Você pode continuar explorando o mapa e ajudando
            a tornar o campus mais acessível para todos.
        </p>

        <a href="<?= htmlspecialchars($recursoId > 0 ? url('mapa', ['ponto' => $recursoId]) : url('mapa'), ENT_QUOTES, 'UTF-8') ?>"
           class="confirmacao-aviso__botao">
            <?= $recursoId > 0 ? 'Ver o ponto no mapa' : 'Voltar ao mapa' ?>
        </a>

        <a href="<?= htmlspecialchars(url('inicio'), ENT_QUOTES, 'UTF-8') ?>"
           class="confirmacao-aviso__link">
            Ir para o início
        </a>

    </div>
</section>
