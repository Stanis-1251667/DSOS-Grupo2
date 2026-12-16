# Casos de uso — Elemento 4: Stocks

**Ator:** Técnico, com sessão iniciada. Só trabalha com os utentes do seu lar.

## Diagrama

```mermaid
flowchart LR
    T["👤 Técnico"]
    subgraph Stocks
        UC1([UC4.01 Consultar stock do utente])
        UC2([UC4.02 Consultar stock do lar])
        UC3([UC4.03 Registar entrada])
        UC4([UC4.04 Acertar stock])
        UC5([UC4.05 Usar stock de outro utente])
        UC6([UC4.06 Consultar lista a encomendar])
    end
    T --- UC1
    T --- UC2
    T --- UC3
    T --- UC4
    T --- UC5
    T --- UC6
```

## UC4.01 — Consultar stock do utente

**Requisitos:** RF4.05, RF4.08, RF4.10, RF4.11

**Fluxo principal**
1. O técnico escolhe um utente.
2. O sistema mostra os medicamentos do utente, com a quantidade atual e a quantidade mínima.
3. O sistema mostra os movimentos do stock e a despesa do mês.

**Fluxos alternativos**
- **2a.** O utente não tem medicamentos em stock: o sistema informa o técnico.
- **2b.** O técnico altera a quantidade mínima: o sistema verifica que não é negativa e grava.

## UC4.02 — Consultar stock do lar

**Requisitos:** RF4.02

**Fluxo principal**
1. O técnico abre o stock do lar.
2. O sistema mostra o total de cada medicamento no lar.
3. O técnico escolhe um medicamento.
4. O sistema mostra a quantidade que pertence a cada utente.

**Fluxos alternativos**
- **2a.** O lar não tem medicamentos em stock: o sistema informa o técnico.
- **2b.** O técnico pesquisa pelo nome ou princípio ativo: o sistema mostra só os medicamentos que correspondem.

## UC4.03 — Registar entrada

**Requisitos:** RF4.03

**Fluxo principal**
1. O técnico escolhe o utente e o medicamento.
2. O técnico indica a quantidade e o preço unitário.
3. O sistema verifica que a quantidade é maior do que 0 e que o preço não é negativo.
4. O sistema atualiza o stock e guarda o movimento.

**Fluxos alternativos**
- **3a.** A quantidade ou o preço não são válidos: o sistema indica o campo errado e não grava nada.
- **4a.** O utente ainda não tem stock desse medicamento: o sistema cria-o e continua.
- **4b.** O medicamento estava assinalado como encomendado: o sistema retira esse sinal.

## UC4.04 — Acertar stock

**Requisitos:** RF4.06

**Fluxo principal**
1. O técnico escolhe o utente e o medicamento.
2. O técnico indica a quantidade que contou e o motivo.
3. O sistema verifica que a quantidade não é negativa e que o motivo foi preenchido.
4. O sistema atualiza o stock e guarda o movimento com a diferença.

**Fluxos alternativos**
- **3a.** A quantidade é negativa ou falta o motivo: o sistema indica o erro e não grava nada.
- **3b.** A quantidade contada é igual à do sistema: o sistema informa que não há nada a acertar.

## UC4.05 — Usar stock de outro utente

**Requisitos:** RF4.04

**Pré-condição:** há uma toma por administrar ou por validar e o stock do utente não chega.

**Fluxo principal**
1. O técnico escolhe "Usar stock de outro utente" na toma.
2. O sistema mostra os utentes do mesmo lar que têm o mesmo medicamento em quantidade suficiente.
3. O técnico escolhe quem cede.
4. O sistema mostra o resumo: quem toma, quem cede e a quantidade.
5. O técnico administra o medicamento e confirma.
6. O sistema verifica de novo a quantidade, desconta o stock de quem cede, regista a toma como administrada e validada e guarda o movimento ligado a essa toma.

**Fluxos alternativos**
- **2a.** Ninguém tem quantidade suficiente: o sistema avisa e a toma fica como estava.
- **5a.** O técnico cancela: nada é gravado.
- **5b.** A toma já foi administrada e só falta validar: o técnico apenas confirma.
- **6a.** O stock já não chega: o sistema avisa, não grava nada e volta ao passo 2.

## UC4.06 — Consultar lista a encomendar

**Requisitos:** RF4.07, RF4.09

**Fluxo principal**
1. O técnico abre a lista a encomendar.
2. O sistema mostra os medicamentos cuja quantidade é igual ou inferior à mínima, e de que utente são.
3. O técnico assinala um medicamento como encomendado.
4. O sistema guarda a data da encomenda.

**Fluxos alternativos**
- **2a.** Não há nada a encomendar: o sistema informa o técnico.
- **3a.** O técnico enganou-se: anula o sinal de encomendado e o sistema apaga a data da encomenda.
