-- OpenWay: pontos do mapa do campus no banco (gerado a partir do antigo config/mapa.php)
-- Cada ponto vira 1 local (com a posição na planta em pos_x/pos_y) e 1 recurso.
-- Posições na escala da planta (2089 x 1669). Tudo nasce como "não verificado":
-- os pontos foram lidos no desenho, não medidos em campo.
-- Pode ser importado várias vezes: o que já existe não é duplicado.
-- Para tirar os dados de teste antes: database/seed_limpar.sql

USE openway;
SET NAMES utf8mb4;

-- portaria
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Portaria', 'portaria', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 1985, 655 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Portaria');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'entrada', 'Acesso de pedestres (guarita)', 'Entrada de pedestres do campus, ao lado da guarita e do acesso de veículos. Daqui a passarela coberta leva ao centro do campus.', '{"_mapa":{"alerta":"A planta indica cota +97,40 m aqui e +99,00 m na passarela: o terreno sobe cerca de 1,6 m até o centro."}}', NULL, 'nao_verificado'
FROM locais l WHERE l.nome = 'Portaria'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Acesso de pedestres (guarita)');

-- vagas_pcd_1
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Estacionamento de 77 vagas', 'area_externa', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 1672, 728 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Estacionamento de 77 vagas');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'vaga_pcd', 'Vagas PCD (grupo 1)', 'Cinco símbolos de cadeira de rodas desenhados ao lado da passarela coberta, a cerca de 30 m do acesso de pedestres.', NULL, 'Blocos intertravados (conforme a legenda do estacionamento)', 'nao_verificado'
FROM locais l WHERE l.nome = 'Estacionamento de 77 vagas'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Vagas PCD (grupo 1)');

-- vagas_pcd_2
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Estacionamento de 77 vagas, borda sul', 'area_externa', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 1562, 1297 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Estacionamento de 77 vagas, borda sul');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'vaga_pcd', 'Vagas PCD (grupo 2)', 'Dois símbolos de cadeira de rodas desenhados na borda sul do estacionamento.', NULL, 'Blocos intertravados (conforme a legenda do estacionamento)', 'nao_verificado'
FROM locais l WHERE l.nome = 'Estacionamento de 77 vagas, borda sul'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Vagas PCD (grupo 2)');

-- wc_bloco
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Ao lado da passarela elevada', 'area_externa', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 555, 850 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Ao lado da passarela elevada');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'banheiro', 'Bloco de sanitários (WCs)', 'Edifício só de sanitários, ao lado da passarela elevada. A planta não indica quais cabines são acessíveis.', '{"_mapa":{"raio":100}}', NULL, 'nao_verificado'
FROM locais l WHERE l.nome = 'Ao lado da passarela elevada'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Bloco de sanitários (WCs)');

-- wc_adm
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Bloco Administrativo', 'bloco', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 740, 165 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Bloco Administrativo');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'banheiro', 'Sanitários do Bloco Administrativo', 'Sanitários no centro do bloco. A planta não indica qual cabine é acessível.', NULL, NULL, 'nao_verificado'
FROM locais l WHERE l.nome = 'Bloco Administrativo'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Sanitários do Bloco Administrativo');

-- wc_conv
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Espaço de Convívio, extremo oeste', 'bloco', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 135, 772 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Espaço de Convívio, extremo oeste');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'banheiro', 'Sanitários do Espaço de Convívio', 'Sanitários na ponta oeste do bloco. A planta não indica qual cabine é acessível.', NULL, NULL, 'nao_verificado'
FROM locais l WHERE l.nome = 'Espaço de Convívio, extremo oeste'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Sanitários do Espaço de Convívio');

-- wc_bib
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Biblioteca, canto nordeste', 'bloco', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 1120, 752 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Biblioteca, canto nordeste');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'banheiro', 'Sanitários da Biblioteca', 'Sanitários no canto nordeste da Biblioteca. A planta não indica qual cabine é acessível.', NULL, NULL, 'nao_verificado'
FROM locais l WHERE l.nome = 'Biblioteca, canto nordeste'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Sanitários da Biblioteca');

