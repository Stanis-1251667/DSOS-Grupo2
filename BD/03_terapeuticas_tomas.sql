-- 03 · Terapêuticas, horários e tomas (Elemento 3)
-- Corre depois do 02_utentes_medicamentos.sql. Pode correr várias vezes sem erros.

USE dsos_terapeuticas;

CREATE TABLE IF NOT EXISTS terapeutica (
    id_terapeutica      INT AUTO_INCREMENT PRIMARY KEY,
    id_utente           INT           NOT NULL,
    id_medicamento      INT           NOT NULL,
    id_utilizador       INT           NOT NULL,                  -- técnico que a criou
    quantidade          DECIMAL(8, 2) NOT NULL,                  -- por toma, na unidade da forma do medicamento
    tipo                ENUM ('FIXA', 'SOS') NOT NULL,
    data_inicio         DATE          NOT NULL,
    data_fim            DATE          NULL,                      -- vazio numa terapêutica contínua
    max_tomas_dia       TINYINT       NULL,                      -- só em SOS
    intervalo_min_horas TINYINT       NULL,                      -- só em SOS
    estado              ENUM ('ATIVA', 'SUSPENSA', 'TERMINADA') NOT NULL DEFAULT 'ATIVA',
    motivo_estado       VARCHAR(200),
    observacoes         VARCHAR(500),
    data_criacao        DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_terapeutica_utente FOREIGN KEY (id_utente) REFERENCES utente (id_utente),
    CONSTRAINT fk_terapeutica_medicamento FOREIGN KEY (id_medicamento) REFERENCES medicamento (id_medicamento),
    CONSTRAINT fk_terapeutica_utilizador FOREIGN KEY (id_utilizador) REFERENCES utilizador (id_utilizador),
    CONSTRAINT ck_terapeutica_quantidade CHECK (quantidade > 0),
    CONSTRAINT ck_terapeutica_datas CHECK (data_fim >= data_inicio),
    -- os limites são obrigatórios em SOS e ficam vazios numa FIXA
    CONSTRAINT ck_terapeutica_sos CHECK (
        (tipo = 'FIXA' AND max_tomas_dia IS NULL AND intervalo_min_horas IS NULL) OR
        (tipo = 'SOS' AND max_tomas_dia IS NOT NULL AND intervalo_min_horas IS NOT NULL)
    ),
    CONSTRAINT ck_terapeutica_limites CHECK (max_tomas_dia > 0 AND intervalo_min_horas >= 0)
) ENGINE = InnoDB;

-- Uma linha por cada dia da semana e hora. Uma toma diária às 08:00 são sete linhas.
CREATE TABLE IF NOT EXISTS horario_toma (
    id_horario     INT AUTO_INCREMENT PRIMARY KEY,
    id_terapeutica INT     NOT NULL,
    dia_semana     TINYINT NOT NULL,                             -- 1 (segunda) a 7 (domingo), como o date('N') do PHP
    hora           TIME    NOT NULL,
    CONSTRAINT uq_horario UNIQUE (id_terapeutica, dia_semana, hora),
    CONSTRAINT fk_horario_terapeutica FOREIGN KEY (id_terapeutica) REFERENCES terapeutica (id_terapeutica),
    CONSTRAINT ck_horario_dia CHECK (dia_semana BETWEEN 1 AND 7)
) ENGINE = InnoDB;

-- Só guarda as tomas registadas. As pendentes calculam-se a partir dos horários.
CREATE TABLE IF NOT EXISTS toma (
    id_toma                 INT AUTO_INCREMENT PRIMARY KEY,
    id_terapeutica          INT           NOT NULL,
    id_utilizador_registo   INT           NOT NULL,
    id_utilizador_validacao INT           NULL,                  -- vazio até ser validada
    data_hora_prevista      DATETIME      NOT NULL,              -- numa SOS é igual à hora real
    data_hora_real          DATETIME      NOT NULL,
    quantidade              DECIMAL(8, 2) NOT NULL,
    estado                  ENUM ('ADMINISTRADA', 'NAO_ADMINISTRADA') NOT NULL,
    sos                     BOOLEAN       NOT NULL DEFAULT FALSE,
    -- não administrada: RECUSOU, AUSENTE, VOMITOU, DOSE_PERDIDA, INDICACAO_CLINICA ou OUTRO; SOS: texto livre
    motivo                  VARCHAR(100),
    observacoes             VARCHAR(500),
    validada                BOOLEAN       NOT NULL DEFAULT FALSE,
    data_hora_validacao     DATETIME      NULL,
    CONSTRAINT uq_toma UNIQUE (id_terapeutica, data_hora_prevista),
    CONSTRAINT fk_toma_terapeutica FOREIGN KEY (id_terapeutica) REFERENCES terapeutica (id_terapeutica),
    CONSTRAINT fk_toma_utilizador_registo FOREIGN KEY (id_utilizador_registo) REFERENCES utilizador (id_utilizador),
    CONSTRAINT fk_toma_utilizador_validacao FOREIGN KEY (id_utilizador_validacao) REFERENCES utilizador (id_utilizador),
    CONSTRAINT ck_toma_quantidade CHECK (quantidade > 0),
    CONSTRAINT ck_toma_motivo CHECK (estado = 'ADMINISTRADA' OR motivo IS NOT NULL),
    CONSTRAINT ck_toma_validacao CHECK (
        validada = FALSE OR (id_utilizador_validacao IS NOT NULL AND data_hora_validacao IS NOT NULL)
    )
) ENGINE = InnoDB;
