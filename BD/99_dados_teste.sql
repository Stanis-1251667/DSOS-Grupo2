-- 99 · Dados de teste, todos fictícios. É sempre o último script a correr.
-- Corre uma só vez, numa base de dados acabada de criar. Se correr outra vez dá erro e não muda nada.
--
-- As datas contam a partir do dia em que se corre: há tomas dos últimos 7 dias, as de ontem ainda estão
-- por validar e as de hoje estão pendentes.
--
-- Todas as contas deste script têm a palavra-passe teste1234:
--   helena.costa  administradora do Lar de Vila Nova de Gaia
--   ana.silva     técnica do Lar de Vila Nova de Gaia
--   rui.costa     técnico do Lar de Vila Nova de Gaia
--   sofia.reis    técnica do Lar de Vila Nova de Gaia, obrigada a mudar a palavra-passe no login
--   rui.matos     administrador do Lar de Braga
--   marta.lopes   técnica do Lar de Braga
--   pedro.nunes   técnico do Lar de Braga, com a conta desativada (não entra)
--   carla.dias    técnica do Lar de Coimbra, que está desativado (não entra)
-- A conta admin, do administrador geral, vem do 01_lares_utilizadores.sql.

USE dsos_terapeuticas;
SET NAMES utf8mb4;
START TRANSACTION;

-- Lares e contas

INSERT INTO lar (id_lar, nome, morada, codigo_postal, localidade, telefone, email, ativo) VALUES
    (1, 'Lar de Vila Nova de Gaia', 'Rua do Jardim, 120', '4400-001', 'Vila Nova de Gaia', '220000001', 'gaia@example.com', TRUE),
    (2, 'Lar de Braga', 'Avenida Central, 45', '4700-001', 'Braga', '253000002', 'braga@example.com', TRUE),
    (3, 'Lar de Coimbra', 'Rua da Alegria, 8', '3000-001', 'Coimbra', '239000003', 'coimbra@example.com', FALSE);

SET @hash = '$2y$10$yvZo79zgj2wU7OUHJKXI1.zTQzsMH9Ge6gaAwroa0KO72JZuD44eG';

INSERT INTO utilizador (id_utilizador, id_lar, nome, nome_utilizador, email, password_hash, perfil, ativo, mudar_password) VALUES
    (2, 1, 'Helena Costa', 'helena.costa', 'helena.costa@example.com', @hash, 'ADMIN_LAR', TRUE, FALSE),
    (3, 1, 'Ana Silva', 'ana.silva', 'ana.silva@example.com', @hash, 'TECNICO', TRUE, FALSE),
    (4, 1, 'Rui Costa', 'rui.costa', 'rui.costa@example.com', @hash, 'TECNICO', TRUE, FALSE),
    (5, 1, 'Sofia Reis', 'sofia.reis', NULL, @hash, 'TECNICO', TRUE, TRUE),
    (6, 2, 'Rui Matos', 'rui.matos', 'rui.matos@example.com', @hash, 'ADMIN_LAR', TRUE, FALSE),
    (7, 2, 'Marta Lopes', 'marta.lopes', 'marta.lopes@example.com', @hash, 'TECNICO', TRUE, FALSE),
    (8, 2, 'Pedro Nunes', 'pedro.nunes', NULL, @hash, 'TECNICO', FALSE, FALSE),
    (9, 3, 'Carla Dias', 'carla.dias', NULL, @hash, 'TECNICO', TRUE, FALSE);

-- Utentes (a Lurdes Meira não tem terapêuticas, por isso pode ser desativada)

