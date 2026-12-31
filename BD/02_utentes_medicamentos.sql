-- 02 · Utentes, medicamentos e importações por CSV (Elemento 2)
-- Corre depois do 01_lares_utilizadores.sql. Pode correr várias vezes sem erros.

USE dsos_terapeuticas;

CREATE TABLE IF NOT EXISTS utente (
    id_utente                    INT AUTO_INCREMENT PRIMARY KEY,
    id_lar                       INT          NOT NULL,
    nome                         VARCHAR(100) NOT NULL,
    data_nascimento              DATE         NOT NULL,
    numero_utente                CHAR(9)      NOT NULL,          -- número do SNS
    quarto                       VARCHAR(10),
    contacto_emergencia_nome     VARCHAR(100),
    contacto_emergencia_telefone CHAR(9),
    observacoes                  VARCHAR(500),
    data_entrada                 DATE         NOT NULL,
    ativo                        BOOLEAN      NOT NULL DEFAULT TRUE,
    CONSTRAINT uq_utente_numero UNIQUE (numero_utente),
    CONSTRAINT fk_utente_lar FOREIGN KEY (id_lar) REFERENCES lar (id_lar),
    CONSTRAINT ck_utente_numero CHECK (numero_utente REGEXP '^[0-9]{9}$'),
    CONSTRAINT ck_utente_telefone CHECK (contacto_emergencia_telefone REGEXP '^[0-9]{9}$'),
    CONSTRAINT ck_utente_datas CHECK (data_entrada >= data_nascimento)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS importacao_csv (
    id_importacao     INT AUTO_INCREMENT PRIMARY KEY,
    id_utilizador     INT          NOT NULL,                     -- quem importou
    data_hora         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    nome_ficheiro     VARCHAR(255) NOT NULL,
    linhas_importadas INT          NOT NULL,
    linhas_com_erro   INT          NOT NULL,                     -- todas as que não foram gravadas
    CONSTRAINT fk_importacao_utilizador FOREIGN KEY (id_utilizador) REFERENCES utilizador (id_utilizador),
    CONSTRAINT ck_importacao_linhas CHECK (linhas_importadas >= 0 AND linhas_com_erro >= 0)
) ENGINE = InnoDB;

-- Catálogo comum a todos os lares.
CREATE TABLE IF NOT EXISTS medicamento (
    id_medicamento  INT AUTO_INCREMENT PRIMARY KEY,
    id_importacao   INT          NULL,                           -- vazio se foi registado à mão
    nome            VARCHAR(100) NOT NULL,
    principio_ativo VARCHAR(150) NOT NULL,
    marca           VARCHAR(100) NOT NULL,
    dose            VARCHAR(20)  NOT NULL,                       -- número e unidade, por exemplo 500 mg
    via_toma        ENUM ('ORAL', 'INJETAVEL', 'TOPICA', 'INALATORIA', 'OUTRA') NOT NULL,
    -- unidade em que se conta nas tomas e no stock
    forma           ENUM ('COMPRIMIDO', 'CAPSULA', 'AMPOLA', 'ML', 'GOTA', 'SAQUETA', 'ADESIVO', 'OUTRA') NOT NULL,
    ativo           BOOLEAN      NOT NULL DEFAULT TRUE,
    CONSTRAINT uq_medicamento UNIQUE (nome, marca, dose, via_toma, forma),
    CONSTRAINT fk_medicamento_importacao FOREIGN KEY (id_importacao) REFERENCES importacao_csv (id_importacao)
) ENGINE = InnoDB;
