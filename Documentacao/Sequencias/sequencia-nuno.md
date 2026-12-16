# Diagrama de sequência — Usar stock de outro utente (UC4.05)

```mermaid
sequenceDiagram
    actor T as Técnico
    participant V as Página usar-stock
    participant C as StockController
    participant B as StockBLL
    participant D as StockDAL
    participant BD as MySQL

    T->>V: Usar stock de outro utente
    V->>C: Pedir quem pode ceder (toma)
    C->>B: listarQuemPodeCeder(toma, lar)
    B->>D: Procurar stocks iguais no lar
    D->>BD: SELECT
    BD-->>D: Stocks
    D-->>B: Stocks
    B-->>C: Stocks com quantidade suficiente
    C-->>V: Lista
    V-->>T: Mostra quem pode ceder

    T->>V: Escolhe quem cede e confirma
    V->>C: Enviar escolha (toma, stock)
    C->>B: usarStock(toma, stock, técnico)
    B->>D: Gravar numa transação
    D->>BD: UPDATE stock, se a quantidade ainda chegar

    alt A quantidade chega
        alt Toma pendente (ainda não está guardada)
            D->>BD: INSERT toma (administrada e validada)
        else Toma já administrada, falta validar
            D->>BD: UPDATE toma (validada)
        end
        D->>BD: INSERT movimento_stock (SAIDA, id_toma)
        D->>BD: COMMIT
        D-->>B: Gravado
        B-->>C: Sucesso
        C-->>V: Mensagem de sucesso
        V-->>T: Toma validada
    else A quantidade já não chega
        D->>BD: ROLLBACK
        D-->>B: Não gravado
        B-->>C: Erro
        C-->>V: Aviso e lista atualizada
        V-->>T: Escolher outro utente
    end
```
