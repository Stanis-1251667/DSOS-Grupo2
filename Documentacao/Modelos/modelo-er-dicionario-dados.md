# Modelo ER e dicionário de dados

Gestão de Terapêuticas – Rodas & Bengalas, SA (DSOS 2026/2027, 1.ª entrega)
Autor: Guilherme Pereira

Junta os modelos de domínio dos quatro elementos (ver `modelo-dominio-geral.md`) e passa-os para tabelas.

![Modelo ER](modelo-er.png)

Editável em `modelo-er.drawio`.

## 1. Convenções

- Nomes em minúsculas e sem acentos, com palavras separadas por `_`.
- A chave primária chama-se `id_` mais o nome do conceito (`id_lar`, `id_utente`...) e é `INT AUTO_INCREMENT`. A chave estrangeira tem o mesmo nome, exceto quando a mesma tabela é referida duas vezes (`id_utilizador_registo` e `id_utilizador_validacao` em `toma`).
- Texto em `utf8mb4`, com a collation `utf8mb4_unicode_ci`, e tabelas InnoDB.
- Nada se apaga: lares, contas, utentes e medicamentos têm `ativo`, e as terapêuticas têm `estado`.
- Quantidades em `DECIMAL(8,2)`, porque há meios comprimidos e mililitros. Contam-se na unidade da `forma` do medicamento.

## 2. Ligações entre tabelas

| Tabela | Ligação | Tabela | Multiplicidade | Chave estrangeira |
|---|---|---|---|---|
| `lar` | tem | `utilizador` | 0..1 para 0..* | `utilizador.id_lar` |
| `lar` | acolhe | `utente` | 1 para 0..* | `utente.id_lar` |
| `utilizador` | faz | `importacao_csv` | 1 para 0..* | `importacao_csv.id_utilizador` |
| `importacao_csv` | cria | `medicamento` | 0..1 para 0..* | `medicamento.id_importacao` |
| `utente` | tem | `terapeutica` | 1 para 0..* | `terapeutica.id_utente` |
| `medicamento` | é prescrito em | `terapeutica` | 1 para 0..* | `terapeutica.id_medicamento` |
| `utilizador` | cria | `terapeutica` | 1 para 0..* | `terapeutica.id_utilizador` |
| `terapeutica` | tem horários | `horario_toma` | 1 para 0..* | `horario_toma.id_terapeutica` |
| `terapeutica` | origina | `toma` | 1 para 0..* | `toma.id_terapeutica` |
| `utilizador` | regista | `toma` | 1 para 0..* | `toma.id_utilizador_registo` |
| `utilizador` | valida | `toma` | 0..1 para 0..* | `toma.id_utilizador_validacao` |
| `utilizador` | efetua | `movimento_stock` | 1 para 0..* | `movimento_stock.id_utilizador` |
| `utente` | possui | `stock` | 1 para 0..* | `stock.id_utente` |
| `medicamento` | é guardado em | `stock` | 1 para 0..* | `stock.id_medicamento` |
| `stock` | regista | `movimento_stock` | 1 para 0..* | `movimento_stock.id_stock` |
| `toma` | origina | `movimento_stock` | 0..1 para 0..1 | `movimento_stock.id_toma` |

## 3. Dicionário de dados

**PK** é a chave primária, **FK** uma chave estrangeira e **UQ** um valor que não se repete.

### 3.1. `lar`

Lares da Rodas & Bengalas. Elemento 1 (Gui).

| Coluna | Tipo | Obrigatória | Chave | Omissão | Descrição |
|---|---|---|---|---|---|
| `id_lar` | INT | Sim | PK |  | Identificador, gerado automaticamente. |
| `nome` | VARCHAR(100) | Sim | UQ |  | Nome do lar. Não se repete. |
| `morada` | VARCHAR(200) | Sim |  |  | Rua e número. |
| `codigo_postal` | CHAR(8) | Sim |  |  | Formato `0000-000`. |
| `localidade` | VARCHAR(60) | Sim |  |  | Localidade. |
| `telefone` | VARCHAR(15) | Não |  |  | Telefone do lar. |
| `email` | VARCHAR(100) | Não |  |  | Email do lar. |
| `ativo` | BOOLEAN | Sim |  | `TRUE` | Falso quando o lar é desativado. |
| `criado_em` | DATETIME | Sim |  | `CURRENT_TIMESTAMP` | Data e hora do registo. |

