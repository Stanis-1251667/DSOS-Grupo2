# Diagrama de sequência — Validar uma toma (UC3.07)

**Responsável:** Tomás
**Caso de uso:** UC3.07 Validar toma (RF3.12, RF3.13, RF3.14)

Segue as camadas do projeto: a vista (`views/terapeuticas/`), o controlador (`src/Controller/Terapeuticas/`), as regras de negócio (`src/BLL/`) e o acesso à BD (`src/DAL/`). A parte do stock é do Nuno.

```mermaid
sequenceDiagram
    autonumber
    actor T as Técnico
    participant V as plano-do-dia (vista)
    participant C as TomaController
    participant S as Sessao
    participant B as TomaBLL
    participant D as TomaDAL
    participant SB as StockBLL (Nuno)
    participant SD as StockDAL (Nuno)
    participant BD as MySQL

    T->>V: carrega em "Validar" numa toma administrada
    V->>T: pede confirmação
    T->>V: confirma
    V->>C: POST validar (idToma)
    C->>S: técnico com sessão e lar
    S-->>C: idUtilizador, idLar

    C->>B: validar(idToma, idUtilizador, idLar)
    B->>D: obterPorId(idToma)
    D->>BD: SELECT toma + terapeutica + utente
    BD-->>D: dados da toma
    D-->>B: Toma

    alt toma não é do lar ou já está validada
        B-->>C: erro
        C-->>V: mensagem de erro
    else toma por validar
        alt administrada, ou não administrada por "vomitou" / "dose perdida"
            B->>SB: temStock(idUtente, idMedicamento, quantidade)
            SB->>SD: obterStock(idUtente, idMedicamento)
            SD->>BD: SELECT stock
            BD-->>SD: quantidade
            SD-->>SB: quantidade
            SB-->>B: sim / não

            alt sem stock do utente
                B-->>C: falta stock (lista de alternativas)
                C-->>V: mostra outros utentes do lar com stock
                Note over T,V: segue no caso de uso "Usar stock de outro utente" (Nuno)
            else com stock
                B->>D: iniciar transação
                D->>BD: START TRANSACTION
                B->>SB: descontar(idUtente, idMedicamento, quantidade, idToma, idUtilizador)
                SB->>SD: UPDATE stock + INSERT movimento_stock (saída, motivo toma, id_toma)
                SD->>BD: UPDATE / INSERT
                B->>D: marcarValidada(idToma, idUtilizador)
                D->>BD: UPDATE toma SET validada = 1
                alt tudo correu bem
                    D->>BD: COMMIT
                    B-->>C: ok
                    C-->>V: "Toma validada. Stock descontado."
                else erro na BD
                    D->>BD: ROLLBACK
                    B-->>C: erro
                    C-->>V: "Não foi possível validar"
                end
            end
        else não administrada por outro motivo
            B->>D: marcarValidada(idToma, idUtilizador)
            D->>BD: UPDATE toma SET validada = 1
            B-->>C: ok
            C-->>V: "Toma validada" (sem mexer no stock)
        end
    end
    V-->>T: plano do dia atualizado
```

## Notas

- O controlador só aceita pedidos de utilizadores com o perfil técnico (RNF3.01) e confirma que a toma é do lar do técnico.
- O valor descontado é a `quantidade` da toma, no Stock do utente para o medicamento da terapêutica (o stock é por utente e medicamento, como no modelo do Nuno).
- Descontar o stock e marcar a toma como validada ficam na mesma transação (RNF3.03): se um falhar, nenhum fica gravado.
- Este diagrama é a validação normal. Se o técnico já sabe que falta stock antes de dar o medicamento, usa o UC4.05 do Nuno, e aí a toma fica administrada e validada logo, sem passar por aqui.
- Se depois do desconto o stock ficar abaixo do mínimo, a parte do Nuno cria o alerta de encomenda (UC3.07, fluxo 5b).
