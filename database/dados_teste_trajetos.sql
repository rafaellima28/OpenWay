-- OpenWay: DADOS DE TESTE dos trajetos. NÃO são dados do campus: tudo começa com "[TESTE]".
-- Depois, rode database/seed_limpar.sql (ele já apaga tudo que começa com "[TESTE]").
SET NAMES utf8mb4;
USE openway;

INSERT INTO locais (nome, tipo)
SELECT '[TESTE] Origem do trajeto', 'area_externa' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = '[TESTE] Origem do trajeto');

INSERT INTO locais (nome, tipo, bloco, andar)
SELECT '[TESTE] Destino do trajeto', 'sala', '[TESTE]', 'Térreo' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = '[TESTE] Destino do trajeto');

SET @origem  = (SELECT id FROM locais WHERE nome = '[TESTE] Origem do trajeto' LIMIT 1);
SET @destino = (SELECT id FROM locais WHERE nome = '[TESTE] Destino do trajeto' LIMIT 1);

-- Um recurso para cada situação: funcionando, com problema e interditado
INSERT INTO recursos (local_id, categoria, nome, status_oficial, verificado_em)
SELECT @origem, 'rampa', '[TESTE] Rampa do trajeto', 'funcionando', NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM recursos WHERE nome = '[TESTE] Rampa do trajeto');

INSERT INTO recursos (local_id, categoria, nome, status_oficial, verificado_em)
SELECT @destino, 'porta_larga', '[TESTE] Porta com problema', 'com_problema', NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM recursos WHERE nome = '[TESTE] Porta com problema');

INSERT INTO recursos (local_id, categoria, nome, status_oficial, verificado_em)
SELECT @destino, 'banheiro', '[TESTE] Banheiro interditado', 'interditado', NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM recursos WHERE nome = '[TESTE] Banheiro interditado');

SET @rampa    = (SELECT id FROM recursos WHERE nome = '[TESTE] Rampa do trajeto' LIMIT 1);
SET @porta    = (SELECT id FROM recursos WHERE nome = '[TESTE] Porta com problema' LIMIT 1);
SET @banheiro = (SELECT id FROM recursos WHERE nome = '[TESTE] Banheiro interditado' LIMIT 1);

-- Trajeto 1: caminho livre (selo verde)
INSERT INTO trajetos (titulo, origem_local_id, destino_local_id, resumo, verificado_em, verificado_por)
SELECT '[TESTE] Trajeto livre', @origem, @destino, 'Dados de teste, apagar depois.', CURDATE(), 'Equipe de teste' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM trajetos WHERE titulo = '[TESTE] Trajeto livre');
SET @t1 = (SELECT id FROM trajetos WHERE titulo = '[TESTE] Trajeto livre' LIMIT 1);
INSERT INTO trajeto_passos (trajeto_id, ordem, texto, recurso_id)
SELECT @t1, 1, '[TESTE] Passo único: texto de exemplo.', @rampa FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM trajeto_passos WHERE trajeto_id = @t1 AND ordem = 1);

-- Trajeto 2: atenção (selo amarelo)
INSERT INTO trajetos (titulo, origem_local_id, destino_local_id, resumo, verificado_em, verificado_por)
SELECT '[TESTE] Trajeto com atenção', @origem, @destino, 'Dados de teste, apagar depois.', CURDATE(), 'Equipe de teste' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM trajetos WHERE titulo = '[TESTE] Trajeto com atenção');
SET @t2 = (SELECT id FROM trajetos WHERE titulo = '[TESTE] Trajeto com atenção' LIMIT 1);
INSERT INTO trajeto_passos (trajeto_id, ordem, texto, recurso_id)
SELECT @t2, 1, '[TESTE] Passo 1: texto de exemplo.', @rampa FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM trajeto_passos WHERE trajeto_id = @t2 AND ordem = 1);
INSERT INTO trajeto_passos (trajeto_id, ordem, texto, aviso, recurso_id)
SELECT @t2, 2, '[TESTE] Passo 2: texto de exemplo.', '[TESTE] aviso de barreira', @porta FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM trajeto_passos WHERE trajeto_id = @t2 AND ordem = 2);

-- Trajeto 3: interditado (selo vermelho)
INSERT INTO trajetos (titulo, origem_local_id, destino_local_id, resumo, verificado_em, verificado_por)
SELECT '[TESTE] Trajeto interditado', @origem, @destino, 'Dados de teste, apagar depois.', CURDATE(), 'Equipe de teste' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM trajetos WHERE titulo = '[TESTE] Trajeto interditado');
SET @t3 = (SELECT id FROM trajetos WHERE titulo = '[TESTE] Trajeto interditado' LIMIT 1);
INSERT INTO trajeto_passos (trajeto_id, ordem, texto, recurso_id)
SELECT @t3, 1, '[TESTE] Passo 1: texto de exemplo.', @rampa FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM trajeto_passos WHERE trajeto_id = @t3 AND ordem = 1);
INSERT INTO trajeto_passos (trajeto_id, ordem, texto, aviso, recurso_id)
SELECT @t3, 2, '[TESTE] Passo 2: texto de exemplo.', '[TESTE] aviso de barreira', @banheiro FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM trajeto_passos WHERE trajeto_id = @t3 AND ordem = 2);

-- Trajeto 4: verificação antiga (selo cinza): nunca verificado
INSERT INTO trajetos (titulo, origem_local_id, destino_local_id, resumo)
SELECT '[TESTE] Trajeto não verificado', @origem, @destino, 'Dados de teste, apagar depois.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM trajetos WHERE titulo = '[TESTE] Trajeto não verificado');
SET @t4 = (SELECT id FROM trajetos WHERE titulo = '[TESTE] Trajeto não verificado' LIMIT 1);
INSERT INTO trajeto_passos (trajeto_id, ordem, texto, recurso_id)
SELECT @t4, 1, '[TESTE] Passo único: texto de exemplo.', @rampa FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM trajeto_passos WHERE trajeto_id = @t4 AND ordem = 1);