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
}