# Requisitos — Tomás: Terapêuticas e tomas

**Responsável:** Tomás
**Perfil:** Técnico
**Área no código:** `src/Controller/Terapeuticas/`, `views/terapeuticas/`

## Âmbito

O técnico de um lar cria as terapêuticas dos utentes desse lar, consulta o plano do dia, regista as tomas (administradas ou não administradas), valida-as e regista as tomas SOS. A validação de uma toma é o momento em que o stock é descontado (área do Nuno).

## Definições

| Termo | Significado |
|---|---|
| Terapêutica | Prescrição de um medicamento a um utente: quantidade por toma, horários (horas e dias da semana) e período (início e fim). Pode ser **fixa** (horários definidos) ou **SOS** (só quando é preciso). Cada terapêutica tem um só medicamento. |
| Dose / via | Dados do medicamento (Dinis), por exemplo "500 mg" e "oral". Não se repetem na terapêutica. |
| Quantidade | Quanto se dá em cada toma (por exemplo 1 comprimido, 15 ml). É o que se desconta ao stock. |
| Toma | Registo de uma administração (ou não administração) de uma terapêutica num dia e hora. |
| Plano do dia | Lista das tomas previstas para um dia no lar, calculada a partir das terapêuticas fixas ativas. |
| Toma SOS | Toma de uma terapêutica SOS, registada quando o utente precisa, com o motivo. |
| Validar | Confirmar uma toma já registada. Só uma toma validada mexe no stock. |

## Requisitos funcionais

### Terapêuticas

| ID | Requisito | Prioridade |
|---|---|---|
| RF3.01 | O técnico pode criar uma terapêutica para um utente do seu lar, indicando o medicamento, a quantidade por toma, o tipo (fixa ou SOS), a data de início e, opcionalmente, a data de fim e observações. A dose e a via aparecem a partir do medicamento escolhido. | Alta |
| RF3.02 | Numa terapêutica fixa, o técnico indica um ou mais horários de toma (por exemplo 08:00, 14:00, 20:00) e os dias da semana em que é dada. Por defeito vem marcado "Todos os dias", mas o técnico pode escolher só alguns (por exemplo, segunda e quinta). | Alta |
| RF3.03 | Numa terapêutica SOS, o técnico indica o número máximo de tomas por dia e o intervalo mínimo entre tomas (em horas). | Alta |
| RF3.04 | O técnico pode consultar a lista de terapêuticas de um utente, com o estado de cada uma (ativa, suspensa ou terminada). | Alta |
| RF3.05 | O técnico pode editar uma terapêutica ativa. As tomas já registadas não são alteradas. | Média |
| RF3.06 | O técnico pode suspender, retomar ou terminar uma terapêutica, indicando o motivo. Uma terapêutica suspensa ou terminada não aparece no plano do dia. | Média |
| RF3.07 | O sistema só deixa escolher utentes ativos do lar do técnico com sessão iniciada e medicamentos ativos (os medicamentos são comuns a todos os lares). | Alta |

### Plano do dia e tomas

| ID | Requisito | Prioridade |
|---|---|---|
| RF3.08 | O técnico pode consultar o plano do dia do seu lar, com as tomas das terapêuticas fixas marcadas para o dia da semana dessa data (mais as SOS registadas nesse dia), ordenado por hora, com o utente, o medicamento (com a dose), a quantidade, a via e o estado da toma. | Alta |
| RF3.09 | O plano do dia pode ser filtrado por utente e por estado (pendente, administrada, não administrada, validada). Por defeito mostra o dia de hoje. | Média |
| RF3.10 | O técnico pode registar uma toma do plano como **administrada**. O sistema guarda a data e hora reais e o técnico que a registou. | Alta |
| RF3.11 | O técnico pode assinalar uma toma como **não administrada**, escolhendo o motivo (utente recusou, utente ausente, vomitou, dose perdida, indicação clínica, outro) e escrevendo uma observação. | Alta |
| RF3.12 | O técnico pode **validar** uma toma administrada ou não administrada. A toma fica fechada e já não pode ser alterada. | Alta |
| RF3.13 | Ao validar uma toma administrada, o sistema desconta a quantidade da toma ao stock do utente para esse medicamento e regista um movimento de stock de saída ligado à toma (Nuno). Se o utente não tiver stock suficiente, o sistema avisa e deixa usar o stock de outro utente do mesmo lar (UC4.05 do Nuno). | Alta |
| RF3.14 | Ao validar uma toma não administrada com o motivo "dose perdida" ou "vomitou", o sistema também desconta a quantidade ao stock, porque o medicamento foi gasto. Nos outros motivos não desconta. | Média |
| RF3.15 | Uma toma pendente cuja hora já passou há mais de 1 hora aparece destacada como **em atraso**. | Média |
| RF3.16 | O técnico pode consultar o histórico de tomas de um utente, filtrado por datas. | Média |
| RF3.21 | No plano do dia, uma toma pendente cujo utente não tem stock suficiente aparece com o aviso "Sem stock" e a opção "Usar stock de outro utente" (UC4.05). Quando a toma é dada com stock de outro utente, fica registada como administrada e validada ao mesmo tempo, porque o stock já foi descontado nesse momento. | Alta |

