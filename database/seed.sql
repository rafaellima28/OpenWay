-- OpenWay: dados de TESTE (não são dados reais do campus)
-- Importe DEPOIS do schema.sql:  mysql -u root < database/seed.sql
--
-- * Tudo aqui começa com "[TESTE]" e não traz medidas, pisos nem fotos (nada foi inventado).
-- * Pode ser importado várias vezes: o que já existe não é duplicado.
-- * Para tirar tudo: importe database/seed_limpar.sql.
-- * Os dados reais virão do levantamento de campo (seed definitivo).
-- * Não cria administrador: use  php scripts/criar_admin.php

USE openway;
SET NAMES utf8mb4;

-- ---------------------------------------------------------------
-- Locais
-- ---------------------------------------------------------------
INSERT INTO locais (nome, tipo, bloco, andar, descricao)
SELECT '[TESTE] Bloco A', 'bloco', 'A', NULL, 'Local de teste.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = '[TESTE] Bloco A');

INSERT INTO locais (nome, tipo, bloco, andar, descricao)
SELECT '[TESTE] Sala A101', 'sala', 'A', '1', 'Local de teste.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = '[TESTE] Sala A101');

INSERT INTO locais (nome, tipo, bloco, andar, descricao)
SELECT '[TESTE] Bloco B', 'bloco', 'B', NULL, 'Local de teste.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = '[TESTE] Bloco B');

INSERT INTO locais (nome, tipo, bloco, andar, descricao)
SELECT '[TESTE] Portaria principal', 'portaria', NULL, NULL, 'Local de teste.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = '[TESTE] Portaria principal');

INSERT INTO locais (nome, tipo, bloco, andar, descricao)
SELECT '[TESTE] Pátio central', 'area_externa', NULL, NULL, 'Local de teste.' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM locais WHERE nome = '[TESTE] Pátio central');

-- ---------------------------------------------------------------
-- Recursos (um por categoria; status variados para ver os selos na busca)
-- ---------------------------------------------------------------
INSERT INTO recursos (local_id, categoria, nome, descricao, status_oficial, verificado_em)
SELECT l.id, 'bebedouro', '[TESTE] Bebedouro do Bloco A', 'Recurso de teste.', 'com_problema', NOW() - INTERVAL 2 DAY FROM locais l
WHERE l.nome = '[TESTE] Bloco A'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = '[TESTE] Elevador do Bloco A');

INSERT INTO recursos (local_id, categoria, nome, descricao, status_oficial, verificado_em)
SELECT l.id, 'rampa', '[TESTE] Rampa de acesso ao Bloco A', 'Recurso de teste.', 'funcionando', NOW() - INTERVAL 5 DAY FROM locais l
WHERE l.nome = '[TESTE] Bloco A'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = '[TESTE] Rampa de acesso ao Bloco A');

INSERT INTO recursos (local_id, categoria, nome, descricao, status_oficial, verificado_em)
SELECT l.id, 'porta_larga', '[TESTE] Porta da Sala A101', 'Recurso de teste.', 'funcionando', NOW() - INTERVAL 5 DAY FROM locais l
WHERE l.nome = '[TESTE] Sala A101'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = '[TESTE] Porta da Sala A101');

INSERT INTO recursos (local_id, categoria, nome, descricao, status_oficial, verificado_em)
SELECT l.id, 'banheiro', '[TESTE] Banheiro acessível do Bloco B', 'Recurso de teste.', 'nao_verificado', NULL FROM locais l
WHERE l.nome = '[TESTE] Bloco B'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = '[TESTE] Banheiro acessível do Bloco B');

INSERT INTO recursos (local_id, categoria, nome, descricao, status_oficial, verificado_em)
SELECT l.id, 'entrada', '[TESTE] Entrada acessível da portaria', 'Recurso de teste.', 'funcionando', NOW() - INTERVAL 1 DAY FROM locais l
WHERE l.nome = '[TESTE] Portaria principal'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = '[TESTE] Entrada acessível da portaria');

INSERT INTO recursos (local_id, categoria, nome, descricao, status_oficial, verificado_em)
SELECT l.id, 'vaga_pcd', '[TESTE] Vaga PCD da portaria', 'Recurso de teste.', 'interditado', NOW() - INTERVAL 3 DAY FROM locais l
WHERE l.nome = '[TESTE] Portaria principal'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = '[TESTE] Vaga PCD da portaria');

