# Mockups do Elemento 2: utentes, medicamentos e importação CSV

Gestão de Terapêuticas, Rodas & Bengalas, SA (DSOS 2026/2027, 1.ª entrega)
Autor: Dinis Wang

Os mockups foram feitos em HTML simples, sem frameworks, com o estilo comum do grupo (`../mockups.css`, com as cores verde-petróleo do guião). Cada ecrã tem o ficheiro `.html` e uma imagem `.png`. Todos mostram a área do administrador do Lar de Braga.

## 1. Utentes

![Utentes](01-utentes.png)

Lista dos utentes do lar, com pesquisa por nome ou número de utente e filtro por estado. Cada linha tem os botões Ver ficha, Editar e Desativar (ou Reativar). Caso de uso: UC2.01 Consultar utentes.

## 2. Novo utente

![Novo utente](02-novo-utente.png)

Formulário de registo com dois erros de validação: o número de utente já pertence a outro utente do mesmo lar (por isso o sistema mostra o nome dele) e o telefone do contacto de emergência não tem 9 dígitos. Caso de uso: UC2.02 Registar utente.

## 3. Ficha do utente

![Ficha do utente](03-ficha-utente.png)

Dados do utente, contacto de emergência, observações e terapêuticas ativas (uma delas SOS). Mostra o aviso que aparece quando se tenta desativar um utente com terapêuticas ativas. Casos de uso: UC2.04 Ver ficha do utente e UC2.05 Desativar ou reativar utente.

## 4. Medicamentos

![Medicamentos](04-medicamentos.png)

Lista dos medicamentos, comuns a todos os lares, com pesquisa por nome ou princípio ativo e filtros por via de toma, forma e estado. Tem os botões Novo medicamento, Importar CSV e Histórico de importações. Caso de uso: UC2.06 Consultar medicamentos.

## 5. Novo medicamento

![Novo medicamento](05-novo-medicamento.png)

Formulário de registo com o aviso de medicamento repetido (mesmo nome, marca, dose, via de toma e forma). Caso de uso: UC2.07 Registar medicamento.

## 6. Editar medicamento

![Editar medicamento](06-editar-medicamento.png)

Edição de um medicamento que já está em terapêuticas: o nome, a dose, a via de toma e a forma ficam bloqueados. Caso de uso: UC2.08 Editar medicamento.

## 7. Importar medicamentos por CSV

![Importar medicamentos por CSV](07-importar-csv.png)

Formulário para escolher o ficheiro, com as colunas esperadas e o botão para descarregar o ficheiro de exemplo. Por baixo, o relatório de uma importação: linhas lidas, importadas, com erro e repetidas, e a tabela das linhas não importadas com o motivo. Caso de uso: UC2.10 Importar medicamentos por CSV.
