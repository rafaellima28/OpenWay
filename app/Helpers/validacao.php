<?php

/* ---------- CSRF ---------- */

function gerarCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function validarCsrf(string $token): bool
{
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

/* ---------- Feedback ---------- */

/**
 * Valida os dados do formulário de feedback.
 *
 * @param array<string,mixed>      $post          conteúdo de $_POST
 * @param array<string,mixed>|null $arquivo       conteúdo de $_FILES['foto'] (se existir)
 * @param string[]                 $pontosValidos chaves permitidas para os pontos (rampa, calcada...)
 * @return array{0: array<string,mixed>, 1: array<string,string>} [dados limpos, erros por campo]
 */
function validarFeedback(array $post, ?array $arquivo, array $pontosValidos): array
{
    $erros = [];

    $nota = filter_var($post['nota'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
    if ($nota === false) {
        $erros['nota'] = 'Escolha de 1 a 5 estrelas para continuar.';
    }

    $rotaId = filter_var($post['rota_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($rotaId === false) {
        $erros['geral'] = 'Rota inválida. Volte ao mapa e escolha a rota novamente.';
    }

    $comentario = str_replace("\r\n", "\n", trim((string) ($post['comentario'] ?? '')));
    if (mb_strlen($comentario) > COMENTARIO_MAX) {
        $erros['comentario'] = 'O comentário pode ter no máximo ' . COMENTARIO_MAX . ' caracteres.';
    }

    $erroFoto = validarFoto($arquivo);
    if ($erroFoto !== null) {
        $erros['foto'] = $erroFoto;
    }

    $dados = [
        'rota_id'    => $rotaId,
        'nota'       => $nota,
        'positivos'  => filtrarPontos($post['positivos'] ?? [], $pontosValidos),
        'melhorar'   => filtrarPontos($post['melhorar'] ?? [], $pontosValidos),
        'comentario' => $comentario !== '' ? $comentario : null,
        'foto'       => null,
    ];

    return [$dados, $erros];
}

/**
 * Mantém só as chaves permitidas (ignora qualquer valor inventado no formulário).
 *
 * @param mixed    $valores
 * @param string[] $validos
 * @return string[]
 */
function filtrarPontos(mixed $valores, array $validos): array
{
    if (!is_array($valores)) {
        return [];
    }

    $textos = array_filter($valores, 'is_string');

    return array_values(array_unique(array_intersect($textos, $validos)));
}

/**
 * Confere a foto enviada. Retorna a mensagem de erro, ou null se estiver tudo certo
 * (a foto é opcional).
 *
 * @param array<string,mixed>|null $arquivo
 */
function validarFoto(?array $arquivo): ?string
{
    if ($arquivo === null || ($arquivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $limiteMb = FOTO_MAX_BYTES / 1024 / 1024;

    if (in_array($arquivo['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        return "A foto é grande demais. Escolha uma imagem de até {$limiteMb} MB.";
    }

    if ($arquivo['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($arquivo['tmp_name'])) {
        return 'Não foi possível receber a foto. Tente escolher outra imagem.';
    }

    if ($arquivo['size'] > FOTO_MAX_BYTES) {
        return "A foto é grande demais. Escolha uma imagem de até {$limiteMb} MB.";
    }

    $info = @getimagesize($arquivo['tmp_name']);
    if ($info === false || !isset(TIPOS_FOTO[$info['mime']])) {
        return 'Use uma foto nos formatos JPG, PNG ou WebP.';
    }

    if ($info[0] * $info[1] > FOTO_MAX_PIXELS) {
        return 'A foto tem resolução alta demais. Escolha uma imagem menor.';
    }

    return null;
}


/* ---------- Ocorrência (aviso de problema) ---------- */

/**
 * Valida o formulário "Avisar um problema".
 *
 * Regra do servidor: quem não tem conta NUNCA envia foto, mesmo que o formulário mande uma.
 * O recurso_id precisa ser conferido no banco depois (Ocorrencia::recursoExiste).
 *
 * @param array<string,mixed>      $post        conteúdo de $_POST
 * @param array<string,mixed>|null $arquivo     conteúdo de $_FILES['foto'] (ignorado para visitantes)
 * @param array<string,mixed>      $problemas   config/problemas.php
 * @param int|null                 $usuarioId   id do usuário logado, ou null para visitante
 * @return array{0: array<string,mixed>, 1: array<string,string>} [dados limpos, erros por campo]
 */
function validarOcorrencia(array $post, ?array $arquivo, array $problemas, ?int $usuarioId): array
{
    $erros = [];

    $recursoId = filter_var($post['recurso_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($recursoId === false) {
        $erros['recurso_id'] = 'Escolha o recurso que está com problema.';
    }

    $tipo = $post['tipo_problema'] ?? null;
    if (!is_string($tipo) || !isset($problemas[$tipo])) {
        $erros['tipo_problema'] = 'Escolha o tipo de problema.';
        $tipo = null;
    }

    $descricao = str_replace("\r\n", "\n", trim((string) ($post['descricao'] ?? '')));
    if (mb_strlen($descricao) > COMENTARIO_MAX) {
        $erros['descricao'] = 'A descrição pode ter no máximo ' . COMENTARIO_MAX . ' caracteres.';
    }

    if ($usuarioId !== null) {
        $erroFoto = validarFoto($arquivo);
        if ($erroFoto !== null) {
            $erros['foto'] = $erroFoto;
        }
    }

    $dados = [
        'recurso_id'    => $recursoId === false ? null : $recursoId,
        'tipo_problema' => $tipo,
        'descricao'     => $descricao !== '' ? $descricao : null,
        'foto'          => null,       // o controller preenche depois de guardar o arquivo (só com conta)
        'usuario_id'    => $usuarioId,
    ];

    return [$dados, $erros];
}

/* ---------- Cadastro de usuário ---------- */

/** Opções do passo 3 do cadastro (mesmas chaves de auth/cadastro/passo-3.php). */
const TIPOS_DEFICIENCIA = ['visual', 'auditiva', 'fisica_motora', 'intelectual', 'outra', 'nao_informar'];

/**
 * Valida os dados do cadastro em 3 passos.
 *
 * @return array{0: array<string,mixed>, 1: array<string,string>} [dados limpos, erros por campo]
 */
function validarCadastro(array $post): array
{
    $erros = [];

    $nome = trim((string) preg_replace('/\s+/u', ' ', is_string($post['nome'] ?? null) ? $post['nome'] : ''));
    if (mb_strlen($nome) < 2 || mb_strlen($nome) > 120) {
        $erros['nome'] = 'Informe seu nome (de 2 a 120 caracteres).';
    }

    $email = mb_strtolower(trim(is_string($post['email'] ?? null) ? $post['email'] : ''));
    if ($email === '' || mb_strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros['email'] = 'Informe um e-mail válido.';
    }

    $senha = is_string($post['senha'] ?? null) ? $post['senha'] : '';
    if (strlen($senha) < 8) {
        $erros['senha'] = 'A senha precisa ter pelo menos 8 caracteres.';
    } elseif (strlen($senha) > 72) {
        // 72 bytes é o limite do bcrypt (password_hash padrão)
        $erros['senha'] = 'A senha pode ter no máximo 72 caracteres.';
    }

    // Confirmação da senha: obrigatória e igual à senha (a conferência acontece também no servidor)
    $confirmacao = is_string($post['confirmar_senha'] ?? null) ? $post['confirmar_senha'] : '';
    if ($confirmacao === '') {
        $erros['confirmar_senha'] = 'Confirme sua senha.';
    } elseif (!isset($erros['senha']) && !hash_equals($senha, $confirmacao)) {
        $erros['confirmar_senha'] = 'As senhas não são iguais.';
    }

    $vinculo = is_string($post['vinculo'] ?? null) ? $post['vinculo'] : '';
    if (!in_array($vinculo, ['sim', 'nao'], true)) {
        $erros['vinculo'] = 'Escolha se você tem vínculo com o IFPE.';
    }

    $deficiencia = [];
    if (is_array($post['deficiencia'] ?? null)) {
        foreach ($post['deficiencia'] as $valor) {
            if (is_string($valor) && in_array($valor, TIPOS_DEFICIENCIA, true) && !in_array($valor, $deficiencia, true)) {
                $deficiencia[] = $valor;
            }
        }
    }
    if ($deficiencia === []) {
        $erros['deficiencia'] = 'Selecione pelo menos uma opção.';
    } elseif (in_array('nao_informar', $deficiencia, true)) {
        $deficiencia = ['nao_informar'];
    }

    return [
        [
            'nome'        => $nome,
            'email'       => $email,
            'senha'       => $senha,
            'vinculo'     => $vinculo === 'sim',
            'deficiencia' => $deficiencia,
        ],
        $erros,
    ];
}

/** Passo do cadastro onde está o primeiro erro (para reabrir o cadastro no lugar certo). */
function passoDoPrimeiroErro(array $erros): int
{
    if (isset($erros['nome']) || isset($erros['email']) || isset($erros['senha']) || isset($erros['confirmar_senha'])) {
        return 1;
    }

    return isset($erros['vinculo']) ? 2 : 3;
}