INSERT INTO recursos (local_id, categoria, nome, descricao, status_oficial, verificado_em)
SELECT l.id, 'bebedouro', '[TESTE] Bebedouro do pátio', 'Recurso de teste.', 'nao_verificado', NULL FROM locais l
WHERE l.nome = '[TESTE] Pátio central'
  AND NOT EXISTS (SELECT 1 FROM recursos r WHERE r.local_id = l.id AND r.nome = '[TESTE] Bebedouro do pátio');

-- ---------------------------------------------------------------
-- Ocorrências (avisos de problema) para a "Atividade recente" da home
-- ---------------------------------------------------------------
INSERT INTO ocorrencias (recurso_id, tipo_problema, descricao)
SELECT r.id, 'quebrado', '[TESTE] Aviso anônimo de exemplo.' FROM recursos r
WHERE r.nome = '[TESTE] Elevador do Bloco A'
  AND NOT EXISTS (SELECT 1 FROM ocorrencias WHERE recurso_id = r.id AND descricao = '[TESTE] Aviso anônimo de exemplo.');

INSERT INTO ocorrencias (recurso_id, tipo_problema, descricao)
SELECT r.id, 'obstruido', '[TESTE] Segundo aviso de exemplo.' FROM recursos r
WHERE r.nome = '[TESTE] Vaga PCD da portaria'
  AND NOT EXISTS (SELECT 1 FROM ocorrencias WHERE recurso_id = r.id AND descricao = '[TESTE] Segundo aviso de exemplo.');

-- ---------------------------------------------------------------
-- Aviso oficial da faixa da home (vale de hoje até daqui a 30 dias)
-- ---------------------------------------------------------------
INSERT INTO avisos (titulo, texto, nivel, inicio, fim, ativo)
SELECT '[TESTE] Aviso de exemplo.', 'Este é um comunicado de teste da faixa da tela inicial.', 'informativo',
       CURDATE(), CURDATE() + INTERVAL 30 DAY, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM avisos WHERE titulo = '[TESTE] Aviso de exemplo.');

-- ---------------------------------------------------------------
-- Trajeto de exemplo com 3 passos (o passo 2 aponta para a rampa)
-- ---------------------------------------------------------------
INSERT INTO trajetos (titulo, origem_local_id, destino_local_id, resumo)
SELECT '[TESTE] Portaria até o Bloco A', o.id, d.id, 'Trajeto de teste, não descreve o campus real.'
FROM locais o JOIN locais d ON d.nome = '[TESTE] Bloco A'
WHERE o.nome = '[TESTE] Portaria principal'
  AND NOT EXISTS (SELECT 1 FROM trajetos WHERE titulo = '[TESTE] Portaria até o Bloco A');

INSERT INTO trajeto_passos (trajeto_id, ordem, texto, recurso_id)
SELECT t.id, 1, '[TESTE] Passo 1 de exemplo.', NULL FROM trajetos t
WHERE t.titulo = '[TESTE] Portaria até o Bloco A'
  AND NOT EXISTS (SELECT 1 FROM trajeto_passos WHERE trajeto_id = t.id AND ordem = 1);

INSERT INTO trajeto_passos (trajeto_id, ordem, texto, recurso_id)
SELECT t.id, 2, '[TESTE] Passo 2 de exemplo, com uma rampa.', r.id FROM trajetos t
JOIN recursos r ON r.nome = '[TESTE] Rampa de acesso ao Bloco A'
WHERE t.titulo = '[TESTE] Portaria até o Bloco A'
  AND NOT EXISTS (SELECT 1 FROM trajeto_passos WHERE trajeto_id = t.id AND ordem = 2);

INSERT INTO trajeto_passos (trajeto_id, ordem, texto, recurso_id)
SELECT t.id, 3, '[TESTE] Passo 3 de exemplo.', NULL FROM trajetos t
WHERE t.titulo = '[TESTE] Portaria até o Bloco A'
  AND NOT EXISTS (SELECT 1 FROM trajeto_passos WHERE trajeto_id = t.id AND ordem = 3);

-- ---------------------------------------------------------------
-- Contato de apoio: fica NÃO publicado (ativo = 0) até confirmar com o campus
-- ---------------------------------------------------------------
INSERT INTO contatos_apoio (nome, funcao, ordem, ativo)
SELECT '[TESTE] Contato de exemplo', 'Apoio de teste', 1, 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM contatos_apoio WHERE nome = '[TESTE] Contato de exemplo');