### SOS

| ID | Requisito | Prioridade |
|---|---|---|
| RF3.17 | O técnico pode registar uma toma SOS de uma terapêutica SOS ativa, indicando o motivo (por exemplo dor, febre, agitação) e a quantidade dada. | Alta |
| RF3.18 | O sistema não deixa registar uma toma SOS se o utente já atingiu o máximo de tomas desse dia ou se ainda não passou o intervalo mínimo desde a última. Mostra a hora a partir da qual pode tomar. | Alta |
| RF3.19 | As tomas SOS aparecem no plano do dia e são validadas como as outras. | Alta |
| RF3.20 | As tomas SOS ficam guardadas de forma a permitir contar as tomas SOS por utente (estatística do Gui). | Alta |

## Requisitos não funcionais

| ID | Requisito |
|---|---|
| RNF3.01 | Só utilizadores com o perfil técnico acedem às páginas desta área. Um técnico só vê dados do seu lar. |
| RNF3.02 | Os estados da toma mostram-se sempre com ícone e texto, com as cores do guião: administrada, não administrada e SOS. |
| RNF3.03 | Validar uma toma e descontar o stock é uma única operação na BD (transação): ou acontecem as duas, ou nenhuma. |
| RNF3.04 | Todas as datas e horas são guardadas no formato da BD (`DATETIME`) e mostradas em `dd/mm/aaaa hh:mm`. |
| RNF3.05 | Os formulários validam os campos no browser (JavaScript) e outra vez no servidor (PHP). |

## Regras de negócio

- **RN3.01** A data de fim de uma terapêutica, se existir, não pode ser anterior à data de início.
- **RN3.02** A quantidade por toma tem de ser um número maior que 0.
- **RN3.03** Não se pode registar uma toma de uma terapêutica suspensa, terminada ou fora do período.
- **RN3.04** Não se pode registar a mesma toma fixa (terapêutica + dia + horário) duas vezes.
- **RN3.05** Uma toma validada não pode ser editada nem apagada.
- **RN3.06** Um utente com terapêuticas ativas não pode ser desativado (regra do Dinis). Para o desativar, o técnico termina primeiro as terapêuticas.
- **RN3.07** A quantidade da toma e a quantidade do stock contam na mesma unidade (comprimidos, ml, …).
- **RN3.08** Uma terapêutica fixa tem pelo menos uma hora e um dia da semana. A mesma terapêutica não pode ter o mesmo dia e a mesma hora repetidos.

## Dependências

| Com | O quê |
|---|---|
| Gui | Sessão e perfil do técnico, lar do técnico; estatística "utentes com mais SOS" conta as tomas com `sos` verdadeiro. |
| Dinis | Utente (nome, quarto, ativo) e Medicamento (nome, dose, viaToma, forma, ativo), comuns a todos os lares. A terapêutica liga-se diretamente ao Medicamento. |
| Nuno | Stock por utente e medicamento; validar uma toma cria um MovimentoStock de saída ligado à toma (Toma 0..1 — 0..1 MovimentoStock). |
