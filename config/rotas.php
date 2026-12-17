<?php
declare(strict_types=1);

/**
 * Mapa de rotas: 'pagina' => [Controller, método].
 * Para criar uma tela nova, basta acrescentar uma linha aqui
 * (assim ninguém edita o mesmo trecho do index.php e não há conflito de merge).
 */
return [
    'inicio'             => ['InicioController', 'index'],
    'mapa'               => ['MapaController', 'index'],
    'buscar'             => ['LocalController', 'buscar'],
    'trajetos'           => ['TrajetoController', 'lista'],
    'trajeto'            => ['TrajetoController', 'ver'],
    'foto-trajeto'       => ['TrajetoController', 'foto'],
    'ajuda'              => ['PaginaController', 'ajuda'],
    'local'              => ['LocalController', 'ficha'],
    'recurso'            => ['LocalController', 'fichaRecurso'],
    'recursos'           => ['CategoriaController', 'index'],

    // Meu perfil: mantém o layout próprio e carrega os dados da conta autenticada.
    'perfil'             => ['PerfilTelaController', 'index'],
    'perfil/salvar'      => ['PerfilController', 'salvar'],
    'perfil/senha'       => ['PerfilController', 'senha'],
    
    // Avisar um problema (porta de entrada + tela 5 em desenvolvimento)
    // Avisar um problema
    'reportar'                => ['ReportarController', 'index'],
    'reportar/visitante'      => ['ReportarController', 'visitante'],
    'reportar/novo'           => ['ReportarController', 'novo'],
    'reportar/salvar'         => ['ReportarController', 'salvar'],
    'reportar/confirmacao'    => ['ReportarController', 'confirmacao'],

    // Acesso
    'login'              => ['AuthController', 'login'],
    'cadastro'           => ['AuthController', 'cadastro'],
    'sair'               => ['AuthController', 'sair'],

    // Tela antiga de feedback (rota/nota/estrelas): DESATIVADA.
    // A tabela feedbacks virou feedbacks_legado e foi substituída por ocorrencias.
    // Os arquivos ficam como base para a tela 5 "Avisar um problema".
    // 'feedback/cadastro' => ['FeedbackController', 'cadastro'],
    // 'feedback/salvar'   => ['FeedbackController', 'salvar'],
];