### 3.2. `utilizador`

Contas de quem entra na aplicação: administrador geral, administradores de lar e técnicos. Elemento 1 (Gui).

| Coluna | Tipo | Obrigatória | Chave | Omissão | Descrição |
|---|---|---|---|---|---|
| `id_utilizador` | INT | Sim | PK |  | Identificador, gerado automaticamente. |
| `id_lar` | INT | Não | FK `lar` |  | Lar a que pertence. Vazio só no administrador geral. |
| `nome` | VARCHAR(100) | Sim |  |  | Nome completo. |
| `nome_utilizador` | VARCHAR(50) | Sim | UQ |  | Nome usado no login. Não se repete. |
| `email` | VARCHAR(100) | Não |  |  | Email. |
| `password_hash` | VARCHAR(255) | Sim |  |  | Resultado de `password_hash()` do PHP. Nunca a palavra-passe em texto. |
| `perfil` | ENUM: ADMIN_GERAL, ADMIN_LAR, TECNICO | Sim |  |  | Perfil, que define as permissões. |
| `ativo` | BOOLEAN | Sim |  | `TRUE` | Falso quando a conta é desativada. |
| `mudar_password` | BOOLEAN | Sim |  | `TRUE` | Verdadeiro obriga a escolher uma palavra-passe nova no próximo login. |
| `ultimo_login` | DATETIME | Não |  |  | Data e hora do último login. |
| `criado_em` | DATETIME | Sim |  | `CURRENT_TIMESTAMP` | Data e hora do registo. |

Regras:
- O administrador geral não tem lar; os outros perfis têm sempre.

### 3.3. `utente`

Pessoas que vivem nos lares. Elemento 2 (Dinis).

| Coluna | Tipo | Obrigatória | Chave | Omissão | Descrição |
|---|---|---|---|---|---|
| `id_utente` | INT | Sim | PK |  | Identificador, gerado automaticamente. |
| `id_lar` | INT | Sim | FK `lar` |  | Lar onde vive. Só o administrador geral o muda (UC2.12). |
| `nome` | VARCHAR(100) | Sim |  |  | Nome completo. |
| `data_nascimento` | DATE | Sim |  |  | Data de nascimento. |
| `numero_utente` | CHAR(9) | Sim | UQ |  | Número do SNS, com 9 dígitos. Não se repete. |
| `quarto` | VARCHAR(10) | Não |  |  | Quarto onde está. |
| `contacto_emergencia_nome` | VARCHAR(100) | Não |  |  | Pessoa a contactar numa emergência. |
| `contacto_emergencia_telefone` | CHAR(9) | Não |  |  | Telefone dessa pessoa, com 9 dígitos. |
| `observacoes` | VARCHAR(500) | Não |  |  | Notas, por exemplo alergias. |
| `data_entrada` | DATE | Sim |  |  | Data em que entrou no lar. |
| `ativo` | BOOLEAN | Sim |  | `TRUE` | Falso quando sai do lar. |

Regras:
- A data de entrada não é anterior à data de nascimento.

### 3.4. `importacao_csv`

Histórico das importações de medicamentos por ficheiro CSV. Elemento 2 (Dinis).

| Coluna | Tipo | Obrigatória | Chave | Omissão | Descrição |
|---|---|---|---|---|---|
| `id_importacao` | INT | Sim | PK |  | Identificador, gerado automaticamente. |
| `id_utilizador` | INT | Sim | FK `utilizador` |  | Quem importou. |
| `data_hora` | DATETIME | Sim |  | `CURRENT_TIMESTAMP` | Quando foi feita. |
| `nome_ficheiro` | VARCHAR(255) | Sim |  |  | Nome do ficheiro importado. |
| `linhas_importadas` | INT | Sim |  |  | Número de linhas gravadas. |
| `linhas_com_erro` | INT | Sim |  |  | Número de linhas que não foram gravadas. |

