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
    private const DEFICIENCIAS = [
        'visual' => ['rotulo' => 'Visual', 'icone' => 'visual.svg', 'largura' => 20, 'altura' => 20],
        'auditiva' => ['rotulo' => 'Auditiva', 'icone' => 'escudo.svg', 'largura' => 20, 'altura' => 20],
        'fisica_motora' => ['rotulo' => 'Física ou motora', 'icone' => 'fisica-motora.svg', 'largura' => 18, 'altura' => 16],
        'intelectual' => ['rotulo' => 'Intelectual', 'icone' => 'escudo.svg', 'largura' => 20, 'altura' => 20],
        'outra' => ['rotulo' => 'Outra', 'icone' => 'escudo.svg', 'largura' => 20, 'altura' => 20],
        'nao_informar' => ['rotulo' => 'Prefiro não informar', 'icone' => 'escudo.svg', 'largura' => 20, 'altura' => 20],
    ];

    public function index(): void
    {
        // Visitantes veem o estado de acesso, sem dados fictícios de uma conta.
        if (!usuarioLogado()) {
            $tituloPagina = 'Meu perfil';
            $layout = 'app';
            $paginaAtual = 'perfil';
            $css = ['perfil-visitante.css'];

            require BASE_PATH . '/app/Views/layouts/header.php';
            require BASE_PATH . '/app/Views/perfil/visitante.php';
            require BASE_PATH . '/app/Views/layouts/footer.php';
            return;
        }

        try {
            $pdo = conectar();
            $usuario = Usuario::buscarPerfil($pdo, (int) $_SESSION['usuario_id']);

            if (!$usuario || (int) ($usuario['ativo'] ?? 0) !== 1) {
                unset($_SESSION['usuario_id'], $_SESSION['usuario_nome']);
                session_regenerate_id(true);
                header('Location: ' . url('perfil'));
                exit;
            }

            $deficienciasSalvas = json_decode((string) ($usuario['deficiencia'] ?? '[]'), true);
            if (!is_array($deficienciasSalvas)) {
                $deficienciasSalvas = [];
            }

            $deficiencias = [];
            foreach ($deficienciasSalvas as $chave) {
                if (is_string($chave) && isset(self::DEFICIENCIAS[$chave])) {
                    $deficiencia = self::DEFICIENCIAS[$chave];
                    if ($chave === 'outra' && !empty($usuario['deficiencia_outra'])) {
                        $deficiencia['rotulo'] .= ': ' . (string) $usuario['deficiencia_outra'];
                    }
                    $deficiencias[] = $deficiencia;
                }
            }

            $resumoRelatos = Ocorrencia::resumoPorUsuario($pdo, (int) $usuario['id']);
            $relatosBanco = Ocorrencia::listarPorUsuario($pdo, (int) $usuario['id'], null);
        } catch (Throwable $erro) {
            registrarErro($erro);
            http_response_code(500);
            echo 'Não foi possível carregar seu perfil agora. Tente novamente.';
            return;
        }

        $nomesProblemas = require BASE_PATH . '/config/problemas.php';
        $relatos = [];
        foreach ($relatosBanco as $relato) {
            $status = (string) $relato['status'];
            $situacoes = [
                'aberta' => ['Aberto', 'ambar'],
                'em_analise' => ['Em análise', 'azul'],
                'resolvida' => ['Resolvido', 'verde'],
                'descartada' => ['Encerrado', 'ambar'],
            ];
            [$situacao, $tom] = $situacoes[$status] ?? ['Em acompanhamento', 'azul'];

            $tipo = (string) $relato['tipo_problema'];
            $definicaoProblema = is_array($nomesProblemas) ? ($nomesProblemas[$tipo] ?? null) : null;
            $tituloRelato = is_array($definicaoProblema)
                ? (string) ($definicaoProblema['rotulo'] ?? $tipo)
                : $tipo;

            $relatos[] = [
                'titulo' => $tituloRelato . ' · ' . (string) $relato['recurso_nome'],
                'local' => (string) $relato['local_nome'],
                'situacao' => $situacao,
                'tom' => $tom,
            ];
        }

        $perfil = [
            'nome' => trim((string) $usuario['nome'] . ' ' . (string) ($usuario['sobrenome'] ?? '')),
            'email' => (string) $usuario['email'],
            'vinculo' => (int) $usuario['vinculo_ifpe'] === 1 ? 'Vinculado ao IFPE' : 'Público geral',
            'campus' => 'IFPE Igarassu',
            'conta_ativa' => (int) $usuario['ativo'] === 1,
            'deficiencias' => $deficiencias,
            'deficiencia_chaves' => $deficienciasSalvas,
            'deficiencia_outra' => (string) ($usuario['deficiencia_outra'] ?? ''),
            'vinculo_ifpe' => (int) ($usuario['vinculo_ifpe'] ?? 0),
            'resumo' => [
                ['rotulo' => 'Rotas favoritas', 'valor' => 0, 'icone' => 'rotas-favoritas.svg'],
                ['rotulo' => 'Problemas reportados', 'valor' => $resumoRelatos['pendentes'], 'icone' => 'problemas-reportados.svg'],
                ['rotulo' => 'Contribuições', 'valor' => $resumoRelatos['total'], 'icone' => 'contribuicoes.svg'],
            ],
            'relatos' => $relatos,
            'relatos_recentes' => array_slice($relatos, 0, 5),
            // O projeto ainda não possui tabela/funcionalidade para salvar rotas favoritas.
            'rotas' => [],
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
