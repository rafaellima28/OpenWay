<?php
declare(strict_types=1);

/**
 * Dados do mapa do campus (tela "Mapa").
 *
 * Todas as posições (x, y) estão em "unidades da planta": pixels da imagem
 * public/assets/img/mapa/planta-baixa-test.webp redimensionada para 2089 x 1669.
 * A imagem é um recorte da planta de implantação e paisagismo (prancha 01/08, escala 1:250,
 * IFPE Igarassu, out/2021), que já contém a planta baixa dos blocos.
 *
 * ATENÇÃO: tudo aqui foi lido NO DESENHO, não medido em campo. Por isso todo ponto nasce
 * como "nao_verificado". Quando o levantamento de campo existir, ajuste os pontos
 * (ou ligue este arquivo às tabelas locais/recursos: locais.pos_x e pos_y já guardam a posição).
 */
return [
    'largura' => 2089,
    'altura'  => 1669,
    // Escala da planta: 1:250 em folha A0 => 1 unidade = 0,0882 m
    'metros_por_unidade' => 0.0882,
    'imagem'  => 'planta-baixa-test.webp',
    'fonte'   => 'Planta de implantação e paisagismo (prancha 01/08, IFPE Igarassu, out/2021) e planta baixa do campus.',

    // Camadas do mapa. As quatro primeiras repetem as chaves de config/categorias.php.
    'camadas' => [
        'entrada'     => ['rotulo' => 'Entrada',            'icone' => 'entrada',    'cor' => '#0a2a5e'],
        'banheiro'    => ['rotulo' => 'Banheiros',          'icone' => 'banheiro',   'cor' => '#0b6bde'],
        'rampa'       => ['rotulo' => 'Rampas',             'icone' => 'rampa',      'cor' => '#12805c'],
        'vaga_pcd'    => ['rotulo' => 'Vagas PCD',          'icone' => 'vaga_pcd',   'cor' => '#6d3fb5'],
        'escada'      => ['rotulo' => 'Escadas',            'icone' => 'escada',     'cor' => '#b85400'],
        'atencao'     => ['rotulo' => 'Atenção',            'icone' => 'alerta',     'cor' => '#b3261e'],
        'piso_areia'  => ['rotulo' => 'Piso de areia',      'icone' => 'piso_areia', 'cor' => '#8a6a12'],
    ],

    'pontos' => [
        // ---- Entrada e vagas
        'portaria' => [
            'camada' => 'entrada', 'x' => 1985, 'y' => 655,
            'nome'  => 'Acesso de pedestres (guarita)',
            'local' => 'Portaria',
            'texto' => 'Entrada de pedestres do campus, ao lado da guarita e do acesso de veículos. Daqui a passarela coberta leva ao centro do campus.',
            'piso'  => 'Não informado na planta',
            'alerta' => 'A planta indica cota +97,40 m aqui e +99,00 m na passarela: o terreno sobe cerca de 1,6 m até o centro.',
        ],
        'vagas_pcd_1' => [
            'camada' => 'vaga_pcd', 'x' => 1672, 'y' => 728,
            'nome'  => 'Vagas PCD (grupo 1)',
            'local' => 'Estacionamento de 77 vagas',
            'texto' => 'Cinco símbolos de cadeira de rodas desenhados ao lado da passarela coberta, a cerca de 30 m do acesso de pedestres.',
            'piso'  => 'Blocos intertravados (conforme a legenda do estacionamento)',
        ],
        'vagas_pcd_2' => [
            'camada' => 'vaga_pcd', 'x' => 1562, 'y' => 1297,
            'nome'  => 'Vagas PCD (grupo 2)',
            'local' => 'Estacionamento de 77 vagas, borda sul',
            'texto' => 'Dois símbolos de cadeira de rodas desenhados na borda sul do estacionamento.',
            'piso'  => 'Blocos intertravados (conforme a legenda do estacionamento)',
        ],

        // ---- Banheiros (a planta não diz quais cabines são acessíveis)
        'wc_bloco' => [
            'camada' => 'banheiro', 'x' => 555, 'y' => 850, 'raio' => 100,
            'nome'  => 'Bloco de sanitários (WCs)',
            'local' => 'Ao lado da passarela elevada',
            'texto' => 'Edifício só de sanitários, ao lado da passarela elevada. A planta não indica quais cabines são acessíveis.',
            'piso'  => 'Não informado na planta',
        ],
        'wc_adm' => [
            'camada' => 'banheiro', 'x' => 740, 'y' => 165,
            'nome'  => 'Sanitários do Bloco Administrativo',
            'local' => 'Bloco Administrativo',
            'texto' => 'Sanitários no centro do bloco. A planta não indica qual cabine é acessível.',
            'piso'  => 'Não informado na planta',
        ],
        'wc_conv' => [
            'camada' => 'banheiro', 'x' => 135, 'y' => 772,
            'nome'  => 'Sanitários do Espaço de Convívio',
            'local' => 'Espaço de Convívio, extremo oeste',
            'texto' => 'Sanitários na ponta oeste do bloco. A planta não indica qual cabine é acessível.',
            'piso'  => 'Não informado na planta',
        ],
        'wc_bib' => [
            'camada' => 'banheiro', 'x' => 1120, 'y' => 752,
            'nome'  => 'Sanitários da Biblioteca',
            'local' => 'Biblioteca, canto nordeste',
            'texto' => 'Sanitários no canto nordeste da Biblioteca. A planta não indica qual cabine é acessível.',
            'piso'  => 'Não informado na planta',
        ],
        'wc_aud' => [
            'camada' => 'banheiro', 'x' => 1140, 'y' => 1205,
            'nome'  => 'Sanitários do Auditório',
            'local' => 'Auditório, lado leste',
            'texto' => 'Sanitários no lado leste do Auditório. A planta não indica qual cabine é acessível.',
            'piso'  => 'Não informado na planta',
        ],

        // ---- Rampas
        'rampa_central' => [
            'camada' => 'rampa', 'x' => 595, 'y' => 712, 'raio' => 135,
            'nome'  => 'Rampa junto à passarela elevada',
            'local' => 'Entre a passarela elevada e o Bloco de Sanitários',
            'texto' => 'Rampa desenhada (cota +99,15) ao lado da passarela elevada. A planta não informa inclinação, largura nem corrimão.',
            'piso'  => 'Não informado na planta',
        ],
        'rampa_adm' => [
            'camada' => 'rampa', 'x' => 960, 'y' => 170,
            'nome'  => 'Rampa do Bloco Administrativo',
            'local' => 'Extremo leste do Bloco Administrativo',
            'texto' => 'Rampa desenhada na ponta leste do bloco, ligada à passarela coberta. A planta não informa inclinação nem largura.',
            'piso'  => 'Não informado na planta',
        ],

        // ---- Escadas (barreira para quem não pode subir degraus)
        'esc_salas_1' => [
            'camada' => 'escada', 'x' => 270, 'y' => 525,
            'nome' => 'Escada do Bloco de Salas de Aula (oeste)', 'local' => 'Bloco de Salas de Aula',
            'texto' => 'Escada desenhada no corredor do bloco.', 'piso' => 'Não informado na planta',
        ],
        'esc_salas_2' => [
            'camada' => 'escada', 'x' => 637, 'y' => 525,
            'nome' => 'Escada do Bloco de Salas de Aula (leste)', 'local' => 'Bloco de Salas de Aula',
            'texto' => 'Escada desenhada no corredor do bloco.', 'piso' => 'Não informado na planta',
        ],
        'esc_lab_1' => [
            'camada' => 'escada', 'x' => 335, 'y' => 1035,
            'nome' => 'Escada do Bloco de Laboratórios (oeste)', 'local' => 'Laboratórios com dois pavimentos',
            'texto' => 'Escada desenhada para o segundo pavimento. A planta baixa só mostra o térreo.', 'piso' => 'Não informado na planta',
        ],
        'esc_lab_2' => [
            'camada' => 'escada', 'x' => 585, 'y' => 1035,
            'nome' => 'Escada do Bloco de Laboratórios (leste)', 'local' => 'Laboratórios com dois pavimentos',
            'texto' => 'Escada desenhada para o segundo pavimento. A planta baixa só mostra o térreo.', 'piso' => 'Não informado na planta',
        ],
        'esc_bib' => [
            'camada' => 'escada', 'x' => 1215, 'y' => 830,
            'nome' => 'Degraus junto à Biblioteca', 'local' => 'Biblioteca, lado leste',
            'texto' => 'Degraus ou escada desenhados no lado leste. Posição aproximada.', 'piso' => 'Não informado na planta',
        ],
        'esc_aud' => [
            'camada' => 'escada', 'x' => 845, 'y' => 1290,
            'nome' => 'Degraus do Auditório', 'local' => 'Auditório, canto sudoeste',
            'texto' => 'Pequena escada desenhada no canto sudoeste do Auditório.', 'piso' => 'Não informado na planta',
        ],

        // ---- Atenção
        'desnivel_adm' => [
            'camada' => 'atencao', 'x' => 1095, 'y' => 318,
            'nome'  => 'Desnível de 0,30 m no acesso ao Bloco Administrativo',
            'local' => 'Acesso de pedestres 01',
            'texto' => 'Nota da planta de paisagismo: existe um desnível de 0,30 m e o projeto prevê dois degraus neste acesso. Quem usa cadeira de rodas deve procurar a rampa do bloco.',
            'piso'  => 'Não informado na planta',
            'alerta' => 'Confirmar em campo se os degraus já foram construídos e se há rampa ao lado.',
        ],

        // ---- Piso de areia compactada (área = [x, y, largura, altura])
        'areia_1' => [
            'camada' => 'piso_areia', 'x' => 283, 'y' => 664, 'area' => [228, 626, 110, 76],
            'nome' => 'Área de circulação em areia compactada (1)', 'local' => 'Entre Salas de Aula e Convívio',
            'texto' => 'A legenda da planta indica piso em areia compactada. Pode ser difícil para cadeira de rodas, andador ou muleta, principalmente depois da chuva.',
            'piso' => 'Areia compactada',
        ],
        'areia_2' => [
            'camada' => 'piso_areia', 'x' => 300, 'y' => 928, 'area' => [255, 903, 90, 50],
            'nome' => 'Área de circulação em areia compactada (2)', 'local' => 'Ao sul do Espaço de Convívio',
            'texto' => 'A legenda da planta indica piso em areia compactada. Pode ser difícil para cadeira de rodas, andador ou muleta.',
            'piso' => 'Areia compactada',
        ],
        'areia_3' => [
            'camada' => 'piso_areia', 'x' => 572, 'y' => 921, 'area' => [505, 900, 135, 42],
            'nome' => 'Área de circulação em areia compactada (3)', 'local' => 'Ao sul do Bloco de Sanitários',
            'texto' => 'A legenda da planta indica piso em areia compactada, logo ao lado do Bloco de Sanitários.',
            'piso' => 'Areia compactada',
        ],
        'areia_4' => [
            'camada' => 'piso_areia', 'x' => 980, 'y' => 1021, 'area' => [800, 990, 360, 62],
            'nome' => 'Área de circulação em areia compactada (4)', 'local' => 'Entre a Biblioteca e o Auditório',
            'texto' => 'Faixa larga em areia compactada entre a Biblioteca e o Auditório. Prefira a passarela coberta lateral.',
            'piso' => 'Areia compactada',
        ],
    ],

    // Pontos do caminho (nós). [x, y, nome]
    'nos' => [
        'portaria' => [1985, 655, 'Acesso de pedestres'],
        'pcd'      => [1672, 642, 'Vagas PCD'],
        'j_leste'  => [1295, 646, 'Cruzamento leste'],
        'praca'    => [1000, 650, 'Praça'],
        'j_oeste'  => [480, 650, 'Passarela elevada'],
        'salas'    => [480, 590, 'Bloco de Salas de Aula'],
        'rampa_p'  => [480, 712, 'Passarela elevada'],
        'rampa'    => [560, 712, 'Rampa'],
        'conv_p'   => [480, 790, 'Passarela elevada'],
        'conv'     => [440, 790, 'Espaço de Convívio'],
        'wcs_p'    => [480, 850, 'Passarela elevada'],
        'wcs'      => [505, 850, 'Bloco de sanitários'],
        'lab2'     => [480, 978, 'Bloco de Laboratórios (2 pavimentos)'],
        'j_adm'    => [1295, 380, 'Cruzamento norte'],
        'adm_base' => [1015, 380, 'Base do Bloco Administrativo'],
        'adm_a'    => [1015, 312, 'Acesso de pedestres 01'],
        'adm'      => [950, 230, 'Bloco Administrativo'],
        'j_bib'    => [1295, 830, 'Passarela lateral'],
        'bib'      => [1245, 830, 'Biblioteca'],
        'j_aud'    => [1295, 1180, 'Passarela lateral'],
        'aud'      => [1230, 1180, 'Auditório'],
        'j_sul'    => [1295, 1368, 'Canto sul'],
        's1'       => [900, 1368, 'Passarela sul'],
        'labt_p'   => [500, 1368, 'Passarela sul'],
        'labt'     => [500, 1345, 'Bloco de Laboratórios (térreo)'],
    ],

    // Trechos: [de, para, texto (ida), texto (volta) ou null, aviso ou null]
    'trechos' => [
        ['portaria', 'pcd', 'Entre pelo acesso de pedestres, ao lado da guarita, e siga pela passarela coberta.', 'Siga pela passarela coberta em direção ao acesso de pedestres, ao lado da guarita.',
            'A planta indica cota +97,40 m na portaria e +99,00 m na passarela: o terreno sobe cerca de 1,6 m. Confirme em campo se algum trecho passa de 5% de inclinação.'],
        ['pcd', 'j_leste', 'Continue pela passarela coberta.', null, null],
        ['j_leste', 'praca', 'Continue pela passarela coberta, no centro do campus.', null, null],
        ['praca', 'j_oeste', 'Continue pela passarela coberta até o cruzamento com a passarela elevada.', null, null],
        ['j_oeste', 'salas', 'Siga pela passarela elevada até o Bloco de Salas de Aula.', 'Saia do Bloco de Salas de Aula pela passarela elevada.', null],
        ['j_oeste', 'rampa_p', 'Siga pela passarela elevada.', null, null],
        ['rampa_p', 'rampa', 'Chegue à rampa, ao lado da passarela elevada.', 'Saia da rampa e volte à passarela elevada.', null],
        ['rampa_p', 'conv_p', 'Continue pela passarela elevada.', null, null],
        ['conv_p', 'conv', 'Entre no Espaço de Convívio.', 'Saia do Espaço de Convívio para a passarela elevada.', null],
        ['conv_p', 'wcs_p', 'Continue pela passarela elevada.', null, null],
        ['wcs_p', 'wcs', 'Chegue ao Bloco de sanitários.', 'Saia do Bloco de sanitários para a passarela elevada.', null],
        ['wcs_p', 'lab2', 'Continue pela passarela elevada até o Bloco de Laboratórios (2 pavimentos).', 'Saia do Bloco de Laboratórios pela passarela elevada.', null],
        ['j_leste', 'j_adm', 'Siga pela passarela coberta lateral, em direção ao Bloco Administrativo.', 'Siga pela passarela coberta lateral, voltando ao cruzamento leste.', null],
        ['j_adm', 'adm_base', 'Siga pela passarela coberta até a base do Bloco Administrativo.', null, null],
        ['adm_base', 'adm_a', 'Siga até o acesso de pedestres do Bloco Administrativo.', 'Volte do acesso de pedestres 01 para a passarela coberta.',
            'A planta registra um desnível de 0,30 m neste acesso e prevê dois degraus. Procure a rampa do bloco e confirme em campo.'],
        ['adm_a', 'adm', 'Suba pela rampa até o Bloco Administrativo.', 'Desça pela rampa até o acesso de pedestres 01.', null],
        ['j_leste', 'j_bib', 'Siga pela passarela coberta lateral, ao lado da Biblioteca.', null, null],
        ['j_bib', 'bib', 'Entre na Biblioteca (posição aproximada da entrada).', 'Saia da Biblioteca para a passarela coberta lateral.',
            'A posição exata da entrada da Biblioteca e dos degraus vizinhos precisa ser confirmada em campo.'],
        ['j_bib', 'j_aud', 'Continue pela passarela coberta lateral.', null, null],
        ['j_aud', 'aud', 'Entre no Auditório (posição aproximada da entrada).', 'Saia do Auditório para a passarela coberta lateral.',
            'A posição exata da entrada do Auditório precisa ser confirmada em campo.'],
        ['j_aud', 'j_sul', 'Continue pela passarela coberta lateral até o canto sul do campus.', null, null],
        ['j_sul', 's1', 'Siga para o oeste pela passarela coberta do lado sul.', null, null],
        ['s1', 'labt_p', 'Continue pela passarela coberta do lado sul.', null, null],
        ['labt_p', 'labt', 'Entre no Bloco de Laboratórios (térreo).', 'Saia do Bloco de Laboratórios para a passarela sul.', null],
    ],

    // Destinos da caixa "Caminho": [nome, nó, posição do rótulo no mapa ou null]
    'destinos' => [
        'portaria' => ['Acesso de pedestres (portaria)', 'portaria', null],
        'salas'    => ['Bloco de Salas de Aula', 'salas', [450, 515]],
        'adm'      => ['Bloco Administrativo', 'adm', [720, 235]],
        'conv'     => ['Espaço de Convívio', 'conv', [270, 790]],
        'bib'      => ['Biblioteca', 'bib', [1000, 830]],
        'aud'      => ['Auditório', 'aud', [985, 1235]],
        'lab2'     => ['Laboratórios (2 pavimentos)', 'lab2', [470, 1060]],
        'labt'     => ['Laboratórios (térreo)', 'labt', [500, 1270]],
        'wcs'      => ['Bloco de sanitários (WCs)', 'wcs', null],
        'rampa'    => ['Rampa junto à passarela elevada', 'rampa', null],
    ],
];