### 3.5. `medicamento`

Catálogo de medicamentos, comum a todos os lares. Elemento 2 (Dinis).

| Coluna | Tipo | Obrigatória | Chave | Omissão | Descrição |
|---|---|---|---|---|---|
| `id_medicamento` | INT | Sim | PK |  | Identificador, gerado automaticamente. |
| `id_importacao` | INT | Não | FK `importacao_csv` |  | Importação que o criou. Vazio se foi registado à mão. |
| `nome` | VARCHAR(100) | Sim |  |  | Nome comercial, por exemplo Ben-u-ron. |
| `principio_ativo` | VARCHAR(150) | Sim |  |  | Substância, por exemplo Paracetamol. |
| `marca` | VARCHAR(100) | Sim |  |  | Laboratório ou marca. |
| `dose` | VARCHAR(20) | Sim |  |  | Número e unidade, por exemplo `500 mg`. |
| `via_toma` | ENUM: ORAL, INJETAVEL, TOPICA, INALATORIA, OUTRA | Sim |  |  | Via de toma. |
| `forma` | ENUM: COMPRIMIDO, CAPSULA, AMPOLA, ML, GOTA, SAQUETA, ADESIVO, OUTRA | Sim |  |  | Unidade em que se conta no stock e nas tomas. |
| `ativo` | BOOLEAN | Sim |  | `TRUE` | Falso quando deixa de ser usado. |

Regras:
- Não há dois medicamentos com o mesmo nome, marca, dose, via de toma e forma.

### 3.6. `terapeutica`

Prescrição de um medicamento a um utente. Quem toma três medicamentos tem três terapêuticas. Elemento 3 (Tomás).

| Coluna | Tipo | Obrigatória | Chave | Omissão | Descrição |
|---|---|---|---|---|---|
| `id_terapeutica` | INT | Sim | PK |  | Identificador, gerado automaticamente. |
| `id_utente` | INT | Sim | FK `utente` |  | Quem toma. |
| `id_medicamento` | INT | Sim | FK `medicamento` |  | O que toma. A dose e a via vêm do medicamento. |
| `id_utilizador` | INT | Sim | FK `utilizador` |  | Técnico que criou a terapêutica. |
| `quantidade` | DECIMAL(8,2) | Sim |  |  | Quantidade por toma, na unidade da forma do medicamento. |
| `tipo` | ENUM: FIXA, SOS | Sim |  |  | FIXA tem horários; SOS é dada só quando é preciso. |
| `data_inicio` | DATE | Sim |  |  | Primeiro dia. |
| `data_fim` | DATE | Não |  |  | Último dia. Vazio numa terapêutica contínua. |
| `max_tomas_dia` | TINYINT | Não |  |  | Só em SOS: máximo de tomas por dia. |
| `intervalo_min_horas` | TINYINT | Não |  |  | Só em SOS: intervalo mínimo entre tomas, em horas. |
| `estado` | ENUM: ATIVA, SUSPENSA, TERMINADA | Sim |  | `ATIVA` | Estado da terapêutica. |
| `motivo_estado` | VARCHAR(200) | Não |  |  | Porque foi suspensa ou terminada. |
| `observacoes` | VARCHAR(500) | Não |  |  | Notas. |
| `data_criacao` | DATETIME | Sim |  | `CURRENT_TIMESTAMP` | Data e hora do registo. |

Regras:
- A quantidade é maior que 0.
- A data de fim não é anterior à data de início.
- Os limites de SOS são obrigatórios numa terapêutica SOS e ficam vazios numa FIXA.

### 3.7. `horario_toma`

Dias e horas a que se dá uma terapêutica FIXA. Uma linha por cada dia da semana e hora. Elemento 3 (Tomás).

| Coluna | Tipo | Obrigatória | Chave | Omissão | Descrição |
|---|---|---|---|---|---|
| `id_horario` | INT | Sim | PK |  | Identificador, gerado automaticamente. |
| `id_terapeutica` | INT | Sim | FK `terapeutica` |  | Terapêutica a que pertence. |
| `dia_semana` | TINYINT | Sim |  |  | De 1 (segunda) a 7 (domingo), como o `date('N')` do PHP. |
| `hora` | TIME | Sim |  |  | Hora da toma. |

