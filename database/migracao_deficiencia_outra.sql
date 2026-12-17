-- Execute uma única vez no banco openway, após as migrações do perfil.
ALTER TABLE usuarios
    ADD COLUMN deficiencia_outra VARCHAR(160) NULL AFTER deficiencia;