-- wc_aud
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Auditório, lado leste', 'bloco', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 1140, 1205 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Auditório, lado leste');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'banheiro', 'Sanitários do Auditório', 'Sanitários no lado leste do Auditório. A planta não indica qual cabine é acessível.', NULL, NULL, 'nao_verificado'
FROM locais l WHERE l.nome = 'Auditório, lado leste'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Sanitários do Auditório');

-- rampa_central
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Entre a passarela elevada e o Bloco de Sanitários', 'area_externa', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 595, 712 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Entre a passarela elevada e o Bloco de Sanitários');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'rampa', 'Rampa junto à passarela elevada', 'Rampa desenhada (cota +99,15) ao lado da passarela elevada. A planta não informa inclinação, largura nem corrimão.', '{"_mapa":{"raio":135}}', NULL, 'nao_verificado'
FROM locais l WHERE l.nome = 'Entre a passarela elevada e o Bloco de Sanitários'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Rampa junto à passarela elevada');

-- rampa_adm
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Extremo leste do Bloco Administrativo', 'bloco', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 960, 170 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Extremo leste do Bloco Administrativo');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'rampa', 'Rampa do Bloco Administrativo', 'Rampa desenhada na ponta leste do bloco, ligada à passarela coberta. A planta não informa inclinação nem largura.', NULL, NULL, 'nao_verificado'
FROM locais l WHERE l.nome = 'Extremo leste do Bloco Administrativo'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Rampa do Bloco Administrativo');

-- esc_salas_1
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Bloco de Salas de Aula, escada oeste', 'bloco', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 270, 525 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Bloco de Salas de Aula, escada oeste');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'escada', 'Escada do Bloco de Salas de Aula (oeste)', 'Escada desenhada no corredor do bloco.', NULL, NULL, 'nao_verificado'
FROM locais l WHERE l.nome = 'Bloco de Salas de Aula, escada oeste'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Escada do Bloco de Salas de Aula (oeste)');

-- esc_salas_2
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Bloco de Salas de Aula, escada leste', 'bloco', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 637, 525 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Bloco de Salas de Aula, escada leste');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'escada', 'Escada do Bloco de Salas de Aula (leste)', 'Escada desenhada no corredor do bloco.', NULL, NULL, 'nao_verificado'
FROM locais l WHERE l.nome = 'Bloco de Salas de Aula, escada leste'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Escada do Bloco de Salas de Aula (leste)');

-- esc_lab_1
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Laboratórios com dois pavimentos, escada oeste', 'bloco', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 335, 1035 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Laboratórios com dois pavimentos, escada oeste');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'escada', 'Escada do Bloco de Laboratórios (oeste)', 'Escada desenhada para o segundo pavimento. A planta baixa só mostra o térreo.', NULL, NULL, 'nao_verificado'
FROM locais l WHERE l.nome = 'Laboratórios com dois pavimentos, escada oeste'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Escada do Bloco de Laboratórios (oeste)');

-- esc_lab_2
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Laboratórios com dois pavimentos, escada leste', 'bloco', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 585, 1035 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Laboratórios com dois pavimentos, escada leste');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'escada', 'Escada do Bloco de Laboratórios (leste)', 'Escada desenhada para o segundo pavimento. A planta baixa só mostra o térreo.', NULL, NULL, 'nao_verificado'
FROM locais l WHERE l.nome = 'Laboratórios com dois pavimentos, escada leste'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Escada do Bloco de Laboratórios (leste)');

