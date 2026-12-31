-- 01 · Lares e utilizadores (Elemento 1)
-- Corre depois do 00_criar_base_de_dados.sql. Pode correr várias vezes sem erros.
--
-- Perfis:
--   ADMIN_GERAL  privilégios totais, cria lares e administradores de lar; não pertence a nenhum lar
--   ADMIN_LAR    administra um lar: insere utentes, técnicos e medicamentos
--   TECNICO      cria e administra as terapêuticas e consulta os stocks do seu lar
--
-- As tabelas dos outros elementos ligam-se a estas por id_lar e id_utilizador
-- (ex.: utente.id_lar, terapeutica.id_utilizador).

USE dsos_terapeuticas;

CREATE TABLE IF NOT EXISTS lar (
    id_lar        INT AUTO_INCREMENT PRIMARY KEY,
    nome          VARCHAR(100) NOT NULL,
    morada        VARCHAR(200) NOT NULL,
    codigo_postal CHAR(8)      NOT NULL,
    localidade    VARCHAR(60)  NOT NULL,
    telefone      VARCHAR(15),
    email         VARCHAR(100),
    ativo         BOOLEAN      NOT NULL DEFAULT TRUE,
    criado_em     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_lar_nome UNIQUE (nome),
    CONSTRAINT ck_lar_codigo_postal CHECK (codigo_postal REGEXP '^[0-9]{4}-[0-9]{3}$')
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS utilizador (
    id_utilizador   INT AUTO_INCREMENT PRIMARY KEY,
    id_lar          INT          NULL,
    nome            VARCHAR(100) NOT NULL,
    nome_utilizador VARCHAR(50)  NOT NULL,
    email           VARCHAR(100),
    password_hash   VARCHAR(255) NOT NULL,          -- password_hash() do PHP (bcrypt)
    perfil          ENUM ('ADMIN_GERAL', 'ADMIN_LAR', 'TECNICO') NOT NULL,
    ativo           BOOLEAN      NOT NULL DEFAULT TRUE,
    mudar_password  BOOLEAN      NOT NULL DEFAULT TRUE, -- obriga a escolher uma palavra-passe nova no próximo login
    ultimo_login    DATETIME     NULL,
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_utilizador_nome_utilizador UNIQUE (nome_utilizador),
    CONSTRAINT fk_utilizador_lar FOREIGN KEY (id_lar) REFERENCES lar (id_lar),
    -- o administrador geral não tem lar; os outros perfis têm sempre
    CONSTRAINT ck_utilizador_lar_perfil CHECK (
        (perfil = 'ADMIN_GERAL' AND id_lar IS NULL) OR
        (perfil <> 'ADMIN_GERAL' AND id_lar IS NOT NULL)
    )
) ENGINE = InnoDB;

-- Conta inicial do administrador geral: utilizador "admin", palavra-passe "admin".
-- A palavra-passe é pedida de novo no primeiro login (mudar_password = TRUE).
INSERT INTO utilizador (nome, nome_utilizador, password_hash, perfil, mudar_password)
SELECT 'Administrador geral', 'admin',
       '$2y$10$cshpbFkWaDEF1OJZsGCeTugP31BNixMoDD51EYg3YenxNX7DA2Oz6',
       'ADMIN_GERAL', TRUE
FROM DUAL -- o MySQL 5.7 do MAMP não aceita WHERE sem FROM
WHERE NOT EXISTS (SELECT 1 FROM utilizador WHERE nome_utilizador = 'admin');