INSERT INTO utente (id_utente, id_lar, nome, data_nascimento, numero_utente, quarto, contacto_emergencia_nome,
                    contacto_emergencia_telefone, observacoes, data_entrada, ativo) VALUES
    (1, 1, 'Maria Antunes', '1938-04-12', '100000001', '12', 'Paula Antunes', '910000001', 'Alérgica à penicilina.', '2023-03-06', TRUE),
    (2, 1, 'João Ferreira', '1941-09-30', '100000002', '7', 'Miguel Ferreira', '910000002', NULL, '2022-11-14', TRUE),
    (3, 1, 'Alice Rocha', '1944-01-25', '100000003', '3', 'Teresa Rocha', '220000004', NULL, '2024-05-20', TRUE),
    (4, 1, 'Carlos Pinto', '1935-07-08', '100000004', '9A', NULL, NULL, 'Dificuldade em engolir comprimidos.', '2021-08-02', TRUE),
    (5, 1, 'Joaquim Faria', '1933-02-17', '100000005', '2', NULL, NULL, NULL, '2020-05-12', FALSE),
    (6, 2, 'Maria Sousa', '1935-11-03', '100000006', '5', 'Luís Sousa', '910000006', NULL, '2021-06-21', TRUE),
    (7, 2, 'José Almeida', '1938-06-19', '100000007', '12', 'Rita Almeida', '910000007', NULL, '2022-09-15', TRUE),
    (8, 2, 'Rosa Pinto', '1942-12-01', '100000008', '9', NULL, NULL, 'Diabética.', '2023-11-04', TRUE),
    (9, 2, 'Lurdes Meira', '1947-03-28', '100000009', '7', 'Hugo Meira', '910000009', NULL, '2025-01-10', TRUE);

-- Medicamentos (três vieram de uma importação por CSV)

INSERT INTO importacao_csv (id_importacao, id_utilizador, data_hora, nome_ficheiro, linhas_importadas, linhas_com_erro) VALUES
    (1, 6, TIMESTAMP(CURDATE() - INTERVAL 20 DAY, '10:15:00'), 'medicamentos-dezembro.csv', 3, 2);

INSERT INTO medicamento (id_medicamento, id_importacao, nome, principio_ativo, marca, dose, via_toma, forma, ativo) VALUES
    (1, NULL, 'Ben-u-ron', 'Paracetamol', 'Bene Farmacêutica', '500 mg', 'ORAL', 'COMPRIMIDO', TRUE),
    (2, NULL, 'Lasix', 'Furosemida', 'Sanofi', '40 mg', 'ORAL', 'COMPRIMIDO', TRUE),
    (3, NULL, 'Risidon', 'Metformina', 'Merck', '850 mg', 'ORAL', 'COMPRIMIDO', TRUE),
    (4, NULL, 'Triatec', 'Ramipril', 'Sanofi', '5 mg', 'ORAL', 'COMPRIMIDO', TRUE),
    (5, NULL, 'Omeprazol Generis', 'Omeprazol', 'Generis', '20 mg', 'ORAL', 'CAPSULA', TRUE),
    (6, NULL, 'Lactulose Generis', 'Lactulose', 'Generis', '667 mg/ml', 'ORAL', 'ML', TRUE),
    (7, 1, 'Brufen', 'Ibuprofeno', 'Abbott', '400 mg', 'ORAL', 'COMPRIMIDO', TRUE),
    (8, 1, 'Voltaren', 'Diclofenac', 'Novartis', '25 mg/ml', 'INJETAVEL', 'AMPOLA', TRUE),
    (9, 1, 'Ventilan', 'Salbutamol', 'GlaxoSmithKline', '100 mcg', 'INALATORIA', 'OUTRA', TRUE),
    (10, NULL, 'Aspirina', 'Ácido acetilsalicílico', 'Bayer', '500 mg', 'ORAL', 'COMPRIMIDO', FALSE);

-- Terapêuticas

SET @inicio = CURDATE() - INTERVAL 7 DAY;

