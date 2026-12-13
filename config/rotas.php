<?php
declare(strict_types=1);

/**
 * Mapa de rotas: 'pagina' => [Controller, método].
 * Para criar uma tela nova, basta acrescentar uma linha aqui
 * (assim ninguém edita o mesmo trecho do index.php e não há conflito de merge).
 */
return [
    'inicio'            => ['InicioController', 'index'],
    'mapa'              => ['PaginaController', 'mapa'],
    'buscar'            => ['LocalController', 'buscar'],
    'trajetos'          => ['PaginaController', 'trajetos'],
    'ajuda'             => ['PaginaController', 'ajuda'],
    'reportar'          => ['PaginaController', 'reportar'],
    'local'             => ['PaginaController', 'local'],
        // Acesso
    'login'    => ['AuthController', 'login'],
    'cadastro' => ['AuthController', 'cadastro'],

    // Tela antiga (será adaptada para "Avisar um problema")
    'feedback/cadastro' => ['FeedbackController', 'cadastro'],
    'feedback/salvar'   => ['FeedbackController', 'salvar'],
];

