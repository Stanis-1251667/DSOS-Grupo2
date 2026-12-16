# Formato do ficheiro CSV de medicamentos

Gestão de Terapêuticas, Rodas & Bengalas, SA (DSOS 2026/2027, 1.ª entrega)
Autor: Dinis Wang

Este documento define o ficheiro que o administrador do lar usa para importar medicamentos (requisitos RF2.12 a RF2.16). O ficheiro de exemplo é o [medicamentos-exemplo.csv](medicamentos-exemplo.csv).

## 1. Regras do ficheiro

| Regra | Valor |
|---|---|
| Extensão | `.csv` |
| Tamanho máximo | 2 MB |
| Codificação | UTF-8 (com ou sem BOM) |
| Separador | `;` (ponto e vírgula) |
| Primeira linha | Cabeçalho com os nomes das colunas, pela ordem da tabela seguinte |
| Linhas vazias | São ignoradas |
| Espaços no início e no fim de cada valor | São retirados antes de validar |

Se o ficheiro não cumprir estas regras, é recusado todo e nada é gravado.

Usa-se `;` porque é o separador que o Excel em português usa. Assim, os valores podem ter vírgulas, como na dose `0,5 mg`.

## 2. Colunas

O cabeçalho tem de ser exatamente este:

```
nome;principio_ativo;marca;dose;via_toma;forma
```

| Coluna | Obrigatória | Regra | Exemplo |
|---|---|---|---|
| `nome` | Sim | De 2 a 100 caracteres. Letras, números, espaços, hífen e ponto. | `Ben-u-ron` |
| `principio_ativo` | Sim | Letras, espaços, hífen e o sinal mais. | `Paracetamol` |
| `marca` | Sim | Letras, números, espaços, hífen, ponto e `&`. | `Bene Farmacêutica` |
| `dose` | Sim | Um número e uma unidade. Unidades aceites: mg, g, mcg, ml, mg/ml e UI. O número pode ter casas decimais com vírgula. | `500 mg`, `0,5 mg`, `25 mg/ml` |
| `via_toma` | Sim | Um destes valores: `oral`, `injetavel`, `topica`, `inalatoria`, `outra`. | `oral` |
| `forma` | Sim | Um destes valores: `comprimido`, `capsula`, `ampola`, `ml`, `gota`, `saqueta`, `adesivo`, `outra`. | `comprimido` |

Nos valores de `via_toma` e `forma`, o sistema não distingue maiúsculas de minúsculas e aceita as palavras com ou sem acentos (`injetável` ou `injetavel`).

## 3. Como o sistema trata cada linha

1. Valida a linha com as regras do registo manual de medicamentos.
2. Se a linha tiver algum valor errado, não a grava e regista o número da linha e o motivo.
3. Se já existir um medicamento com o mesmo nome, marca, dose, via de toma e forma, ou se a mesma linha aparecer antes no ficheiro, não a grava e marca-a como repetida.
4. Se estiver tudo certo, grava o medicamento como ativo.

As linhas válidas são gravadas mesmo que outras tenham erros.

## 4. Relatório no fim da importação

O relatório mostra:

1. O número de linhas lidas, importadas, com erro e repetidas.
2. Uma tabela com as linhas com erro e as repetidas.

Exemplo:

| Linha | Resultado | Motivo |
|---|---|---|
| 4 | Erro | A dose "quinhentos" não tem o formato número e unidade. |
| 7 | Erro | A via de toma "nasal" não existe. Use oral, injetavel, topica, inalatoria ou outra. |
| 9 | Repetida | Já existe o medicamento Ben-u-ron, Bene Farmacêutica, 500 mg, oral, comprimido. |

A linha 1 é o cabeçalho, por isso a primeira linha de dados é a linha 2.

## 5. Criar o ficheiro no Excel

1. Escrever o cabeçalho na primeira linha, uma coluna por célula.
2. Preencher um medicamento por linha.
3. Guardar com **Ficheiro, Guardar como, CSV UTF-8 (delimitado por vírgulas)**. Com o Excel em português, o separador fica `;`.
