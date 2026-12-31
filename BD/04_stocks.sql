-- 04 · Stocks e movimentos de stock (Elemento 4)
-- Corre depois do 03_terapeuticas_tomas.sql. Pode correr várias vezes sem erros.

USE dsos_terapeuticas;

-- O stock é de um utente. O do lar é a soma dos stocks dos seus utentes.
CREATE TABLE IF NOT EXISTS stock (
    id_stock          INT AUTO_INCREMENT PRIMARY KEY,
    id_utente         INT            NOT NULL,
    id_medicamento    INT            NOT NULL,
    quantidade        DECIMAL(8, 2)  NOT NULL DEFAULT 0,
    quantidade_minima DECIMAL(8, 2)  NOT NULL DEFAULT 0,
    preco_unitario    DECIMAL(10, 4) NULL,                       -- o da última entrada
    data_encomenda    DATETIME       NULL,                       -- vazio se não está encomendado
    CONSTRAINT uq_stock UNIQUE (id_utente, id_medicamento),
    CONSTRAINT fk_stock_utente FOREIGN KEY (id_utente) REFERENCES utente (id_utente),
    CONSTRAINT fk_stock_medicamento FOREIGN KEY (id_medicamento) REFERENCES medicamento (id_medicamento),
    CONSTRAINT ck_stock_quantidades CHECK (quantidade >= 0 AND quantidade_minima >= 0),
    CONSTRAINT ck_stock_preco CHECK (preco_unitario >= 0)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS movimento_stock (
    id_movimento   INT AUTO_INCREMENT PRIMARY KEY,
    id_stock       INT            NOT NULL,                      -- numa urgência é o stock de quem cede
    id_toma        INT            NULL,                          -- só nas saídas
    id_utilizador  INT            NOT NULL,
    tipo           ENUM ('ENTRADA', 'SAIDA', 'ACERTO') NOT NULL,
    quantidade     DECIMAL(8, 2)  NOT NULL,                      -- num acerto é a diferença e pode ser negativa
    preco_unitario DECIMAL(10, 4) NULL,                          -- o preço nessa data, para as despesas antigas não mudarem
    data_hora      DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    motivo         VARCHAR(200),
    CONSTRAINT uq_movimento_toma UNIQUE (id_toma),               -- cada toma só desconta uma vez
    CONSTRAINT fk_movimento_stock FOREIGN KEY (id_stock) REFERENCES stock (id_stock),
    CONSTRAINT fk_movimento_toma FOREIGN KEY (id_toma) REFERENCES toma (id_toma),
    CONSTRAINT fk_movimento_utilizador FOREIGN KEY (id_utilizador) REFERENCES utilizador (id_utilizador),
    CONSTRAINT ck_movimento_toma CHECK (
        (tipo = 'SAIDA' AND id_toma IS NOT NULL) OR (tipo <> 'SAIDA' AND id_toma IS NULL)
    ),
    CONSTRAINT ck_movimento_quantidade CHECK (tipo = 'ACERTO' OR quantidade > 0),
    CONSTRAINT ck_movimento_motivo CHECK (tipo <> 'ACERTO' OR motivo IS NOT NULL),
    CONSTRAINT ck_movimento_preco CHECK (preco_unitario >= 0)
) ENGINE = InnoDB;
