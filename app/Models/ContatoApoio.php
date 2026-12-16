<?php
declare(strict_types=1);

/**
 * Contatos do apoio do campus (tabela contatos_apoio).
 * Só lê o banco: não escreve HTML e não lê $_GET nem $_POST.
 */
class ContatoApoio
{
    /**
     * Contatos publicados (ativo = 1), na ordem definida no banco.
     *
     * @return array<int,array<string,mixed>>
     */
    public static function ativos(PDO $pdo): array
    {
        $stmt = $pdo->prepare(
            'SELECT id, nome, funcao, telefone, whatsapp, horario
             FROM contatos_apoio
             WHERE ativo = 1
             ORDER BY ordem ASC, nome ASC'
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Só os dígitos, com o código do Brasil (55) na frente.
     * Aceita "(81) 99999-0000", "81999990000" ou "+55 81 99999-0000".
     * Devolve '' se o número não parecer válido.
     */
    public static function digitos(?string $numero): string
    {
        $limpo = preg_replace('/\D+/', '', (string) $numero) ?? '';

        if (strlen($limpo) === 10 || strlen($limpo) === 11) {
            $limpo = '55' . $limpo;
        }

        return (strlen($limpo) === 12 || strlen($limpo) === 13) && str_starts_with($limpo, '55')
            ? $limpo
            : '';
    }

    /** Link do WhatsApp com a mensagem pronta (ou '' se o número for inválido). */
    public static function linkWhatsapp(?string $numero, string $mensagem): string
    {
        $digitos = self::digitos($numero);

        return $digitos === '' ? '' : 'https://wa.me/' . $digitos . '?text=' . rawurlencode($mensagem);
    }

    /** Link de ligação (tel:) ou '' se o número for inválido. */
    public static function linkTelefone(?string $numero): string
    {
        $digitos = self::digitos($numero);

        return $digitos === '' ? '' : 'tel:+' . $digitos;
    }
}