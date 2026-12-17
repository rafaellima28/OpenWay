<?php
declare(strict_types=1);

/**
 * Tipos de recurso de acessibilidade do campus.
 * 'atalho' => true faz a categoria aparecer como botão grande na tela inicial.
 * Para criar um atalho novo, basta acrescentar uma linha.
 */
return [
    'banheiro'    => ['rotulo' => 'Banheiro acessível', 'icone' => 'banheiro',    'atalho' => true],
    'rampa'       => ['rotulo' => 'Rampa',              'icone' => 'rampa',       'atalho' => true],
    'entrada'     => ['rotulo' => 'Entrada acessível',  'icone' => 'entrada',     'atalho' => true],
    'vaga_pcd'    => ['rotulo' => 'Vaga PCD',           'icone' => 'vaga_pcd',    'atalho' => true],
    'porta_larga' => ['rotulo' => 'Porta larga',        'icone' => 'porta_larga', 'atalho' => false],
    'bebedouro'   => ['rotulo' => 'Bebedouro acessível','icone' => 'bebedouro',   'atalho' => true],
    'descanso'    => ['rotulo' => 'Área de descanso',   'icone' => 'descanso',    'atalho' => false],
    // Pontos que o mapa também mostra (barreiras e alertas lidos da planta)
    'escada'      => ['rotulo' => 'Escada',             'icone' => 'escada',      'atalho' => false],
    'atencao'     => ['rotulo' => 'Ponto de atenção',   'icone' => 'alerta',      'atalho' => false],
    'piso_areia'  => ['rotulo' => 'Piso de areia',      'icone' => 'piso_areia',  'atalho' => false],
];