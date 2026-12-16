# Requisitos do Elemento 2: utentes, medicamentos e importação CSV

Gestão de Terapêuticas, Rodas & Bengalas, SA (DSOS 2026/2027, 1.ª entrega)
Autor: Dinis Wang

Os requisitos deste elemento usam o prefixo `RF2.xx`. Os requisitos não funcionais são os do Elemento 1 (`RNF01` a `RNF14`), que valem para todo o sistema.

## 1. Atores

| Ator | Nesta área |
|---|---|
| **Administrador do lar** | Gere os utentes do seu lar e os medicamentos, e importa medicamentos por CSV. |
| **Administrador geral** | Pode fazer o mesmo que o administrador do lar, em qualquer lar. É o único que muda um utente de lar. |
| **Técnico** | Só consulta os utentes do seu lar e os medicamentos, porque precisa deles para criar as terapêuticas. |

## 2. Pressupostos (decisões do grupo)

O enunciado não diz nada sobre estes pontos, por isso o grupo decidiu:

1. Cada utente pertence a um só lar. Se mudar de lar, o administrador geral muda o lar do utente. O utente fica com o mesmo número de utente e com todo o histórico (terapêuticas, tomas e stock).
2. O número de utente é o número do SNS, com 9 dígitos.
3. Os medicamentos são comuns a todos os lares, porque são todos da mesma empresa. Qualquer administrador de lar pode acrescentar medicamentos.
4. Nada se apaga. Utentes e medicamentos ficam desativados, para não se perder o histórico das terapêuticas, das tomas e das despesas.
5. O preço não fica no medicamento. Fica em cada entrada de stock (Elemento 4), para as despesas antigas não mudarem quando o preço muda.
6. Um medicamento que já está numa terapêutica não muda de nome, dose, via de toma nem forma. Nesse caso cria-se um medicamento novo.
7. Cada terapêutica tem um só medicamento (decisão do Elemento 3). Um utente que toma três medicamentos tem três terapêuticas.
8. A forma é a unidade em que o medicamento se conta no stock e nas tomas (comprimido, cápsula, ampola, ml, gota, saqueta, adesivo ou outra).
9. O ficheiro CSV usa `;` como separador e a codificação UTF-8, que é o formato do Excel em português, e tem uma linha de cabeçalho. O formato completo está no documento `formato-csv-dinis.md`.

## 3. Requisitos funcionais

### Utentes

| ID | Requisito | Prioridade |
|---|---|---|
| RF2.01 | Registar um utente no seu lar, com nome, data de nascimento, número de utente, quarto, contacto de emergência (nome e telefone), observações e data de entrada. | Must |
| RF2.02 | Editar os dados de um utente. O administrador do lar não pode mudar o lar do utente. | Must |
| RF2.03 | Listar os utentes do lar, com pesquisa por nome ou número de utente e filtro por estado (ativo ou desativado). | Must |
| RF2.04 | Ver a ficha de um utente, com os seus dados e as terapêuticas ativas (estas vêm do Elemento 3). | Should |
| RF2.05 | Desativar e reativar um utente. Não deixa desativar um utente que tenha terapêuticas ativas. | Must |
| RF2.06 | Não deixar registar dois utentes com o mesmo número de utente. Se o número já for de um utente de outro lar, o sistema só diz que o número já está registado, sem mostrar os dados desse utente. | Must |
| RF2.19 | Mudar um utente de lar. Só o administrador geral o pode fazer. | Should |

### Medicamentos

