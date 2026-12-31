# Diagrama de sequência: importar medicamentos por CSV

Gestão de Terapêuticas, Rodas & Bengalas, SA (DSOS 2026/2027, 1.ª entrega)
Autor: Dinis Wang

![Diagrama de sequência da importação por CSV](sequencia-importar-csv-dinis.png)

Editável em `sequencia-importar-csv-dinis.drawio`. Corresponde ao caso de uso UC2.10 Importar medicamentos por CSV.

## Participantes

| Participante | Camada | Função |
|---|---|---|
| Administrador do lar | Ator | Escolhe o ficheiro e vê o relatório. |
| ImportarCsvController | Controller | Recebe o ficheiro e mostra a página. |
| ImportacaoCsvBLL | BLL | Verifica e lê o ficheiro, percorre as linhas e monta o relatório. |
| MedicamentoBLL | BLL | Valida cada medicamento com as mesmas regras do registo manual, procura repetidos e grava. |
| IMedicamentoDAL | DAL | Procura e grava medicamentos na base de dados. |
| IImportacaoDAL | DAL | Grava o registo da importação e controla a transação. |

**Pré-condição:** sessão iniciada como administrador do lar (ou administrador geral). O formulário envia o ficheiro por POST para `index.php?p=medicamentos/importar`.

## Mensagens

1. O administrador envia o ficheiro ao ImportarCsvController: `importar(ficheiro)`.
2. O controlador passa o ficheiro à ImportacaoCsvBLL: `importar(ficheiro)`. O utilizador da sessão já foi indicado quando a BLL foi criada.
3. A ImportacaoCsvBLL verifica o ficheiro e lê as linhas: `lerLinhas(ficheiro)`.

**Se o ficheiro for inválido** (não é CSV, passa de 2 MB, não está em UTF-8 ou o cabeçalho está errado):

4. A ImportacaoCsvBLL devolve `ValidacaoException(motivo)` ao controlador.
5. O controlador mostra a página de importação com a mensagem de erro. Nada é gravado.

**Senão:**

6. A ImportacaoCsvBLL inicia uma transação: `iniciarTransacao()`.
7. Regista a importação na IImportacaoDAL: `registar(importacao)`.
8. A IImportacaoDAL devolve o id da importação.

**Para cada linha do ficheiro:**

9. A ImportacaoCsvBLL pede à MedicamentoBLL para registar o medicamento: `registar(dados, idImportacao)`.

Se a linha tem campos errados:

10. A MedicamentoBLL devolve `CamposInvalidosException(erros)`.
11. A ImportacaoCsvBLL junta a linha ao relatório com o motivo: `juntarErro(linha, motivo)`.

Senão, a MedicamentoBLL procura um medicamento igual:

12. Pergunta à IMedicamentoDAL: `procurarIgual(medicamento)`.
13. A IMedicamentoDAL devolve o medicamento igual, ou null se não existir.

Se já existe um igual:

14. A MedicamentoBLL devolve `MedicamentoRepetidoException`.
15. A ImportacaoCsvBLL junta a linha ao relatório como repetida: `juntarRepetida(linha, motivo)`.

Senão:

16. A MedicamentoBLL grava o medicamento: `inserir(medicamento)`.
17. A MedicamentoBLL devolve o id do medicamento.

**No fim:**

18. A ImportacaoCsvBLL grava os totais: `atualizarTotais(importacao)`.
19. Confirma a transação: `confirmar()`.
20. Devolve o relatório ao controlador.
21. O controlador mostra a página com o relatório da importação.

## Regras

1. Se o ficheiro for inválido, nada é gravado.
2. Cada linha é validada com as mesmas regras do registo manual (MedicamentoBLL).
3. As linhas válidas são gravadas mesmo que outras tenham erros.
4. A importação guarda quem a fez, quando, o nome do ficheiro e os totais. Cada medicamento guarda a importação que o criou.
5. Se a base de dados falhar a meio, `cancelar()` desfaz tudo.
6. O controlador só fala com a BLL e só a DAL fala com a base de dados.

