-- OpenWay: schema do banco de dados (revisão de 13 de dezembro de 2026)
-- Banco único: openway | 11 tabelas | utf8mb4
-- Pode ser importado num banco novo OU no banco openway que já existe:
--   * as tabelas usam IF NOT EXISTS, então importar de novo não dá erro;
--   * se a tabela "ocorrencias" já existia sem usuario_id, a coluna é adicionada (passo 12);
--   * se existir a tabela antiga "feedbacks", ela é renomeada para
--     "feedbacks_legado" automaticamente (passo 0 abaixo).
-- Os tipos e as chaves ainda precisam ser confirmados.

CREATE DATABASE IF NOT EXISTS openway
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE openway;

-- ---------------------------------------------------------------
-- 0. Migração: arquiva a tabela antiga "feedbacks" (rota, nota, estrelas)
--    Só renomeia se ela existir e se "feedbacks_legado" ainda não existir.
-- ---------------------------------------------------------------
SET @renomear = (
    SELECT IF(
        EXISTS (SELECT 1 FROM information_schema.tables
                WHERE table_schema = DATABASE() AND table_name = 'feedbacks')
        AND NOT EXISTS (SELECT 1 FROM information_schema.tables
                WHERE table_schema = DATABASE() AND table_name = 'feedbacks_legado'),
        'RENAME TABLE feedbacks TO feedbacks_legado',
        'SELECT 1'
    )
);
PREPARE passo_migracao FROM @renomear;
EXECUTE passo_migracao;
DEALLOCATE PREPARE passo_migracao;

