# Mockups do Elemento 2: utentes, medicamentos e importação CSV

Gestão de Terapêuticas, Rodas & Bengalas, SA (DSOS 2026/2027, 1.ª entrega)
Autor: Dinis Wang

Os mockups foram feitos em HTML com Bootstrap 3.3.7, a versão dada na aula 03, ligado pela CDN. Cada ecrã tem o ficheiro `.html` e uma imagem `.png`. Todos mostram a área da administradora do Lar de Braga.

## 1. Utentes

![Utentes](01-utentes.png)

Lista dos utentes do lar, com pesquisa por nome ou número de utente e filtro por estado. Cada linha tem os botões Ver ficha, Editar e Desativar (ou Reativar). Caso de uso: Consultar utentes.

## 2. Novo utente

![Novo utente](02-novo-utente.png)

Formulário de registo com dois erros de validação: o número de utente já pertence a outro utente e o telefone do contacto de emergência não tem 9 dígitos. Caso de uso: Registar utente.

## 3. Ficha do utente

![Ficha do utente](03-ficha-utente.png)

Dados do utente, contacto de emergência, observações e terapêuticas ativas (uma delas SOS). Mostra o aviso que aparece quando se tenta desativar um utente com terapêuticas ativas. Casos de uso: Ver ficha do utente e Desativar ou reativar utente.

## 4. Medicamentos

![Medicamentos](04-medicamentos.png)

Lista dos medicamentos, comuns a todos os lares, com pesquisa por nome ou princípio ativo e filtros por via de toma, forma e estado. Tem os botões Novo medicamento, Importar CSV e Histórico de importações. Caso de uso: Consultar medicamentos.

## 5. Novo medicamento

![Novo medicamento](05-novo-medicamento.png)

Formulário de registo com o aviso de medicamento repetido (mesmo nome, marca, dose, via de toma e forma). Caso de uso: Registar medicamento.

## 6. Editar medicamento

![Editar medicamento](06-editar-medicamento.png)

Edição de um medicamento que já está em terapêuticas: o nome, a dose, a via de toma e a forma ficam bloqueados. Caso de uso: Editar medicamento.

## 7. Importar medicamentos por CSV

![Importar medicamentos por CSV](07-importar-csv.png)

Formulário para escolher o ficheiro, com as colunas esperadas e o botão para descarregar o ficheiro de exemplo. Por baixo, o relatório de uma importação: linhas lidas, importadas, com erro e repetidas, e a tabela das linhas não importadas com o motivo. Caso de uso: Importar medicamentos por CSV.
