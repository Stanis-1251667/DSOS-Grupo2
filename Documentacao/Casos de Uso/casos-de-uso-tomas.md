# Casos de uso — Tomás: Terapêuticas e tomas

**Responsável:** Tomás
**Ator principal:** Técnico (com sessão iniciada e associado a um lar)
**Ator secundário:** Sistema de stocks (Nuno)

## Diagrama

```mermaid
flowchart LR
    T["👤 Técnico"]
    subgraph Terapêuticas e tomas
        UC1([UC3.01 Consultar plano do dia])
        UC2([UC3.02 Criar terapêutica])
        UC3([UC3.03 Consultar terapêuticas do utente])
        UC4([UC3.04 Editar / suspender / terminar terapêutica])
        UC5([UC3.05 Registar toma administrada])
        UC6([UC3.06 Assinalar toma não administrada])
        UC7([UC3.07 Validar toma])
        UC8([UC3.08 Registar toma SOS])
        UC9([UC3.09 Consultar histórico de tomas])
    end
    S["⚙ Stocks (Nuno)"]
    T --- UC1
    T --- UC2
    T --- UC3
    T --- UC4
    T --- UC5
    T --- UC6
    T --- UC7
    T --- UC8
    T --- UC9
    UC7 -. desconta stock .-> S
```

## Resumo

| ID | Caso de uso | Requisitos |
|---|---|---|
| UC3.01 | Consultar plano do dia | RF3.08, RF3.09, RF3.15, RF3.21 |
| UC3.02 | Criar terapêutica | RF3.01, RF3.02, RF3.03, RF3.07 |
| UC3.03 | Consultar terapêuticas do utente | RF3.04 |
| UC3.04 | Editar, suspender ou terminar terapêutica | RF3.05, RF3.06 |
| UC3.05 | Registar toma administrada | RF3.10, RF3.21 |
| UC3.06 | Assinalar toma não administrada | RF3.11 |
| UC3.07 | Validar toma | RF3.12, RF3.13, RF3.14 |
| UC3.08 | Registar toma SOS | RF3.17, RF3.18, RF3.19, RF3.20 |
| UC3.09 | Consultar histórico de tomas do utente | RF3.16 |

---

## UC3.01 — Consultar plano do dia

| | |
|---|---|
| **Ator** | Técnico |
| **Pré-condições** | O técnico tem sessão iniciada. |
| **Pós-condições** | Nenhuma (só consulta). |

**Fluxo principal**
1. O técnico escolhe "Plano do dia" no menu.
2. O sistema obtém as terapêuticas fixas ativas do lar do técnico com horários marcados para o dia da semana de hoje e, para cada horário, a toma correspondente (se já existir).
3. O sistema junta as tomas SOS registadas hoje.
4. O sistema mostra a lista ordenada por hora, com utente, medicamento (com a dose), quantidade, via e estado (pendente, administrada, não administrada, validada, SOS).

**Fluxos alternativos**
- **2a.** Não há terapêuticas para hoje: o sistema mostra "Não há tomas previstas para este dia".
- **4a.** O técnico filtra por utente ou por estado: o sistema mostra só as linhas que correspondem.
- **4b.** O técnico escolhe outra data: o sistema volta ao passo 2 para essa data.
- **4c.** Uma toma pendente passou da hora há mais de 1 hora: aparece destacada como "Em atraso".
- **4d.** O utente de uma toma pendente não tem stock suficiente do medicamento: a linha mostra "Sem stock" e o botão "Usar stock de outro utente" em vez de "Administrar".

---

## UC3.02 — Criar terapêutica

| | |
|---|---|
| **Ator** | Técnico |
| **Pré-condições** | O técnico tem sessão iniciada. O utente está ativo e pertence ao lar do técnico. O medicamento está ativo. |
| **Pós-condições** | A terapêutica fica guardada como ativa e, se for fixa, entra no plano do dia a partir da data de início. |