-- ---------------------------------------------------------------
-- 1. administradores: quem entra no painel de gestão
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS administradores (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(120) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    senha_hash  VARCHAR(255) NOT NULL,          -- password_hash(); nunca a senha
    ativo       TINYINT(1)   NOT NULL DEFAULT 1, -- 1 = pode entrar
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_administradores_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 1.1 usuarios: pessoas que criam conta no app (cadastro em 3 passos)
--     O login é feito pelo e-mail. A senha nunca é guardada: só o hash.
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios (
    id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome              VARCHAR(120) NOT NULL,                -- passo 1
    email             VARCHAR(150) NOT NULL,                -- passo 1; também é o login
    senha_hash        VARCHAR(255) NOT NULL,                -- passo 1; password_hash()
    vinculo_ifpe      TINYINT(1)   NOT NULL DEFAULT 0,      -- passo 2: 1 = tem vínculo com o IFPE, 0 = público geral
    deficiencia       JSON         NULL,                    -- passo 3: lista, ex.: ["fisica_motora"]. Opcional e SENSÍVEL (LGPD)
    ativo             TINYINT(1)   NOT NULL DEFAULT 1,      -- 1 = pode entrar
    ultimo_acesso_em  DATETIME     NULL,
    created_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 2. locais: blocos, salas, áreas externas e portarias
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS locais (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(150) NOT NULL,
    tipo        VARCHAR(50)  NOT NULL,           -- minúsculo, sem acento: bloco, sala, area_externa, portaria (a busca filtra por 'bloco' e 'sala')
    bloco       VARCHAR(50)  NULL,
    andar       VARCHAR(20)  NULL,
    descricao   TEXT         NULL,
    -- Posição na planta. Pode virar latitude/longitude (pendência 1).
    pos_x       DECIMAL(10,6) NULL,
    pos_y       DECIMAL(10,6) NULL,
    ativo       TINYINT(1)   NOT NULL DEFAULT 1, -- 1 = visível, 0 = escondido
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_locais_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 3. recursos: rampa, elevador, banheiro acessível, vaga PCD etc.
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS recursos (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    local_id        INT UNSIGNED NOT NULL,
    categoria       VARCHAR(50)  NOT NULL,       -- chave de config/categorias.php (validada no PHP)
    nome            VARCHAR(150) NOT NULL,
    descricao       TEXT         NULL,
    medidas         JSON         NULL,           -- largura da porta, inclinação, desnível, altura...
    piso            VARCHAR(80)  NULL,
    foto            VARCHAR(40)  NULL,           -- só o nome do arquivo (32 hex + extensão)
    status_oficial  ENUM('funcionando','com_problema','interditado','nao_verificado')
                    NOT NULL DEFAULT 'nao_verificado',
    verificado_em   DATETIME     NULL,           -- sem ela, aparece como "não verificado"
    verificado_por  INT UNSIGNED NULL,           -- administrador que verificou
    ativo           TINYINT(1)   NOT NULL DEFAULT 1,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_recursos_local (local_id),
    KEY idx_recursos_categoria (categoria),
    KEY idx_recursos_status_oficial (status_oficial),
    CONSTRAINT fk_recursos_local
        FOREIGN KEY (local_id) REFERENCES locais (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_recursos_verificado_por
        FOREIGN KEY (verificado_por) REFERENCES administradores (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 4. recurso_historico: cada mudança de status oficial (só inserções)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS recurso_historico (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    recurso_id       INT UNSIGNED NOT NULL,
    status_anterior  ENUM('funcionando','com_problema','interditado','nao_verificado') NULL,
    status_novo      ENUM('funcionando','com_problema','interditado','nao_verificado') NOT NULL,
    motivo           VARCHAR(255) NULL,
    admin_id         INT UNSIGNED NOT NULL,
    created_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_historico_recurso (recurso_id),
    KEY idx_historico_created_at (created_at),
    CONSTRAINT fk_historico_recurso
        FOREIGN KEY (recurso_id) REFERENCES recursos (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_historico_admin
        FOREIGN KEY (admin_id) REFERENCES administradores (id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 5. ocorrencias: problemas avisados pelas pessoas
--    usuario_id fica vazio quando a pessoa avisa sem estar logada
--    (substitui a tabela feedbacks)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS ocorrencias (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    recurso_id     INT UNSIGNED NOT NULL,
    tipo_problema  VARCHAR(50)  NOT NULL,        -- chave de uma lista fixa (config/problemas.php), validada no PHP
    descricao      VARCHAR(500) NULL,
    foto           VARCHAR(40)  NULL,            -- opcional; área acessível só pela gestão
    status         ENUM('aberta','em_analise','resolvida','descartada')
                   NOT NULL DEFAULT 'aberta',
    resolvida_em   DATETIME     NULL,
    admin_id       INT UNSIGNED NULL,            -- vazio até alguém tratar
    usuario_id     INT UNSIGNED NULL,            -- quem avisou (vazio = aviso anônimo)
    created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_ocorrencias_recurso_id (recurso_id),
    KEY idx_ocorrencias_status (status),
    KEY idx_ocorrencias_created_at (created_at),
    KEY idx_ocorrencias_usuario_id (usuario_id),
    CONSTRAINT fk_ocorrencias_recurso
        FOREIGN KEY (recurso_id) REFERENCES recursos (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_ocorrencias_admin
        FOREIGN KEY (admin_id) REFERENCES administradores (id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_ocorrencias_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 6. confirmacoes: botão "ainda está assim?"
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS confirmacoes (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    ocorrencia_id  INT UNSIGNED NOT NULL,
    tipo           ENUM('persiste','resolvido') NOT NULL,
    token_hash     CHAR(64)     NOT NULL,        -- hash anônimo (ex.: SHA-256 em hexadecimal)
    created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_confirmacoes_ocorrencia_token (ocorrencia_id, token_hash),
    KEY idx_confirmacoes_created_at (created_at),
    CONSTRAINT fk_confirmacoes_ocorrencia
        FOREIGN KEY (ocorrencia_id) REFERENCES ocorrencias (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 7. avisos: faixa de comunicados na tela inicial
--    (exibir ativo = 1 e CURDATE() entre inicio e fim)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS avisos (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    titulo      VARCHAR(150) NOT NULL,
    texto       TEXT         NOT NULL,
    nivel       ENUM('informativo','urgente') NOT NULL DEFAULT 'informativo',
    inicio      DATE         NOT NULL,
    fim         DATE         NOT NULL,
    ativo       TINYINT(1)   NOT NULL DEFAULT 0, -- 1 = publicado
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_avisos_ativo_periodo (ativo, inicio, fim)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 8. trajetos: trajetos acessíveis escritos pela equipe
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS trajetos (
    id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    titulo            VARCHAR(150) NOT NULL,
    origem_local_id   INT UNSIGNED NOT NULL,
    destino_local_id  INT UNSIGNED NOT NULL,
    resumo            VARCHAR(255) NULL,
    verificado_em     DATE         NULL,            -- sem ela, o trajeto aparece como "não verificado"
    verificado_por    VARCHAR(100) NULL,            -- setor ou função, não o nome da pessoa
    ativo             TINYINT(1)   NOT NULL DEFAULT 1,
    created_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_trajetos_origem (origem_local_id),
    KEY idx_trajetos_destino (destino_local_id),
    CONSTRAINT fk_trajetos_origem
        FOREIGN KEY (origem_local_id) REFERENCES locais (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_trajetos_destino
        FOREIGN KEY (destino_local_id) REFERENCES locais (id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 8.1 trajeto_passos: passos de um trajeto, em ordem
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS trajeto_passos (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    trajeto_id  INT UNSIGNED NOT NULL,
    ordem       SMALLINT UNSIGNED NOT NULL,
    texto       VARCHAR(500) NOT NULL,
    foto        VARCHAR(40)  NULL,
    foto_alt    VARCHAR(200) NULL,               -- descrição da foto, escrita pela equipe, para leitor de tela
    aviso       VARCHAR(200) NULL,               -- barreira do trecho: degrau, piso irregular, porta estreita...
    recurso_id  INT UNSIGNED NULL,               -- opcional: avisa se o recurso está parado
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_passos_trajeto_ordem (trajeto_id, ordem),
    KEY idx_passos_recurso_id (recurso_id),
    CONSTRAINT fk_passos_trajeto
        FOREIGN KEY (trajeto_id) REFERENCES trajetos (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_passos_recurso
        FOREIGN KEY (recurso_id) REFERENCES recursos (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 9. contatos_apoio: tela "Pedir ajuda"
--    Só publicar (ativo = 1) depois de confirmar com o campus.
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS contatos_apoio (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(120) NOT NULL,
    funcao      VARCHAR(120) NULL,
    telefone    VARCHAR(30)  NULL,
    whatsapp    VARCHAR(30)  NULL,
    horario     VARCHAR(120) NULL,
    ordem       SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    ativo       TINYINT(1)   NOT NULL DEFAULT 0,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 12. Migração: banco que já tinha "ocorrencias" sem usuario_id
--     (CREATE TABLE IF NOT EXISTS não altera tabelas que já existem)
-- ---------------------------------------------------------------
SET @add_coluna = (
    SELECT IF(
        EXISTS (SELECT 1 FROM information_schema.columns
                WHERE table_schema = DATABASE() AND table_name = 'ocorrencias'
                  AND column_name = 'usuario_id'),
        'SELECT 1',
        'ALTER TABLE ocorrencias
            ADD COLUMN usuario_id INT UNSIGNED NULL AFTER admin_id,
            ADD KEY idx_ocorrencias_usuario_id (usuario_id),
            ADD CONSTRAINT fk_ocorrencias_usuario
                FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
                ON DELETE SET NULL ON UPDATE CASCADE'
    )
);
PREPARE passo_usuario FROM @add_coluna;
EXECUTE passo_usuario;
DEALLOCATE PREPARE passo_usuario;


-- ---------------------------------------------------------------
-- 13. Migração: banco que já tinha "trajetos" e "trajeto_passos" sem as colunas novas
--     Cada passo só altera se a coluna ainda não existir; pode rodar mais de uma vez.
-- ---------------------------------------------------------------
SET @add = (SELECT IF(EXISTS (SELECT 1 FROM information_schema.columns
    WHERE table_schema = DATABASE() AND table_name = 'trajetos' AND column_name = 'verificado_em'),
    'SELECT 1', 'ALTER TABLE trajetos ADD COLUMN verificado_em DATE NULL AFTER resumo'));
PREPARE passo_traj1 FROM @add; EXECUTE passo_traj1; DEALLOCATE PREPARE passo_traj1;

SET @add = (SELECT IF(EXISTS (SELECT 1 FROM information_schema.columns
    WHERE table_schema = DATABASE() AND table_name = 'trajetos' AND column_name = 'verificado_por'),
    'SELECT 1', 'ALTER TABLE trajetos ADD COLUMN verificado_por VARCHAR(100) NULL AFTER verificado_em'));
PREPARE passo_traj2 FROM @add; EXECUTE passo_traj2; DEALLOCATE PREPARE passo_traj2;

SET @add = (SELECT IF(EXISTS (SELECT 1 FROM information_schema.columns
    WHERE table_schema = DATABASE() AND table_name = 'trajeto_passos' AND column_name = 'foto_alt'),
    'SELECT 1', 'ALTER TABLE trajeto_passos ADD COLUMN foto_alt VARCHAR(200) NULL AFTER foto'));
PREPARE passo_traj3 FROM @add; EXECUTE passo_traj3; DEALLOCATE PREPARE passo_traj3;

SET @add = (SELECT IF(EXISTS (SELECT 1 FROM information_schema.columns
    WHERE table_schema = DATABASE() AND table_name = 'trajeto_passos' AND column_name = 'aviso'),
    'SELECT 1', 'ALTER TABLE trajeto_passos ADD COLUMN aviso VARCHAR(200) NULL AFTER foto_alt'));
PREPARE passo_traj4 FROM @add; EXECUTE passo_traj4; DEALLOCATE PREPARE passo_traj4;
-- ---------------------------------------------------------------
-- Depois de validar tudo no projeto (nenhum código usa mais "feedbacks"):
--   DROP TABLE feedbacks_legado;
-- E remover o tables_BD.sql (banco "acessibilidade") do repositório.