Regras:
- A mesma terapêutica não repete o mesmo dia e hora.
- O dia da semana vai de 1 a 7.

### 3.8. `toma`

Tomas registadas. As tomas pendentes do plano do dia não ficam guardadas: calculam-se a partir dos horários. Elemento 3 (Tomás).

| Coluna | Tipo | Obrigatória | Chave | Omissão | Descrição |
|---|---|---|---|---|---|
| `id_toma` | INT | Sim | PK |  | Identificador, gerado automaticamente. |
| `id_terapeutica` | INT | Sim | FK `terapeutica` |  | Terapêutica a que pertence. |
| `id_utilizador_registo` | INT | Sim | FK `utilizador` |  | Técnico que registou a toma. |
| `id_utilizador_validacao` | INT | Não | FK `utilizador` |  | Técnico que a validou. Vazio até ser validada. |
| `data_hora_prevista` | DATETIME | Sim |  |  | Dia e hora do horário. Numa SOS é igual à hora real. |
| `data_hora_real` | DATETIME | Sim |  |  | Quando foi registada como dada ou não dada. |
| `quantidade` | DECIMAL(8,2) | Sim |  |  | Quantidade dada. É o que se desconta ao stock. |
| `estado` | ENUM: ADMINISTRADA, NAO_ADMINISTRADA | Sim |  |  | Se foi dada ou não. |
| `sos` | BOOLEAN | Sim |  | `FALSE` | Verdadeiro numa toma SOS. Usado na estatística dos utentes com mais SOS. |
| `motivo` | VARCHAR(100) | Não |  |  | Não administrada: RECUSOU, AUSENTE, VOMITOU, DOSE_PERDIDA, INDICACAO_CLINICA ou OUTRO. SOS: dor, febre, agitação... |
| `observacoes` | VARCHAR(500) | Não |  |  | Notas. |
| `validada` | BOOLEAN | Sim |  | `FALSE` | Verdadeiro depois de validada. A partir daí não se altera. |
| `data_hora_validacao` | DATETIME | Não |  |  | Quando foi validada. |

Regras:
- A mesma terapêutica não tem duas tomas para a mesma data e hora previstas.
- A quantidade é maior que 0.
- Uma toma não administrada tem sempre motivo.
- Uma toma validada tem sempre quem a validou e quando.

### 3.9. `stock`

Quantidade que cada utente tem de cada medicamento. O stock do lar é a soma dos stocks dos seus utentes. Elemento 4 (Nuno).

| Coluna | Tipo | Obrigatória | Chave | Omissão | Descrição |
|---|---|---|---|---|---|
| `id_stock` | INT | Sim | PK |  | Identificador, gerado automaticamente. |
| `id_utente` | INT | Sim | FK `utente` |  | Dono do stock. |
| `id_medicamento` | INT | Sim | FK `medicamento` |  | Medicamento guardado. |
| `quantidade` | DECIMAL(8,2) | Sim |  | `0` | Quantidade atual, na unidade da forma do medicamento. |
| `quantidade_minima` | DECIMAL(8,2) | Sim |  | `0` | Quando a quantidade chega a este valor, aparece na lista a encomendar. |
| `preco_unitario` | DECIMAL(10,4) | Não |  |  | Preço por unidade da última entrada, em euros. |
| `data_encomenda` | DATETIME | Não |  |  | Quando foi assinalado como encomendado. Vazio se não está encomendado. |

Regras:
- Cada utente tem um só stock de cada medicamento.
- A quantidade e a quantidade mínima nunca são negativas.

### 3.10. `movimento_stock`

Histórico de tudo o que entra e sai dos stocks. É daqui que se calcula a despesa de cada utente. Elemento 4 (Nuno).

