# Requisitos — Elemento 4: Stocks

## Requisitos funcionais

| ID | Requisito | Prioridade |
|---|---|---|
| RF4.01 | O sistema desconta a quantidade da toma ao stock do utente quando a toma é validada e o medicamento foi gasto. | Alta |
| RF4.02 | O técnico consulta o stock geral do lar, com a quantidade que pertence a cada utente. | Alta |
| RF4.03 | O técnico regista a entrada de medicamentos no stock de um utente, indicando a quantidade e o preço unitário. | Alta |
| RF4.04 | Em caso de urgência, o técnico usa o medicamento igual de outro utente do mesmo lar. | Alta |
| RF4.05 | O técnico consulta o stock de um utente. | Alta |
| RF4.06 | O técnico acerta a quantidade de um stock, indicando o motivo. | Média |
| RF4.07 | O sistema mostra os medicamentos a encomendar, quando a quantidade chega ao mínimo. | Alta |
| RF4.08 | O técnico define a quantidade mínima de cada stock. | Média |
| RF4.09 | O técnico assinala um medicamento como encomendado. | Baixa |
| RF4.10 | O técnico consulta os movimentos de um stock. | Média |
| RF4.11 | O técnico consulta a despesa mensal de um utente com medicamentos. | Alta |

## Regras de negócio

| ID | Regra |
|---|---|
| RN4.01 | O medicamento conta como gasto se a toma foi administrada, ou se não foi administrada por o utente ter vomitado ou a dose se ter perdido. Nos outros motivos (recusou, ausente...), não se desconta stock. |
| RN4.02 | Quando se usa o stock de outro utente, a despesa é imputada a quem toma o medicamento e descontada a quem o cede. |
| RN4.03 | A despesa do mês de um utente é a soma das entradas desse mês (quantidade × preço unitário), mais o que usou do stock de outros utentes, menos o que cedeu. As tomas do próprio stock não somam, porque já foram pagas na entrada. Os acertos não alteram a despesa. |
| RN4.04 | O preço unitário do stock é o da última entrada. Cada movimento guarda o preço em vigor nessa data. |
| RN4.05 | Os movimentos de stock são de três tipos: entrada, saída (por uma toma) e acerto. |
