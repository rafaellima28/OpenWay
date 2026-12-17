<?php
declare(strict_types=1);

/**
 * Conta de usuário comum (tabela usuarios). A gestão usa a tabela administradores.
 */
class Usuario
{
    /** Busca uma conta pelo e-mail (já em minúsculas). Devolve null se não existir. */
    public static function buscarPorEmail(PDO $pdo, string $email): ?array
    {
        $stmt = $pdo->prepare('SELECT id, nome, email, senha_hash, ativo FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $linha = $stmt->fetch();

        return $linha === false ? null : $linha;
    }

    /**
     * Cria a conta e devolve o id. O e-mail é único: se já existir, o PDO lança
     * uma exceção com código SQLSTATE 23000 (quem chama trata).
     */
    public static function criar(PDO $pdo, array $dados): int
    {
        $stmt = $pdo->prepare(
            'INSERT INTO usuarios (nome, email, senha_hash, vinculo_ifpe, deficiencia)
             VALUES (:nome, :email, :senha_hash, :vinculo, :deficiencia)'
        );
        $stmt->execute([
            ':nome'        => $dados['nome'],
            ':email'       => $dados['email'],
            ':senha_hash'  => password_hash($dados['senha'], PASSWORD_DEFAULT),
            ':vinculo'     => $dados['vinculo'] ? 1 : 0,
            ':deficiencia' => json_encode($dados['deficiencia'], JSON_THROW_ON_ERROR),
        ]);

        return (int) $pdo->lastInsertId();
    }

    /** Anota o último acesso e, se o algoritmo de hash mudou, atualiza o hash da senha. */
    public static function registrarAcesso(PDO $pdo, int $id, string $senha, string $hashAtual): void
    {
        if (password_needs_rehash($hashAtual, PASSWORD_DEFAULT)) {
            $stmt = $pdo->prepare('UPDATE usuarios SET senha_hash = :hash, ultimo_acesso_em = NOW() WHERE id = :id');
            $stmt->execute([':hash' => password_hash($senha, PASSWORD_DEFAULT), ':id' => $id]);
            return;
        }

        $stmt = $pdo->prepare('UPDATE usuarios SET ultimo_acesso_em = NOW() WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }


    /**
     * Busca todos os dados necessários para exibir o perfil.
     */
    public static function buscarPerfil(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare(
            'SELECT
                id,
                ativo,
                nome,
                sobrenome,
                email,
                vinculo_ifpe,
                deficiencia,
                deficiencia_outra,
                preferencias_rota,
                foto_perfil,
                contato_emergencia_nome,
                contato_emergencia_telefone
             FROM usuarios
             WHERE id = :id
             LIMIT 1'
        );

        $stmt->execute([':id' => $id]);

        $usuario = $stmt->fetch();

        return $usuario === false ? null : $usuario;
    }

    /**
     * Atualiza os dados pessoais e as preferências do usuário.
     */
    public static function atualizarPerfil(
        PDO $pdo,
        int $id,
        array $dados
    ): void {
        $sql = '
            UPDATE usuarios SET
                nome = :nome,
                sobrenome = :sobrenome,
                vinculo_ifpe = :vinculo,
                deficiencia = :deficiencia,
                deficiencia_outra = :deficiencia_outra,
                preferencias_rota = :preferencias,
                contato_emergencia_nome = :contato_nome,
                contato_emergencia_telefone = :contato_telefone
        ';

        $parametros = [
            ':nome' => $dados['nome'],
            ':sobrenome' => $dados['sobrenome'],
            ':vinculo' => $dados['vinculo_ifpe'],
            ':deficiencia' => $dados['deficiencia'],
            ':deficiencia_outra' => $dados['deficiencia_outra'] ?? null,
            ':preferencias' => $dados['preferencias_rota'],
            ':contato_nome' => $dados['contato_emergencia_nome'],
            ':contato_telefone' => $dados['contato_emergencia_telefone'],
            ':id' => $id,
        ];

        // Só altera a foto quando uma nova imagem for enviada.
        if ($dados['foto_perfil'] !== null) {
            $sql .= ', foto_perfil = :foto';
            $parametros[':foto'] = $dados['foto_perfil'];
        }

        $sql .= ' WHERE id = :id';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);
    }

    /**
     * Recupera o hash da senha para operações de segurança.
     */
    public static function buscarHashSenha(
        PDO $pdo,
        int $id
    ): ?string {
        $stmt = $pdo->prepare(
            'SELECT senha_hash FROM usuarios WHERE id = :id LIMIT 1'
        );

        $stmt->execute([':id' => $id]);

        $hash = $stmt->fetchColumn();

        return $hash === false ? null : (string) $hash;
    }

    /**
     * Altera a senha armazenando somente seu hash.
     */
    public static function alterarSenha(
        PDO $pdo,
        int $id,
        string $senha
    ): void {
        $stmt = $pdo->prepare(
            'UPDATE usuarios
             SET senha_hash = :hash
             WHERE id = :id'
        );

        $stmt->execute([
            ':hash' => password_hash($senha, PASSWORD_DEFAULT),
            ':id' => $id,
        ]);
    }

    /**
     * Exclui a conta do usuário.
     */
    public static function excluirConta(PDO $pdo, int $id): void
    {
        $stmt = $pdo->prepare(
            'DELETE FROM usuarios WHERE id = :id'
        );

        $stmt->execute([':id' => $id]);
    }

    /**
     * Busca o nome do arquivo da foto de perfil.
     */
    public static function buscarFoto(PDO $pdo, int $id): ?string
    {
        $stmt = $pdo->prepare(
            'SELECT foto_perfil
             FROM usuarios
             WHERE id = :id
             LIMIT 1'
        );

        $stmt->execute([':id' => $id]);

        $foto = $stmt->fetchColumn();

        return $foto === false || $foto === null
            ? null
            : (string) $foto;
    }

}