# Modelo de domínio do Elemento 2: utentes, medicamentos e importação CSV

Gestão de Terapêuticas, Rodas & Bengalas, SA (DSOS 2026/2027, 1.ª entrega)
Autor: Dinis Wang

![Modelo de domínio do Elemento 2](modelo-dominio-dinis.png)

Editável em `modelo-dominio-dinis.drawio`.

## 1. Conceitos

### Utente

Pessoa que vive num lar e toma medicamentos.

| Atributo | Descrição |
|---|---|
| nome | Nome completo. |
| dataNascimento | Data de nascimento. |
| numeroUtente | Número do SNS, com 9 dígitos. Único. |
| quarto | Quarto onde está no lar. |
| contactoEmergenciaNome | Nome da pessoa a contactar em caso de emergência. |
| contactoEmergenciaTelefone | Telefone dessa pessoa. |
| observacoes | Notas sobre o utente, por exemplo alergias. |
| dataEntrada | Data em que entrou no lar. |
| ativo | Falso quando o utente sai do lar. |

### Medicamento

Medicamento do catálogo, comum a todos os lares.

| Atributo | Descrição |
|---|---|
| nome | Nome comercial, por exemplo Ben-u-ron. |
| principioAtivo | Substância, por exemplo Paracetamol. |
| marca | Laboratório ou marca. |
| dose | Número e unidade, por exemplo 500 mg. |
| viaToma | Valor de ViaToma. |
| forma | Valor de Forma. É a unidade em que o medicamento se conta no stock e nas tomas. |
| ativo | Falso quando o medicamento deixa de ser usado. |

### ImportacaoCSV

Registo de cada importação de medicamentos por ficheiro CSV.

| Atributo | Descrição |
|---|---|
| dataHora | Quando foi feita. |
| nomeFicheiro | Nome do ficheiro importado. |
| linhasImportadas | Número de linhas gravadas. |
| linhasComErro | Número de linhas que não foram gravadas. |

### Enumerações

| Enumeração | Valores |
|---|---|
| ViaToma | ORAL, INJETAVEL, TOPICA, INALATORIA, OUTRA |
| Forma | COMPRIMIDO, CAPSULA, AMPOLA, ML, GOTA, SAQUETA, ADESIVO, OUTRA |

## 2. Associações

| Conceito | Associação | Conceito | Multiplicidade | Elemento do outro conceito |
|---|---|---|---|---|
| Lar | acolhe | Utente | 1 para muitos | Elemento 1 |
| Utilizador | faz | ImportacaoCSV | 1 para muitos | Elemento 1 |
| ImportacaoCSV | cria | Medicamento | 0 ou 1 para muitos | Elemento 2 |
| Utente | tem | Terapêutica | 1 para muitos | Elemento 3 |
| Medicamento | é prescrito em | Terapêutica | 1 para muitos | Elemento 3 |
| Utente | possui | Stock | 1 para muitos | Elemento 4 |
| Medicamento | é guardado em | Stock | 1 para muitos | Elemento 4 |
| Stock | regista | MovimentoStock | 1 para muitos | Elemento 4 |

Um medicamento registado à mão não tem importação, por isso a multiplicidade do lado da ImportacaoCSV é 0 ou 1.

O utente e o medicamento não se ligam diretamente aos movimentos de stock. Ligam-se ao Stock do Elemento 4, e é o Stock que regista os movimentos.

## 3. Regras

1. Cada utente pertence a um só lar. Só o administrador geral o muda de lar.
2. O número de utente é único.
3. Não há dois medicamentos com o mesmo nome, marca, dose, via de toma e forma.
4. Utentes e medicamentos não se apagam, ficam desativados.
5. Um utente com terapêuticas ativas não pode ser desativado.
6. Um medicamento já usado numa terapêutica não muda de nome, dose, via nem forma.
7. Os medicamentos são comuns a todos os lares.

## 4. Decisões combinadas com o grupo

1. O preço fica em cada entrada de stock (MovimentoStock, Elemento 4) e não no medicamento.
2. Cada terapêutica tem um só medicamento (Elemento 3).
3. O stock é de cada utente e de cada medicamento (Stock, Elemento 4).