**Fluxo principal**
1. O técnico escolhe "Nova terapêutica" (no menu ou na ficha do utente).
2. O sistema mostra o formulário com a lista de utentes ativos do lar e de medicamentos ativos (comuns a todos os lares).
3. O técnico escolhe o utente e o medicamento; o sistema mostra a dose e a via desse medicamento.
4. O técnico indica a quantidade por toma, o tipo "Fixa", a data de início, a data de fim (opcional), as horas das tomas e os dias da semana (vem marcado "Todos os dias"; o técnico pode desmarcar e escolher só alguns, por exemplo segunda e quinta).
5. O técnico carrega em "Guardar".
6. O sistema valida os dados (RN3.01, RN3.02, RN3.08: pelo menos uma hora e um dia da semana).
7. O sistema guarda a terapêutica e um horário por cada dia da semana e hora escolhidos, e mostra "Terapêutica criada".

**Fluxos alternativos**
- **4a.** O técnico escolhe o tipo "SOS": em vez das horas e dos dias, o formulário pede o máximo de tomas por dia e o intervalo mínimo em horas.
- **6a.** Há campos inválidos: o sistema mostra o erro junto a cada campo e não guarda.
- **6b.** O utente já tem uma terapêutica ativa com o mesmo medicamento: o sistema avisa e pede confirmação antes de guardar.

---

## UC3.03 — Consultar terapêuticas do utente

| | |
|---|---|
| **Ator** | Técnico |
| **Pré-condições** | O técnico tem sessão iniciada. |
| **Pós-condições** | Nenhuma. |

**Fluxo principal**
1. O técnico escolhe um utente na lista de utentes do lar.
2. O sistema mostra as terapêuticas do utente: medicamento (com a dose e a via), quantidade, tipo, horários (horas e dias da semana), período e estado.
3. O técnico pode abrir uma terapêutica para a editar (UC3.04) ou criar uma nova (UC3.02).

**Fluxos alternativos**
- **2a.** O utente não tem terapêuticas: o sistema mostra "Sem terapêuticas" e o botão "Nova terapêutica".

---

## UC3.04 — Editar, suspender ou terminar terapêutica

| | |
|---|---|
| **Ator** | Técnico |
| **Pré-condições** | A terapêutica existe, é do lar do técnico e não está terminada. |
| **Pós-condições** | A terapêutica fica alterada. As tomas já registadas não mudam. |

**Fluxo principal**
1. O técnico abre a terapêutica e escolhe "Editar".
2. O sistema mostra o formulário preenchido.
3. O técnico altera a quantidade, os horários (horas e dias da semana), a data de fim ou as observações e guarda.
4. O sistema valida e guarda as alterações.

**Fluxos alternativos**
- **1a.** O técnico escolhe "Suspender": o sistema pede o motivo, muda o estado para suspensa e a terapêutica sai do plano do dia.
- **1b.** O técnico escolhe "Retomar" numa terapêutica suspensa: o estado volta a ativa.
- **1c.** O técnico escolhe "Terminar": o sistema pede confirmação e o motivo, põe a data de fim em hoje e o estado em terminada. Depois de terminar todas as terapêuticas de um utente, o administrador de lar já o pode desativar (RN3.06).
- **4a.** Há campos inválidos: o sistema mostra os erros e não guarda.

---

## UC3.05 — Registar toma administrada

| | |
|---|---|
| **Ator** | Técnico |
| **Pré-condições** | A toma está pendente no plano do dia e a terapêutica está ativa. |
| **Pós-condições** | Fica guardada uma toma com o estado "administrada", a hora real e o técnico. |

**Fluxo principal**
1. No plano do dia, o técnico carrega em "Administrar" numa toma pendente.
2. O sistema mostra a toma (utente, medicamento, quantidade, hora prevista) com a hora real preenchida com a hora atual.
3. O técnico confirma (pode alterar a hora real e escrever uma observação).
4. O sistema guarda a toma como administrada e atualiza a linha no plano.

**Fluxos alternativos**
- **1a.** O utente não tem stock suficiente: o técnico escolhe "Usar stock de outro utente" e segue o UC4.05 do Nuno. No fim, a toma fica administrada **e validada**, porque o stock já foi descontado (não passa pelo UC3.07).
- **4a.** A toma já tinha sido registada por outro técnico (RN3.04): o sistema mostra o aviso e atualiza o plano sem guardar.

---

## UC3.06 — Assinalar toma não administrada

| | |
|---|---|
| **Ator** | Técnico |
| **Pré-condições** | A toma está pendente no plano do dia. |
| **Pós-condições** | Fica guardada uma toma com o estado "não administrada", o motivo e o técnico. |

