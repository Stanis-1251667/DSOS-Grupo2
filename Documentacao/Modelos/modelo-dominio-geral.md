# Modelo de domínio geral

Gestão de Terapêuticas – Rodas & Bengalas, SA (DSOS 2026/2027, 1.ª entrega)
Autor: Guilherme Pereira, a partir dos modelos de Dinis, Tomás e Nuno

![Modelo de domínio geral](modelo-dominio-geral.png)

Editável em `modelo-dominio-geral.drawio`.

## 1. Conceitos

| Conceito | Elemento | Descrição |
|---|---|---|
| Lar | 1 – Gui | Lares da Rodas & Bengalas. |
| Utilizador | 1 – Gui | Contas de quem entra na aplicação: administrador geral, administradores de lar e técnicos. |
| Utente | 2 – Dinis | Pessoas que vivem nos lares. |
| ImportacaoCSV | 2 – Dinis | Histórico das importações de medicamentos por ficheiro CSV. |
| Medicamento | 2 – Dinis | Catálogo de medicamentos, comum a todos os lares. |
| Terapeutica | 3 – Tomás | Prescrição de um medicamento a um utente. Quem toma três medicamentos tem três terapêuticas. |
| HorarioToma | 3 – Tomás | Dias e horas a que se dá uma terapêutica FIXA. Uma linha por cada dia da semana e hora. |
| Toma | 3 – Tomás | Tomas registadas. As tomas pendentes do plano do dia não ficam guardadas: calculam-se a partir dos horários. |
| Stock | 4 – Nuno | Quantidade que cada utente tem de cada medicamento. O stock do lar é a soma dos stocks dos seus utentes. |
| MovimentoStock | 4 – Nuno | Histórico de tudo o que entra e sai dos stocks. É daqui que se calcula a despesa de cada utente. |

## 2. Associações

| Conceito | Associação | Conceito | Multiplicidade |
|---|---|---|---|
| Lar | tem | Utilizador | 0..1 para 0..* |
| Lar | acolhe | Utente | 1 para 0..* |
| Utilizador | faz | ImportacaoCSV | 1 para 0..* |
| ImportacaoCSV | cria | Medicamento | 0..1 para 0..* |
| Utente | tem | Terapeutica | 1 para 0..* |
| Medicamento | é prescrito em | Terapeutica | 1 para 0..* |
| Utilizador | cria | Terapeutica | 1 para 0..* |
| Terapeutica | tem horários | HorarioToma | 1 para 0..* |
| Terapeutica | origina | Toma | 1 para 0..* |
| Utilizador | regista | Toma | 1 para 0..* |
| Utilizador | valida | Toma | 0..1 para 0..* |
| Utilizador | efetua | MovimentoStock | 1 para 0..* |
| Utente | possui | Stock | 1 para 0..* |
| Medicamento | é guardado em | Stock | 1 para 0..* |
| Stock | regista | MovimentoStock | 1 para 0..* |
| Toma | origina | MovimentoStock | 0..1 para 0..1 |

## 3. O que se acertou ao juntar os modelos

- **Terapêutica e medicamento:** cada terapêutica tem um só medicamento, como nos modelos do Tomás e do Dinis.
- **Movimento de stock:** liga-se ao Stock, como no modelo do Nuno. O utente e o medicamento sabem-se através do Stock, por isso não há ligação direta a eles.
- **Forma:** está no Medicamento e é a unidade das quantidades nas tomas e no stock.
- **Stock do lar:** não é um conceito à parte. É a soma dos stocks dos utentes do lar.
- **Dia da semana:** está no HorarioToma, porque o enunciado pede os dias das tomas. "Todos os dias às 08:00" são sete horários.
- **Mudança de lar:** o utente mantém o mesmo registo e só muda de Lar, para não perder o histórico.
- **Tipo de movimento:** é ENTRADA, SAIDA (por uma toma) ou ACERTO, como no modelo do Nuno.