| Coluna | Tipo | Obrigatória | Chave | Omissão | Descrição |
|---|---|---|---|---|---|
| `id_movimento` | INT | Sim | PK |  | Identificador, gerado automaticamente. |
| `id_stock` | INT | Sim | FK `stock` |  | Stock que mudou. Numa urgência, é o de quem cede. |
| `id_toma` | INT | Não | FK `toma`, UQ |  | Toma que originou a saída. Vazio nas entradas e nos acertos. |
| `id_utilizador` | INT | Sim | FK `utilizador` |  | Técnico que fez o movimento. |
| `tipo` | ENUM: ENTRADA, SAIDA, ACERTO | Sim |  |  | Tipo de movimento. |
| `quantidade` | DECIMAL(8,2) | Sim |  |  | Quantidade movimentada. Num acerto é a diferença e pode ser negativa. |
| `preco_unitario` | DECIMAL(10,4) | Não |  |  | Preço por unidade nesse momento, para as despesas antigas não mudarem. |
| `data_hora` | DATETIME | Sim |  | `CURRENT_TIMESTAMP` | Quando foi feito. |
| `motivo` | VARCHAR(200) | Não |  |  | Obrigatório nos acertos. |

Regras:
- Cada toma origina no máximo um movimento.
- Nas entradas e saídas a quantidade é maior que 0.
- Um acerto tem sempre motivo.

## 4. Regras que ficam no código

A base de dados não consegue garantir estas regras sozinha, por isso ficam na camada BLL:

- Só há um administrador ativo em cada lar.
- Um utente com terapêuticas ativas não pode ser desativado.
- Um medicamento já usado numa terapêutica não muda de nome, dose, via nem forma.
- Uma terapêutica FIXA tem pelo menos um horário e uma SOS não tem nenhum.
- Numa SOS respeitam-se o máximo de tomas por dia e o intervalo mínimo.
- Validar uma toma, descontar o stock e gravar o movimento acontecem na mesma transação.
- Só se desconta stock numa toma administrada, ou não administrada por VOMITOU ou DOSE_PERDIDA.
- Quem cede medicamento numa urgência é do mesmo lar de quem o toma.
- Cada entrada atualiza o `preco_unitario` do stock, e cada movimento guarda o preço em vigor nessa data (RN4.04).
- Só o administrador geral muda um utente de lar (RF2.19).

## 5. Como se calculam as estatísticas e a despesa

| Pedido | Origem |
|---|---|
| Utentes por lar | `utente` ativos, agrupados por `id_lar` |
| Medicamentos mais usados | `toma` administradas, ligadas a `terapeutica` e agrupadas por `id_medicamento` |
| Utentes com mais SOS | `toma` administradas com `sos` verdadeiro, ligadas a `terapeutica` e agrupadas por `id_utente` |
| Stock geral do lar | soma de `stock.quantidade` dos utentes do lar, por medicamento |
| Despesa mensal de um utente | `movimento_stock` do mês, com `quantidade` × `preco_unitario` (ver em baixo) |

A despesa do mês de um utente segue a regra RN4.03:

- **soma** as entradas no stock do utente;
- **soma** as saídas do stock de outros utentes que foram para tomas dele (`stock.id_utente` é de outro e `terapeutica.id_utente` é o dele);
- **subtrai** as saídas do stock dele que foram para tomas de outros utentes.

As tomas do próprio stock não contam, porque já foram pagas na entrada. Os acertos também não contam.

## 6. Decisões combinadas com o grupo

1. **Dias das tomas (Tomás).** O enunciado pede os horários "e os respetivos dias", por isso cada linha de `horario_toma` tem `dia_semana` e `hora`. Uma toma diária às 08:00 são sete linhas (RN3.08).
2. **Mudança de lar (Dinis).** Um utente que muda de lar fica com o mesmo registo e só muda o `id_lar`. Assim mantém o `numero_utente` e todo o histórico (RF2.19).
3. **Tipos de movimento (Nuno).** São `ENTRADA`, `SAIDA` (por uma toma) e `ACERTO` (RN4.05).
4. **Preço no stock (Nuno).** `stock.preco_unitario` é o preço da última entrada (RN4.04).
5. **Usar o stock de outro utente (Nuno e Tomás).** Se a toma ainda estiver pendente, é gravada já administrada e validada, antes do movimento, porque `movimento_stock` guarda o `id_toma` (UC4.05).