**Fluxo principal**
1. No plano do dia, o técnico carrega em "Não administrada" numa toma pendente.
2. O sistema pede o motivo (lista) e uma observação.
3. O técnico escolhe o motivo e confirma.
4. O sistema guarda a toma como não administrada e atualiza a linha no plano.

**Fluxos alternativos**
- **3a.** O motivo é "Outro" e a observação está vazia: o sistema pede a observação e não guarda.

---

## UC3.07 — Validar toma

| | |
|---|---|
| **Ator** | Técnico |
| **Ator secundário** | Stocks (Nuno) |
| **Pré-condições** | A toma está registada como administrada ou não administrada e ainda não foi validada. |
| **Pós-condições** | A toma fica validada (data, hora e técnico que validou) e, quando aplicável, o stock fica descontado. |

**Fluxo principal**
1. No plano do dia, o técnico carrega em "Validar" numa toma administrada (ou seleciona várias e carrega em "Validar selecionadas").
2. O sistema mostra o resumo e pede confirmação.
3. O técnico confirma.
4. O sistema verifica que o stock do utente para esse medicamento chega para a quantidade da toma.
5. Numa só transação, o sistema desconta a quantidade ao stock do utente, regista um movimento de stock de saída ligado à toma e marca a toma como validada.
6. O sistema mostra "Toma validada" e a linha passa a "Validada".

**Fluxos alternativos**
- **1a.** A toma é não administrada com motivo "dose perdida" ou "vomitou": segue igual (o medicamento foi gasto).
- **1b.** A toma é não administrada com outro motivo: o sistema marca-a como validada sem mexer no stock (salta os passos 4 e 5 do stock).
- **4a.** O stock do utente deixou de chegar depois de a toma ser registada (por exemplo, outro técnico usou-o): o sistema avisa e mostra os outros utentes do mesmo lar com stock desse medicamento. O técnico escolhe quem cede (UC4.05 do Nuno, só a parte de escolher quem cede, porque a toma já foi dada) e continua no passo 5, descontando ao utente que cede.
- **4b.** Não há stock em lado nenhum: o sistema não valida e mostra "Sem stock: assinalar a encomenda".
- **5a.** Erro na BD: a transação é anulada, a toma continua por validar e o sistema mostra o erro.
- **5b.** Depois de descontar, o stock fica abaixo do mínimo: a parte do Nuno cria o alerta de encomenda.

---

## UC3.08 — Registar toma SOS

| | |
|---|---|
| **Ator** | Técnico |
| **Pré-condições** | O utente tem uma terapêutica SOS ativa. |
| **Pós-condições** | Fica guardada uma toma SOS administrada, com o motivo, que aparece no plano do dia por validar. |

**Fluxo principal**
1. O técnico escolhe "Registar SOS" no menu ou na ficha do utente.
2. O técnico escolhe o utente; o sistema mostra as terapêuticas SOS ativas desse utente.
3. O técnico escolhe a terapêutica, indica a quantidade, o motivo e a hora e confirma.
4. O sistema verifica o máximo de tomas do dia e o intervalo mínimo (RF3.18).
5. O sistema guarda a toma SOS como administrada e mostra "SOS registado".

**Fluxos alternativos**
- **2a.** O utente não tem terapêuticas SOS ativas: o sistema avisa e sugere criar uma (UC3.02).
- **4a.** Já atingiu o máximo do dia: o sistema não guarda e mostra "Máximo de N tomas por dia atingido".
- **4b.** Ainda não passou o intervalo mínimo: o sistema não guarda e mostra "Próxima toma possível às hh:mm".

---

## UC3.09 — Consultar histórico de tomas do utente

| | |
|---|---|
| **Ator** | Técnico |
| **Pré-condições** | O técnico tem sessão iniciada. |
| **Pós-condições** | Nenhuma. |

**Fluxo principal**
1. Na ficha do utente, o técnico escolhe "Histórico de tomas".
2. O sistema mostra as tomas dos últimos 7 dias: data e hora, medicamento, quantidade, estado, motivo, quem registou e quem validou.
3. O técnico pode mudar o intervalo de datas.

**Fluxos alternativos**
- **2a.** Não há tomas no intervalo: o sistema mostra "Sem tomas neste período".
