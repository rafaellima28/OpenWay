-- OpenWay: remove os dados de TESTE criados por database/seed.sql
-- Só apaga linhas cujo nome/título começa com "[TESTE]". Dados reais não são tocados.
-- Se alguém avisou um problema sobre um recurso de teste, esse aviso também é apagado.

USE openway;

DELETE FROM ocorrencias       WHERE recurso_id IN (SELECT id FROM recursos WHERE nome LIKE '[TESTE]%');
DELETE FROM recurso_historico WHERE recurso_id IN (SELECT id FROM recursos WHERE nome LIKE '[TESTE]%');
DELETE FROM trajetos          WHERE titulo LIKE '[TESTE]%';   -- os passos saem junto (CASCADE)
DELETE FROM recursos          WHERE nome   LIKE '[TESTE]%';
DELETE FROM locais            WHERE nome   LIKE '[TESTE]%';
DELETE FROM avisos            WHERE titulo LIKE '[TESTE]%';
DELETE FROM contatos_apoio    WHERE nome   LIKE '[TESTE]%';