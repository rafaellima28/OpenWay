
-- OpenWay: campos adicionais do perfil do usuário.
-- Execute uma única vez no banco openway,
-- após o schema.sql já existente.

ALTER TABLE usuarios
    ADD COLUMN sobrenome VARCHAR(120) NULL AFTER nome,
    ADD COLUMN preferencias_rota JSON NULL AFTER deficiencia,
    ADD COLUMN foto_perfil VARCHAR(40) NULL AFTER preferencias_rota,
    ADD COLUMN contato_emergencia_nome VARCHAR(120) NULL AFTER foto_perfil,
    ADD COLUMN contato_emergencia_telefone VARCHAR(30) NULL AFTER contato_emergencia_nome;

-- Mantém os cadastros antigos compatíveis:
-- o nome existente continua no campo nome.
