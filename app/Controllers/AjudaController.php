<?php
declare(strict_types=1);

/**
 * Tela "Pedir ajuda": contatos do apoio do campus + mensagem pronta.
 * A localização da pessoa NUNCA é coletada: ela só diz o bloco, digitando.
 */
class AjudaController
{
    /**
     * Situações com mensagem pronta.
     * 'base'   = começo da frase.
     * 'sufixo' = trecho acrescentado quando a pessoa informa o local (%s = o que ela digitou).
     */
    private const SITUACOES = [
        'rampa'    => ['rotulo' => 'Rampa',                 'icone' => 'rampa',    'base' => 'Preciso de ajuda na rampa',      'sufixo' => ' do %s'],
        'elevador' => ['rotulo' => 'Elevador',              'icone' => 'elevador', 'base' => 'Preciso de ajuda no elevador',   'sufixo' => ' do %s'],
        'entrada'  => ['rotulo' => 'Entrada ou porta',      'icone' => 'entrada',  'base' => 'Preciso de ajuda na entrada',    'sufixo' => ' do %s'],
        'banheiro' => ['rotulo' => 'Banheiro',              'icone' => 'banheiro', 'base' => 'Preciso de ajuda no banheiro',   'sufixo' => ' do %s'],
        'orientar' => ['rotulo' => 'Me orientar no campus', 'icone' => 'trajeto',  'base' => 'Preciso de ajuda para me orientar no campus', 'sufixo' => ' (estou em: %s)'],
        'outro'    => ['rotulo' => 'Outra necessidade',     'icone' => 'ajuda',    'base' => 'Preciso de ajuda',               'sufixo' => ' (estou em: %s)'],
    ];

    /** ?pagina=ajuda  (opcional: &situacao=rampa&local=bloco B, usado quando o JavaScript está desligado) */
    public function index(): void
    {
        $situacoes = self::SITUACOES;

        $situacao = is_string($_GET['situacao'] ?? null) && isset($situacoes[$_GET['situacao']])
            ? $_GET['situacao']
            : 'rampa';

        $local = $this->limparLocal($_GET['local'] ?? '');
        $mensagem = $this->montarMensagem($situacoes[$situacao], $local);

        $contatos = [];
        $erroBanco = false;

        try {
            $contatos = ContatoApoio::ativos(conectar());
        } catch (Throwable $erro) {
            registrarErro($erro);
            $erroBanco = true;
        }

        $tituloPagina = 'Pedir ajuda';
        $layout = 'app';
        $paginaAtual = 'ajuda';
        $css = ['inicio.css', 'ajuda.css'];
        $js = ['ajuda.js'];

        if ($erroBanco) {
            http_response_code(500);
        }

        require BASE_PATH . '/app/Views/layouts/header.php';
        require BASE_PATH . '/app/Views/ajuda/ajuda.php';
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }

    /** Texto digitado pela pessoa: sem caracteres de controle, no máximo 60 letras. */
    private function limparLocal(mixed $valor): string
    {
        if (!is_string($valor)) {
            return '';
        }

        $valor = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $valor) ?? '';

        return mb_substr(trim($valor), 0, 60);
    }

    /** @param array{base:string,sufixo:string} $situacao */
    private function montarMensagem(array $situacao, string $local): string
    {
        return $situacao['base'] . ($local !== '' ? sprintf($situacao['sufixo'], $local) : '') . '.';
    }
}