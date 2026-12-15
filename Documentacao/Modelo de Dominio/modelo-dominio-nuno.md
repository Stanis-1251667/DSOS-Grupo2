# Modelo de domínio — Elemento 4: Stocks

```mermaid
classDiagram
    class Stock {
        quantidade
        quantidadeMinima
        precoUnitario
        dataEncomenda
    }
    class MovimentoStock {
        tipo
        quantidade
        precoUnitario
        dataHora
        motivo
    }
    class Utente
    class Medicamento
    class Toma
    class Utilizador

    Utente "1" -- "0..*" Stock : possui
    Medicamento "1" -- "0..*" Stock : é guardado em
    Stock "1" -- "0..*" MovimentoStock : regista
    Toma "0..1" -- "0..1" MovimentoStock : origina
    Utilizador "1" -- "0..*" MovimentoStock : efetua
```
