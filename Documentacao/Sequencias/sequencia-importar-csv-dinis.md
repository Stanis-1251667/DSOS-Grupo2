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
| ImportacaoCsvBLL | BLL | Verifica o ficheiro, percorre as linhas e monta o relatório. |
| MedicamentoBLL | BLL | Valida cada medicamento com as mesmas regras do registo manual. |
| IMedicamentoDAL | DAL | Procura e grava medicamentos na base de dados. |
| IImportacaoDAL | DAL | Grava o registo da importação. |

**Pré-condição:** sessão iniciada como administrador do lar (ou administrador geral). O formulário envia o ficheiro por POST para `index.php?p=importar-medicamentos`.

## Mensagens

1. O administrador envia o ficheiro ao ImportarCsvController: `importar(ficheiro)`.
2. O controlador passa o ficheiro e o id do utilizador à ImportacaoCsvBLL: `importar(ficheiro, idUtilizador)`.
3. A ImportacaoCsvBLL verifica o ficheiro: `verificarFicheiro(ficheiro)`.

**Se o ficheiro for inválido** (não é CSV, passa de 2 MB, não está em UTF-8 ou o cabeçalho está errado):

4. A ImportacaoCsvBLL devolve `ValidacaoException(motivo)` ao controlador.
5. O controlador mostra a página de importação com a mensagem de erro. Nada é gravado.

**Senão, para cada linha do ficheiro:**

6. A ImportacaoCsvBLL pede à MedicamentoBLL para validar a linha: `validar(medicamento)`.
7. A MedicamentoBLL devolve a lista de erros, vazia se a linha for válida.
8. A ImportacaoCsvBLL pergunta à IMedicamentoDAL se o medicamento já existe: `existe(nome, marca, dose, via, forma)`.
9. A IMedicamentoDAL devolve verdadeiro ou falso.

Depois, conforme o caso:

10. Se a linha tem erros, junta-a ao relatório com o número da linha e o motivo.
11. Se o medicamento já existe, junta-a ao relatório como repetida.
12. Senão, grava o medicamento: `inserir(medicamento)`.

**No fim:**

13. A ImportacaoCsvBLL regista a importação na IImportacaoDAL: `registar(importacao)`.
14. A ImportacaoCsvBLL devolve o relatório ao controlador.
15. O controlador mostra a página com o relatório da importação.

## Regras

1. Se o ficheiro for inválido, nada é gravado.
2. Cada linha é validada com as mesmas regras do registo manual (MedicamentoBLL).
3. As linhas válidas são gravadas mesmo que outras tenham erros.
4. A importação guarda quem a fez, quando, o nome do ficheiro e os totais.
5. O controlador só fala com a BLL e só a DAL fala com a base de dados.