INSERT INTO terapeutica (id_terapeutica, id_utente, id_medicamento, id_utilizador, quantidade, tipo, data_inicio, data_fim,
                         max_tomas_dia, intervalo_min_horas, estado, motivo_estado, observacoes, data_criacao) VALUES
    (1, 1, 2, 3, 1, 'FIXA', @inicio, NULL, NULL, NULL, 'ATIVA', NULL, NULL, @inicio),
    (2, 1, 3, 3, 1, 'FIXA', @inicio, NULL, NULL, NULL, 'ATIVA', NULL, 'Dar depois das refeições.', @inicio),
    (3, 1, 1, 3, 1, 'SOS', @inicio, NULL, 3, 6, 'ATIVA', NULL, NULL, @inicio),
    (4, 2, 1, 4, 1, 'FIXA', @inicio, NULL, NULL, NULL, 'ATIVA', NULL, NULL, @inicio),
    (5, 2, 3, 4, 1, 'FIXA', @inicio, NULL, NULL, NULL, 'ATIVA', NULL, NULL, @inicio),
    (6, 3, 5, 3, 1, 'FIXA', @inicio, NULL, NULL, NULL, 'ATIVA', NULL, 'Só às segundas e quintas.', @inicio),
    (7, 3, 1, 3, 1, 'SOS', @inicio, NULL, 4, 6, 'ATIVA', NULL, NULL, @inicio),
    (8, 4, 4, 4, 0.5, 'FIXA', @inicio, NULL, NULL, NULL, 'SUSPENSA', 'Tensão arterial baixa.', NULL, @inicio),
    (9, 4, 6, 4, 15, 'FIXA', @inicio, NULL, NULL, NULL, 'ATIVA', NULL, NULL, @inicio),
    (10, 6, 1, 7, 1, 'SOS', @inicio, NULL, 4, 6, 'ATIVA', NULL, NULL, @inicio),
    (11, 7, 2, 7, 1, 'FIXA', @inicio, NULL, NULL, NULL, 'ATIVA', NULL, NULL, @inicio),
    (12, 7, 7, 7, 1, 'FIXA', CURDATE() - INTERVAL 60 DAY, CURDATE() - INTERVAL 50 DAY, NULL, NULL,
     'TERMINADA', 'Fim do tratamento.', NULL, CURDATE() - INTERVAL 60 DAY),
    (13, 8, 5, 7, 1, 'FIXA', @inicio, NULL, NULL, NULL, 'ATIVA', NULL, 'Dar em jejum.', @inicio);

-- Horários de todos os dias: junta cada hora aos sete dias da semana.
INSERT INTO horario_toma (id_terapeutica, dia_semana, hora)
SELECT horas.id_terapeutica, dias.dia, horas.hora
FROM (SELECT 1 AS id_terapeutica, '08:00:00' AS hora
      UNION ALL SELECT 2, '08:00:00'
      UNION ALL SELECT 2, '20:00:00'
      UNION ALL SELECT 4, '14:00:00'
      UNION ALL SELECT 5, '08:00:00'
      UNION ALL SELECT 8, '08:00:00'
      UNION ALL SELECT 9, '20:00:00'
      UNION ALL SELECT 11, '08:00:00'
      UNION ALL SELECT 12, '13:00:00'
      UNION ALL SELECT 13, '07:30:00') AS horas
CROSS JOIN (SELECT 1 AS dia UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
            UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7) AS dias;

INSERT INTO horario_toma (id_terapeutica, dia_semana, hora) VALUES
    (6, 1, '08:00:00'),
    (6, 4, '08:00:00');

-- Tomas SOS, já validadas. Na toma 3 a Maria Antunes já não tinha Ben-u-ron e usou o do João Ferreira.

INSERT INTO toma (id_toma, id_terapeutica, id_utilizador_registo, id_utilizador_validacao, data_hora_prevista, data_hora_real,
                  quantidade, estado, sos, motivo, observacoes, validada, data_hora_validacao)
SELECT dados.id_toma, dados.id_terapeutica, dados.id_tecnico, dados.id_tecnico, dados.quando, dados.quando,
       1, 'ADMINISTRADA', TRUE, dados.motivo, NULL, TRUE, dados.quando
