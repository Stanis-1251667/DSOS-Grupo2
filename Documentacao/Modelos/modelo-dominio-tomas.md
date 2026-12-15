# Modelo de domínio — Tomás: Terapêuticas e tomas

**Responsável:** Tomás
**Para:** Gui (juntar ao modelo de domínio geral e fazer o ER)

As classes marcadas com o nome de outro colega são dele e só aparecem aqui para mostrar as ligações, com os nomes e atributos que usaram nos seus modelos (Dinis e Nuno). Os atributos estão em camelCase, como nos modelos deles; na BD ficam em minúsculas e sem acentos.

## Diagrama

```mermaid
classDiagram
    direction LR

    class Lar {
        <<Gui>>
    }
    class Utilizador {
        <<Gui>>
        perfil = tecnico
    }
    class Utente {
        <<Dinis>>
        nome
        quarto
        ativo
    }
    class Medicamento {
        <<Dinis>>
        nome
        dose
        viaToma : ViaToma
        ativo
    }
    class MovimentoStock {
        <<Nuno>>
        tipo
        quantidade
        dataHora
        motivo
    }
    class Stock {
        <<Nuno>>
        quantidade
        quantidadeMinima
    }

    class TipoTerapeutica {
        <<enumeração>>
        FIXA
        SOS
    }
    class EstadoTerapeutica {
        <<enumeração>>
        ATIVA
        SUSPENSA
        TERMINADA
    }
    class EstadoToma {
        <<enumeração>>
        ADMINISTRADA
        NAO_ADMINISTRADA
    }
    class MotivoNaoAdministracao {
        <<enumeração>>
        RECUSOU
        AUSENTE
        VOMITOU
        DOSE_PERDIDA
        INDICACAO_CLINICA
        OUTRO
    }

    class Terapeutica {
        quantidade
        tipo : TipoTerapeutica
        dataInicio
        dataFim
        maxTomasDia
        intervaloMinHoras
        estado : EstadoTerapeutica
        motivoEstado
        observacoes
        dataCriacao
    }
    class HorarioToma {
        hora
    }
    class Toma {
        dataHoraPrevista
        dataHoraReal
        quantidade
        estado : EstadoToma
        sos
        motivo
        observacoes
        validada
        dataHoraValidacao
    }

    Lar "1" -- "*" Utente : acolhe
    Utente "1" -- "*" Terapeutica : tem
    Medicamento "1" -- "*" Terapeutica : é prescrito em
    Utilizador "1" -- "*" Terapeutica : cria
    Terapeutica "1" *-- "0..*" HorarioToma : tem horários
    Terapeutica "1" -- "*" Toma : origina
    Utilizador "1" -- "*" Toma : regista
    Utilizador "0..1" -- "*" Toma : valida
    Toma "0..1" -- "0..1" MovimentoStock : origina
    Stock "1" -- "0..*" MovimentoStock : regista
    Utente "1" -- "0..*" Stock : possui
    Medicamento "1" -- "0..*" Stock : é guardado em
```

## Conceitos

### Terapeutica
Prescrição de **um** medicamento a um utente.

| Atributo | Tipo | Notas |
|---|---|---|
| quantidade | decimal | quantidade por toma (por exemplo 1 comprimido, 15 ml). > 0 |
| tipo | TipoTerapeutica | FIXA ou SOS |
| dataInicio | data | |
| dataFim | data, opcional | ≥ dataInicio |
| maxTomasDia | inteiro, opcional | só em SOS |
| intervaloMinHoras | inteiro, opcional | só em SOS |
| estado | EstadoTerapeutica | ATIVA, SUSPENSA, TERMINADA |
| motivoEstado | texto, opcional | porque foi suspensa ou terminada |
| observacoes | texto, opcional | |
| dataCriacao | data e hora | |

A **dose** (por exemplo 500 mg) e a **via** (`viaToma`) são do Medicamento (Dinis) e não se repetem aqui. A terapêutica só guarda a **quantidade** por toma.

### HorarioToma
Horas a que uma terapêutica FIXA é dada todos os dias. Uma terapêutica FIXA tem 1 ou mais; uma SOS não tem nenhum.

| Atributo | Tipo | Notas |
|---|---|---|
| hora | hora | única por terapêutica |