-- esc_bib
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Biblioteca, lado leste', 'bloco', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 1215, 830 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Biblioteca, lado leste');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'escada', 'Degraus junto à Biblioteca', 'Degraus ou escada desenhados no lado leste. Posição aproximada.', NULL, NULL, 'nao_verificado'
FROM locais l WHERE l.nome = 'Biblioteca, lado leste'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Degraus junto à Biblioteca');

-- esc_aud
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Auditório, canto sudoeste', 'bloco', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 845, 1290 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Auditório, canto sudoeste');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'escada', 'Degraus do Auditório', 'Pequena escada desenhada no canto sudoeste do Auditório.', NULL, NULL, 'nao_verificado'
FROM locais l WHERE l.nome = 'Auditório, canto sudoeste'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Degraus do Auditório');

-- desnivel_adm
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Acesso de pedestres 01', 'area_externa', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 1095, 318 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Acesso de pedestres 01');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'atencao', 'Desnível de 0,30 m no acesso ao Bloco Administrativo', 'Nota da planta de paisagismo: existe um desnível de 0,30 m e o projeto prevê dois degraus neste acesso. Quem usa cadeira de rodas deve procurar a rampa do bloco.', '{"_mapa":{"alerta":"Confirmar em campo se os degraus já foram construídos e se há rampa ao lado."}}', NULL, 'nao_verificado'
FROM locais l WHERE l.nome = 'Acesso de pedestres 01'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Desnível de 0,30 m no acesso ao Bloco Administrativo');

-- areia_1
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Entre Salas de Aula e Convívio', 'area_externa', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 283, 664 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Entre Salas de Aula e Convívio');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'piso_areia', 'Área de circulação em areia compactada (1)', 'A legenda da planta indica piso em areia compactada. Pode ser difícil para cadeira de rodas, andador ou muleta, principalmente depois da chuva.', '{"_mapa":{"area":[228,626,110,76]}}', 'Areia compactada', 'nao_verificado'
FROM locais l WHERE l.nome = 'Entre Salas de Aula e Convívio'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Área de circulação em areia compactada (1)');

-- areia_2
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Ao sul do Espaço de Convívio', 'area_externa', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 300, 928 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Ao sul do Espaço de Convívio');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'piso_areia', 'Área de circulação em areia compactada (2)', 'A legenda da planta indica piso em areia compactada. Pode ser difícil para cadeira de rodas, andador ou muleta.', '{"_mapa":{"area":[255,903,90,50]}}', 'Areia compactada', 'nao_verificado'
FROM locais l WHERE l.nome = 'Ao sul do Espaço de Convívio'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Área de circulação em areia compactada (2)');

-- areia_3
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Ao sul do Bloco de Sanitários', 'area_externa', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 572, 921 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Ao sul do Bloco de Sanitários');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'piso_areia', 'Área de circulação em areia compactada (3)', 'A legenda da planta indica piso em areia compactada, logo ao lado do Bloco de Sanitários.', '{"_mapa":{"area":[505,900,135,42]}}', 'Areia compactada', 'nao_verificado'
FROM locais l WHERE l.nome = 'Ao sul do Bloco de Sanitários'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Área de circulação em areia compactada (3)');

-- areia_4
INSERT INTO locais (nome, tipo, bloco, descricao, pos_x, pos_y)
SELECT 'Entre a Biblioteca e o Auditório', 'area_externa', NULL, 'Ponto lido da planta do campus, ainda não verificado em campo.', 980, 1021 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = 'Entre a Biblioteca e o Auditório');

INSERT INTO recursos (local_id, categoria, nome, descricao, medidas, piso, status_oficial)
SELECT l.id, 'piso_areia', 'Área de circulação em areia compactada (4)', 'Faixa larga em areia compactada entre a Biblioteca e o Auditório. Prefira a passarela coberta lateral.', '{"_mapa":{"area":[800,990,360,62]}}', 'Areia compactada', 'nao_verificado'
FROM locais l WHERE l.nome = 'Entre a Biblioteca e o Auditório'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = 'Área de circulação em areia compactada (4)');