FROM (SELECT 1 AS id_toma, 3 AS id_terapeutica, 3 AS id_tecnico, TIMESTAMP(CURDATE() - INTERVAL 6 DAY, '11:20:00') AS quando, 'Dor' AS motivo
      UNION ALL SELECT 2, 3, 4, TIMESTAMP(CURDATE() - INTERVAL 4 DAY, '16:05:00'), 'Febre'
      UNION ALL SELECT 3, 3, 3, TIMESTAMP(CURDATE() - INTERVAL 2 DAY, '14:30:00'), 'Dor'
      UNION ALL SELECT 4, 7, 3, TIMESTAMP(CURDATE() - INTERVAL 5 DAY, '10:40:00'), 'Dor de cabeça'
      UNION ALL SELECT 5, 7, 4, TIMESTAMP(CURDATE() - INTERVAL 3 DAY, '22:10:00'), 'Febre'
      UNION ALL SELECT 6, 10, 7, TIMESTAMP(CURDATE() - INTERVAL 7 DAY, '09:15:00'), 'Dor'
      UNION ALL SELECT 7, 10, 7, TIMESTAMP(CURDATE() - INTERVAL 5 DAY, '12:00:00'), 'Dor'
      UNION ALL SELECT 8, 10, 7, TIMESTAMP(CURDATE() - INTERVAL 5 DAY, '19:30:00'), 'Dor'
      UNION ALL SELECT 9, 10, 7, TIMESTAMP(CURDATE() - INTERVAL 3 DAY, '15:45:00'), 'Agitação'
      UNION ALL SELECT 10, 10, 7, TIMESTAMP(CURDATE() - INTERVAL 2 DAY, '18:20:00'), 'Dor') AS dados;

-- Tomas dos horários nos últimos 7 dias, dadas 5 minutos depois da hora prevista.
-- WEEKDAY() começa em 0 na segunda-feira, por isso soma-se 1.
INSERT INTO toma (id_terapeutica, id_utilizador_registo, id_utilizador_validacao, data_hora_prevista, data_hora_real,
                  quantidade, estado, validada, data_hora_validacao)
SELECT terapeutica.id_terapeutica, terapeutica.id_utilizador, terapeutica.id_utilizador,
       TIMESTAMP(dias.dia, horario_toma.hora), TIMESTAMP(dias.dia, horario_toma.hora) + INTERVAL 5 MINUTE,
       terapeutica.quantidade, 'ADMINISTRADA', TRUE, TIMESTAMP(dias.dia, horario_toma.hora) + INTERVAL 30 MINUTE
FROM terapeutica
JOIN horario_toma ON horario_toma.id_terapeutica = terapeutica.id_terapeutica
JOIN (SELECT CURDATE() - INTERVAL 7 DAY AS dia
      UNION ALL SELECT CURDATE() - INTERVAL 6 DAY
      UNION ALL SELECT CURDATE() - INTERVAL 5 DAY
      UNION ALL SELECT CURDATE() - INTERVAL 4 DAY
      UNION ALL SELECT CURDATE() - INTERVAL 3 DAY
      UNION ALL SELECT CURDATE() - INTERVAL 2 DAY
      UNION ALL SELECT CURDATE() - INTERVAL 1 DAY) AS dias
  ON horario_toma.dia_semana = WEEKDAY(dias.dia) + 1
WHERE terapeutica.estado = 'ATIVA'
ORDER BY dias.dia, horario_toma.hora, terapeutica.id_terapeutica;

-- Algumas não foram dadas. As de "recusou" e "ausente" não descontam stock; a de "vomitou" desconta.
UPDATE toma SET estado = 'NAO_ADMINISTRADA', motivo = 'RECUSOU'
WHERE id_terapeutica = 2 AND data_hora_prevista = TIMESTAMP(CURDATE() - INTERVAL 3 DAY, '20:00:00');
UPDATE toma SET estado = 'NAO_ADMINISTRADA', motivo = 'VOMITOU', observacoes = 'Vomitou logo a seguir.'
WHERE id_terapeutica = 2 AND data_hora_prevista = TIMESTAMP(CURDATE() - INTERVAL 2 DAY, '08:00:00');
UPDATE toma SET estado = 'NAO_ADMINISTRADA', motivo = 'AUSENTE', observacoes = 'Consulta no hospital.'
WHERE id_terapeutica = 11 AND data_hora_prevista = TIMESTAMP(CURDATE() - INTERVAL 4 DAY, '08:00:00');
UPDATE toma SET estado = 'NAO_ADMINISTRADA', motivo = 'RECUSOU'
WHERE id_terapeutica = 5 AND data_hora_prevista = TIMESTAMP(CURDATE() - INTERVAL 1 DAY, '08:00:00');