| ID | Requisito | Prioridade |
|---|---|---|
| RF2.07 | Registar um medicamento, com nome, princípio ativo, marca, dose, via de toma (oral, injetável, tópica, inalatória ou outra) e forma. | Must |
| RF2.08 | Editar um medicamento. Se já estiver em alguma terapêutica, não deixa mudar o nome, a dose, a via de toma nem a forma. | Must |
| RF2.09 | Listar os medicamentos, com pesquisa por nome ou princípio ativo e filtro por via de toma e por estado. | Must |
| RF2.10 | Desativar e reativar um medicamento. Um medicamento desativado não aparece na lista quando se cria uma terapêutica. | Must |
| RF2.11 | Não deixar registar um medicamento repetido, ou seja, com o mesmo nome, marca, dose, via de toma e forma de outro. | Must |

### Importação por CSV

| ID | Requisito | Prioridade |
|---|---|---|
| RF2.12 | Importar medicamentos a partir de um ficheiro CSV. | Must |
| RF2.13 | Validar cada linha do ficheiro com as mesmas regras do registo manual. | Must |
| RF2.14 | Gravar as linhas válidas e ignorar as linhas inválidas e as repetidas. | Must |
| RF2.15 | No fim da importação, mostrar um relatório com o número de linhas importadas, as linhas com erro (número da linha e motivo) e as linhas repetidas. | Must |
| RF2.16 | Ter um ficheiro CSV de exemplo para descarregar. | Should |
| RF2.17 | Guardar o histórico das importações (quem importou, quando, nome do ficheiro e resultado) e mostrá-lo numa lista. | Could |

### Consulta

| ID | Requisito | Prioridade |
|---|---|---|
| RF2.18 | O técnico consulta, sem poder alterar, os utentes do seu lar e os medicamentos. | Must |

## 4. Regras de validação

Estas regras valem no registo, na edição e na importação por CSV. Quando um campo não as cumpre, o sistema diz qual é o campo e o que está errado.

### Utente

| Campo | Regra |
|---|---|
| Nome | Obrigatório, de 3 a 100 caracteres. Só letras (com acentos), espaços, hífen e apóstrofo, por exemplo `Ana-Maria` ou `D'Almeida`. Sem números nem outros símbolos. |
| Data de nascimento | Obrigatória. Não pode ser no futuro nem ter mais de 120 anos. |
| Número de utente | Obrigatório, com exatamente 9 dígitos. Não pode existir outro igual. |
| Quarto | Opcional, até 10 letras ou números. |
| Contacto de emergência (nome) | Opcional. Se for preenchido, segue as regras do nome do utente. |
| Contacto de emergência (telefone) | Opcional. Se for preenchido, tem 9 dígitos e começa por 2 ou 9. |
| Data de entrada | Obrigatória. Não pode ser no futuro nem antes da data de nascimento. |
| Observações | Opcional, até 500 caracteres. |

### Medicamento

| Campo | Regra |
|---|---|
| Nome | Obrigatório, de 2 a 100 caracteres. Letras, números, espaços, hífen e ponto, por exemplo `Ben-u-ron`. |
| Princípio ativo | Obrigatório. Letras, espaços, hífen e o sinal mais, por exemplo `Amoxicilina + Ácido clavulânico`. |
| Marca | Obrigatória. Letras, números, espaços, hífen, ponto e `&`. |
| Dose | Obrigatória, com um número e uma unidade, por exemplo `500 mg`, `0,5 mg`, `1 g`, `5 mg/ml` ou `1000 UI`. Unidades aceites: mg, g, mcg, ml, mg/ml e UI. |
| Via de toma | Obrigatória. Um dos valores da lista: oral, injetável, tópica, inalatória ou outra. |
| Forma | Obrigatória. Um dos valores da lista: comprimido, cápsula, ampola, ml, gota, saqueta, adesivo ou outra. |
| Nome, marca, dose, via de toma e forma | Não pode existir outro medicamento com os mesmos cinco valores. |

### Ficheiro CSV

| Regra |
|---|
| Extensão `.csv` e tamanho máximo de 2 MB. |
| Codificação UTF-8 e `;` como separador. |
| Primeira linha com o cabeçalho e as colunas definidas no formato do CSV. |
| Cada linha é validada com as regras do medicamento acima. |