### Toma
Registo de uma administração ou não administração. **Só é criada quando o técnico regista a toma**: as tomas pendentes do plano do dia não ficam guardadas, são calculadas a partir das terapêuticas ativas e dos horários.

| Atributo | Tipo | Notas |
|---|---|---|
| dataHoraPrevista | data e hora | dia + horário; numa SOS é igual à hora real |
| dataHoraReal | data e hora | |
| quantidade | decimal | por defeito a quantidade da terapêutica. **É o que se desconta ao stock.** |
| estado | EstadoToma | ADMINISTRADA ou NAO_ADMINISTRADA |
| sos | booleano | verdadeiro numa toma SOS (conta para a estatística "utentes com mais SOS") |
| motivo | texto, opcional | não administrada: um valor de MotivoNaoAdministracao. SOS: dor, febre, agitação, … |
| observacoes | texto, opcional | |
| validada | booleano | falso até ser validada |
| dataHoraValidacao | data e hora, opcional | |

Uma toma FIXA não pode ser registada duas vezes para a mesma terapêutica e a mesma `dataHoraPrevista`.

## Regras

- Só se escolhem utentes **ativos** do lar do técnico e medicamentos **ativos**. Os medicamentos são comuns a todos os lares (regra do Dinis).
- Um utente com terapêuticas ativas não pode ser desativado (regra do Dinis): para o desativar, primeiro terminam-se as terapêuticas.
- A dataFim, se existir, não pode ser anterior à dataInicio. A quantidade é maior que 0.
- Não se registam tomas de terapêuticas suspensas, terminadas ou fora do período.
- Uma toma validada não se altera nem se apaga.

## Ligação ao stock (combinado com o Nuno)

- O stock é **por utente e por medicamento** (Stock do Nuno). A quantidade da toma e a do stock contam na mesma unidade (comprimidos, ml, …).
- **Quando:** só ao validar a toma (`validada` passa a verdadeiro).
- **Se desconta:**
  - toma ADMINISTRADA (incluindo as SOS): sim;
  - toma NAO_ADMINISTRADA com motivo VOMITOU ou DOSE_PERDIDA: sim, porque o medicamento foi gasto;
  - toma NAO_ADMINISTRADA com outro motivo: não.
- **Quanto:** `Toma.quantidade`, no Stock do utente para o medicamento da terapêutica.
- Ao descontar cria-se um **MovimentoStock** de saída, ligado à toma (Toma 0..1 — 0..1 MovimentoStock, "origina"), feito pelo técnico que validou (Utilizador "efetua" do Nuno).
- Se o utente não tiver stock, o movimento pode sair do Stock de **outro utente do mesmo lar** (UC4.05 do Nuno). O movimento fica ligado ao Stock de quem cede e à Toma de quem tomou. Neste caso a toma é criada já administrada e validada, porque o stock é descontado nesse momento.
- O desconto e a validação da toma ficam na mesma transação.

## Diferenças para os outros modelos (para acertar no modelo geral)

- **Dinis:** no modelo dele há uma classe "Medicamento da terapêutica" entre Terapêutica e Medicamento. No meu, cada terapêutica tem **um só medicamento**, por isso a ligação é direta: Medicamento 1 — * Terapêutica ("é prescrito em"). Um utente que toma 3 medicamentos tem 3 terapêuticas. Assim os horários, os limites de SOS e o stock ficam todos por medicamento.
- **Dinis:** o Medicamento não tem a unidade em que se conta (comprimido, cápsula, ml, gotas, saqueta). Sem ela, o stock e a toma contam em números sem unidade. Proposta: acrescentar `forma` ao Medicamento.
- **Nuno:** a ligação Toma — MovimentoStock fica 0..1 — 0..1 nos dois modelos. O Stock dele é sempre de um utente, por isso não há "stock do lar" separado: o stock do lar é a soma dos stocks dos utentes do lar.

## Pedidos ao Gui (scripts de estrutura)

Tabelas novas `terapeutica`, `horario_toma` e `toma`, com os atributos acima em minúsculas e sem acentos (`data_inicio`, `max_tomas_dia`, …), chaves `id_terapeutica`, `id_horario`, `id_toma`, chaves estrangeiras para `utente`, `medicamento` e `utilizador` (`id_utilizador` de quem criou, de quem registou e de quem validou), e `id_toma` (opcional) em `movimento_stock`. Collation `utf8mb4_unicode_ci`.