-- As de ontem ficam por validar.
UPDATE toma SET validada = FALSE, id_utilizador_validacao = NULL, data_hora_validacao = NULL
WHERE data_hora_prevista >= CURDATE() - INTERVAL 1 DAY;

-- Stocks. A quantidade é calculada no fim, a partir dos movimentos.

INSERT INTO stock (id_stock, id_utente, id_medicamento, quantidade_minima, preco_unitario, data_encomenda) VALUES
    (1, 1, 1, 10, 0.05, NULL),
    (2, 1, 2, 10, 0.04, NULL),
    (3, 1, 3, 14, 0.05, NULL),
    (4, 2, 1, 10, 0.05, NULL),
    (5, 2, 3, 14, 0.05, NOW()),
    (6, 3, 1, 10, 0.06, NULL),
    (7, 3, 5, 4, 0.12, NULL),
    (8, 4, 4, 10, 0.08, NULL),
    (9, 4, 6, 100, 0.0125, NULL),
    (10, 6, 1, 10, 0.05, NULL),
    (11, 7, 2, 10, 0.04, NULL),
    (12, 8, 5, 10, 0.12, NULL);

INSERT INTO movimento_stock (id_stock, id_utilizador, tipo, quantidade, preco_unitario, data_hora)
SELECT stock.id_stock, entradas.id_tecnico, 'ENTRADA', entradas.quantidade, stock.preco_unitario,
       TIMESTAMP(CURDATE() - INTERVAL 8 DAY, '17:40:00')
FROM (SELECT 1 AS id_stock, 3 AS id_tecnico, 2 AS quantidade
      UNION ALL SELECT 2, 3, 12
      UNION ALL SELECT 3, 3, 60
      UNION ALL SELECT 4, 4, 30
      UNION ALL SELECT 5, 4, 18
      UNION ALL SELECT 6, 3, 13
      UNION ALL SELECT 7, 3, 14
      UNION ALL SELECT 8, 4, 22
      UNION ALL SELECT 9, 4, 90
      UNION ALL SELECT 10, 7, 20
      UNION ALL SELECT 11, 7, 30
      UNION ALL SELECT 12, 7, 28) AS entradas
JOIN stock ON stock.id_stock = entradas.id_stock
ORDER BY stock.id_stock;

-- Saídas: todas as tomas validadas em que o medicamento foi gasto. A toma 3 desconta no stock 4, de quem cedeu.
INSERT INTO movimento_stock (id_stock, id_toma, id_utilizador, tipo, quantidade, preco_unitario, data_hora)
SELECT stock.id_stock, toma.id_toma, toma.id_utilizador_validacao, 'SAIDA', toma.quantidade, stock.preco_unitario,
       toma.data_hora_validacao
FROM toma
JOIN terapeutica ON terapeutica.id_terapeutica = toma.id_terapeutica
JOIN stock ON (toma.id_toma <> 3 AND stock.id_utente = terapeutica.id_utente
               AND stock.id_medicamento = terapeutica.id_medicamento)
           OR (toma.id_toma = 3 AND stock.id_stock = 4)
WHERE toma.validada = TRUE
  AND (toma.estado = 'ADMINISTRADA' OR toma.motivo IN ('VOMITOU', 'DOSE_PERDIDA'))
ORDER BY toma.data_hora_validacao;

INSERT INTO movimento_stock (id_stock, id_utilizador, tipo, quantidade, preco_unitario, data_hora, motivo) VALUES
    (2, 3, 'ACERTO', -1, 0.04, TIMESTAMP(CURDATE() - INTERVAL 4 DAY, '11:30:00'), 'Comprimido partido');

UPDATE stock
SET quantidade = (SELECT SUM(CASE WHEN movimento_stock.tipo = 'SAIDA' THEN -movimento_stock.quantidade
                                  ELSE movimento_stock.quantidade END)
                  FROM movimento_stock
                  WHERE movimento_stock.id_stock = stock.id_stock);

COMMIT;
