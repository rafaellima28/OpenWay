<?php
declare(strict_types=1);

/**
 * Tela "Meu perfil" (somente visual, conforme o layout do Figma).
 *
 * ATENÇÃO: ainda NÃO usa banco, sessão nem formulários. Todos os dados abaixo são
 * de exemplo. Quando formos ligar a tela, basta trocar o array $perfil pelos dados
 * reais (Usuario, Ocorrencia...) e a view continua a mesma.
 */
class PerfilTelaController
{
    public function index(): void
    {
        // Dados de exemplo (iguais aos da imagem do layout)
        $perfil = [
            'nome'          => 'Brim de Calcinha',
            'email'         => 'brim.de.calcinha@ifpe.edu.br',
            'vinculo'       => 'Estudante',
            'campus'        => 'IFPE Igarassu',
            'conta_ativa'   => true,
            'deficiencias'  => [
                ['rotulo' => 'Visual',          'icone' => 'visual.svg',        'largura' => 20, 'altura' => 20],
                ['rotulo' => 'Física ou motora', 'icone' => 'fisica-motora.svg', 'largura' => 18, 'altura' => 16],
            ],
            'resumo'        => [
                ['rotulo' => 'Rotas favoritas',      'valor' => 2, 'icone' => 'rotas-favoritas.svg'],
                ['rotulo' => 'Problemas reportados', 'valor' => 3, 'icone' => 'problemas-reportados.svg'],
                ['rotulo' => 'Contribuições',        'valor' => 7, 'icone' => 'contribuicoes.svg'],
            ],
            // tom: ambar | verde | azul (cor da etiqueta de situação)
            'relatos'       => [
                ['titulo' => 'Rampa com obstrução',        'local' => 'Av. Central, IFPE Igarassu', 'situacao' => 'Em análise', 'tom' => 'ambar'],
                ['titulo' => 'Piso irregular na passarela', 'local' => 'Campus IFPE Igarassu',       'situacao' => 'Resolvido',  'tom' => 'verde'],
                ['titulo' => 'Falta de sinalização',        'local' => 'Biblioteca',                 'situacao' => 'Em análise', 'tom' => 'azul'],
            ],
            'rotas'         => [
                ['origem' => 'Bloco A',      'destino' => 'Biblioteca', 'detalhe' => '2 trechos · rota acessível'],
                ['origem' => 'Restaurante',  'destino' => 'Biblioteca', 'detalhe' => '1 trecho · rota acessível'],
            ],
        ];

        $tituloPagina = 'Meu perfil';
        $layout = 'app';
        $paginaAtual = 'perfil';
        $css = ['perfil-tela.css'];

        require BASE_PATH . '/app/Views/layouts/header.php';
        require BASE_PATH . '/app/Views/perfil/tela.php';
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }
}
