
<?php
$fotoUrl = !empty($usuario['foto_perfil'])
    ? url('perfil/foto')
    : '';

$iniciais = mb_strtoupper(
    mb_substr((string) $usuario['nome'], 0, 1) .
    mb_substr((string) ($usuario['sobrenome'] ?? ''), 0, 1)
);
?>

<section class="perfil" aria-labelledby="perfil-titulo">

    <header class="perfil-cabecalho">
        <div>
            <span class="perfil-kicker">SUA CONTA</span>
            <h1 id="perfil-titulo">Meu perfil</h1>
            <p>Gerencie suas informações e preferências de acessibilidade.</p>
        </div>

        <a class="perfil-voltar"
           href="<?= e(url('inicio')) ?>"
           data-navegacao-interna>
            ← Voltar ao início
        </a>
    </header>

    <div class="perfil-mensagem"
         id="perfil-mensagem"
         role="status"
         aria-live="polite">
    </div>

    <form id="form-perfil"
          class="perfil-form"
          method="post"
          enctype="multipart/form-data"
          action="<?= e(url('perfil/salvar')) ?>">

        <input type="hidden"
               name="csrf"
               value="<?= e(gerarCsrf()) ?>">

        <section class="perfil-card perfil-identidade">

            <div class="perfil-avatar" id="perfil-avatar">

                <?php if ($fotoUrl): ?>
                    <img src="<?= e($fotoUrl) ?>"
                         alt="Foto do perfil">
                <?php else: ?>
                    <span><?= e($iniciais) ?></span>
                <?php endif; ?>

            </div>

            <div class="perfil-foto-info">
                <strong>Foto de perfil</strong>

                <p>Opcional. JPG, PNG ou WebP, até 2 MB.</p>

                <label class="perfil-upload">
                    Escolher foto

                    <input type="file"
                           name="foto"
                           id="foto-perfil"
                           accept="image/jpeg,image/png,image/webp">
                </label>
            </div>

        </section>

        <section class="perfil-card">

            <div class="perfil-secao-titulo">
                <h2>Dados pessoais</h2>
                <p>Informações básicas da sua conta.</p>
            </div>

            <div class="perfil-grade">

                <label>
                    Nome *
                    <input name="nome"
                           maxlength="120"
                           required
                           value="<?= e($usuario['nome']) ?>">
                </label>

                <label>
                    Sobrenome
                    <input name="sobrenome"
                           maxlength="120"
                           value="<?= e($usuario['sobrenome'] ?? '') ?>">
                </label>

                <label class="perfil-largo">
                    E-mail

                    <input value="<?= e($usuario['email']) ?>"
                           disabled>

                    <small>
                        O e-mail é usado para entrar e não pode ser alterado aqui.
                    </small>
                </label>

                <label>
                    Vínculo com o IFPE

                    <select name="vinculo_ifpe">
                        <option value="1"
                            <?= (int)$usuario['vinculo_ifpe'] === 1 ? 'selected' : '' ?>>
                            Sim
                        </option>

                        <option value="0"
                            <?= (int)$usuario['vinculo_ifpe'] === 0 ? 'selected' : '' ?>>
                            Não
                        </option>
                    </select>
                </label>

            </div>

        </section>

        <section class="perfil-card">

            <div class="perfil-secao-titulo">
                <h2>Acessibilidade</h2>
                <p>
                    Essas informações ajudam a orientar futuras recomendações de trajetos.
                </p>
            </div>

            <fieldset>

                <legend>
                    Deficiência(s)
                    <span>Você pode selecionar mais de uma opção.</span>
                </legend>

                <div class="perfil-opcoes">

                    <?php foreach ($tipos as $valor => $rotulo): ?>

                        <label>
                            <input type="checkbox"
                                   name="deficiencia[]"
                                   value="<?= e($valor) ?>"
                                   <?= in_array($valor, $usuario['deficiencia'], true) ? 'checked' : '' ?>>

                            <span><?= e($rotulo) ?></span>
                        </label>

                    <?php endforeach; ?>

                </div>

            </fieldset>

            <fieldset>

                <legend>
                    Preferências de rota
                    <span>Marque o que deve ser considerado ao sugerir caminhos.</span>
                </legend>

                <div class="perfil-opcoes">

                    <?php foreach ($preferencias as $valor => $rotulo): ?>

                        <label>
                            <input type="checkbox"
                                   name="preferencias_rota[]"
                                   value="<?= e($valor) ?>"
                                   <?= in_array($valor, $usuario['preferencias_rota'], true) ? 'checked' : '' ?>>

                            <span><?= e($rotulo) ?></span>
                        </label>

                    <?php endforeach; ?>

                </div>

            </fieldset>

        </section>

        <section class="perfil-card">

            <div class="perfil-secao-titulo">
                <h2>Contato de emergência</h2>

                <p>
                    Opcional. Use apenas se desejar disponibilizar essa informação
                    em uma futura função de apoio.
                </p>
            </div>

            <div class="perfil-grade">

                <label>
                    Nome do contato

                    <input name="contato_emergencia_nome"
                           maxlength="120"
                           value="<?= e($usuario['contato_emergencia_nome'] ?? '') ?>">
                </label>

                <label>
                    Telefone do contato

                    <input name="contato_emergencia_telefone"
                           maxlength="30"
                           value="<?= e($usuario['contato_emergencia_telefone'] ?? '') ?>"
                           placeholder="(00) 00000-0000">
                </label>

            </div>

        </section>

        <div class="perfil-acoes">

            <button class="perfil-salvar" type="submit">
                Salvar alterações
            </button>

            <span>Seus dados serão atualizados na sua conta.</span>

        </div>

    </form>

    <section class="perfil-card perfil-seguranca">

        <div class="perfil-secao-titulo">
            <h2>Segurança da conta</h2>
            <p>Cuide do acesso à sua conta.</p>
        </div>

        <form id="form-senha"
              class="perfil-grade"
              action="<?= e(url('perfil/senha')) ?>"
              method="post">

            <input type="hidden"
                   name="csrf"
                   value="<?= e(gerarCsrf()) ?>">

            <label>
                Senha atual

                <input type="password"
                       name="senha_atual"
                       autocomplete="current-password"
                       required>
            </label>

            <label>
                Nova senha

                <input type="password"
                       name="nova_senha"
                       minlength="8"
                       maxlength="200"
                       autocomplete="new-password"
                       required>
            </label>

            <div class="perfil-largo">
                <button class="perfil-secundario" type="submit">
                    Alterar senha
                </button>
            </div>

        </form>

    </section>

    <section class="perfil-card perfil-excluir">

        <div>
            <h2>Excluir minha conta</h2>

            <p>
                Essa ação é permanente. Seus dados de perfil serão removidos;
                registros necessários à integridade do sistema podem impedir
                a exclusão automática.
            </p>
        </div>

        <form id="form-excluir"
              action="<?= e(url('perfil/excluir')) ?>"
              method="post">

            <input type="hidden"
                   name="csrf"
                   value="<?= e(gerarCsrf()) ?>">

            <label>
                Confirme sua senha

                <input type="password"
                       name="senha_confirmacao"
                       autocomplete="current-password"
                       required>
            </label>

            <button type="submit">
                Excluir conta
            </button>

        </form>

    </section>

</section>
