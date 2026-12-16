# Casos de uso do Elemento 2: utentes, medicamentos e importação CSV

Gestão de Terapêuticas, Rodas & Bengalas, SA (DSOS 2026/2027, 1.ª entrega)
Autor: Dinis Wang

Diagrama: [casos-de-uso-dinis.png](casos-de-uso-dinis.png) (editável em `casos-de-uso-dinis.drawio`).
Requisitos: [../Requisitos/requisitos-dinis.md](../Requisitos/requisitos-dinis.md).

## Resumo

| UC | Caso de uso | Atores | Requisitos |
|---|---|---|---|
| UC2.01 | Consultar utentes | Administrador do lar, Técnico | RF2.03, RF2.18 |
| UC2.02 | Registar utente | Administrador do lar | RF2.01, RF2.06 |
| UC2.03 | Editar utente | Administrador do lar | RF2.02 |
| UC2.04 | Ver ficha do utente | Administrador do lar, Técnico | RF2.04, RF2.18 |
| UC2.05 | Desativar ou reativar utente | Administrador do lar | RF2.05 |
| UC2.06 | Consultar medicamentos | Administrador do lar, Técnico | RF2.09, RF2.18 |
| UC2.07 | Registar medicamento | Administrador do lar | RF2.07, RF2.11 |
| UC2.08 | Editar medicamento | Administrador do lar | RF2.08 |
| UC2.09 | Desativar ou reativar medicamento | Administrador do lar | RF2.10 |
| UC2.10 | Importar medicamentos por CSV | Administrador do lar | RF2.12, RF2.13, RF2.14, RF2.15, RF2.16 |
| UC2.11 | Consultar histórico de importações | Administrador do lar | RF2.17 |
| UC2.12 | Mudar utente de lar | Administrador geral | RF2.19 |

O Administrador geral é uma especialização do Administrador do lar: faz todos estes casos de uso em qualquer lar e é o único que faz o UC2.12. O Administrador do lar e o Técnico só veem os utentes do seu lar.

---

## UC2.01 Consultar utentes

| | |
|---|---|
| **Atores** | Administrador do lar, Técnico |
| **Pré-condição** | Sessão iniciada com um destes perfis. |
| **Pós-condição** | Nenhuma (só consulta). |

**Fluxo principal**
1. O utilizador abre "Utentes".
2. O sistema lista os utentes ativos do lar, com o nome, o número de utente, o quarto e a idade.
3. O utilizador pode pesquisar por nome ou número de utente e filtrar por estado (ativo ou desativado).

A partir da lista, o Administrador do lar pode registar, editar, desativar ou reativar utentes. Os dois atores podem ver a ficha de um utente.

**Fluxos alternativos**
- **2a. O lar ainda não tem utentes:** o sistema mostra "Ainda não há utentes registados." e, ao Administrador do lar, o botão "Novo utente".
- **3a. A pesquisa não encontra nenhum utente:** o sistema mostra "Nenhum utente encontrado." e mantém a pesquisa escrita.

## UC2.02 Registar utente

| | |
|---|---|
| **Ator** | Administrador do lar |
| **Pré-condição** | Sessão iniciada como administrador do lar (ou administrador geral). |
| **Pós-condição** | Utente novo, ativo, no lar do administrador. |

**Fluxo principal**
1. Em "Utentes", o administrador clica em "Novo utente".
2. Preenche o nome, a data de nascimento, o número de utente, o quarto, o contacto de emergência, as observações e a data de entrada. O administrador geral escolhe também o lar.
3. «include» *Validar dados do utente*: o sistema verifica os campos com as regras de validação dos requisitos.
4. O sistema verifica que não existe outro utente com o mesmo número de utente.
5. O sistema grava o utente e mostra a sua ficha.

**Fluxos alternativos**
- **3a. Dados inválidos:** o sistema assinala os campos a corrigir e volta ao passo 2, sem perder o que foi escrito.
- **4a. O número de utente já existe:** se o utente for do mesmo lar, o sistema diz o nome dele. Se for de outro lar, só diz que o número já está registado, sem mostrar os dados desse utente (RF1.07). Volta ao passo 2.

## UC2.03 Editar utente

| | |
|---|---|
| **Ator** | Administrador do lar |
| **Pré-condição** | O utente é do lar do administrador (ou ele é o administrador geral). |
| **Pós-condição** | Os dados do utente ficam atualizados. |

**Fluxo principal**
1. Na lista ou na ficha do utente, o administrador clica em "Editar".
2. O sistema mostra o formulário com os dados atuais. O lar não aparece no formulário (muda-se no UC2.12).
3. O administrador muda os dados e guarda.
4. «include» *Validar dados do utente*, incluindo o número de utente repetido.
5. O sistema grava as alterações e mostra a ficha.

**Fluxos alternativos**
- **4a. Dados inválidos ou número de utente já usado por outro utente:** o sistema assinala os campos e volta ao passo 3. Tal como no UC2.02, só mostra o nome do outro utente se for do mesmo lar.

## UC2.04 Ver ficha do utente

| | |
|---|---|
| **Atores** | Administrador do lar, Técnico |
| **Pré-condição** | O utente é do lar do utilizador (ou ele é o administrador geral). |
| **Pós-condição** | Nenhuma (só consulta). |

**Fluxo principal**
1. Na lista de utentes, o utilizador clica no nome de um utente.
2. O sistema mostra os dados do utente, o contacto de emergência, as observações e as terapêuticas ativas (Elemento 3).
3. O Administrador do lar vê também os botões "Editar" e "Desativar" (ou "Reativar"). O Administrador geral vê ainda "Mudar de lar". O Técnico só consulta.

**Fluxos alternativos**
- **1a. O utente é de outro lar (endereço escrito à mão):** o sistema recusa o acesso e volta à lista (RF1.07).
- **2a. O utente não tem terapêuticas ativas:** o sistema mostra "Sem terapêuticas ativas."

## UC2.05 Desativar ou reativar utente

| | |
|---|---|
| **Ator** | Administrador do lar |
| **Pré-condição** | O utente é do lar do administrador (ou ele é o administrador geral). |
| **Pós-condição** | O utente fica desativado (deixa de aparecer nas listas de utentes ativos) ou de novo ativo. |

**Fluxo principal**
1. Na lista ou na ficha do utente, o administrador clica em "Desativar" (ou "Reativar").
2. O sistema pede confirmação.
3. O sistema muda o estado do utente. O histórico de terapêuticas, tomas e despesas mantém-se.

**Fluxos alternativos**
- **2a. Ao desativar, o utente tem terapêuticas ativas:** o sistema recusa, diz quantas terapêuticas ativas existem e pede para as terminar primeiro.
- **2b. O administrador cancela:** nada muda.

## UC2.06 Consultar medicamentos

| | |
|---|---|
| **Atores** | Administrador do lar, Técnico |
| **Pré-condição** | Sessão iniciada com um destes perfis. |
| **Pós-condição** | Nenhuma (só consulta). |

**Fluxo principal**
1. O utilizador abre "Medicamentos".
2. O sistema lista os medicamentos ativos com o nome, o princípio ativo, a marca, a dose, a via de toma e a forma.
3. O utilizador pode pesquisar por nome ou princípio ativo e filtrar por via de toma e por estado.

A partir da lista, o Administrador do lar pode registar, editar, desativar ou reativar medicamentos e importar medicamentos por CSV.

**Fluxos alternativos**
- **3a. A pesquisa não encontra nenhum medicamento:** o sistema mostra "Nenhum medicamento encontrado."

## UC2.07 Registar medicamento

| | |
|---|---|
| **Ator** | Administrador do lar |
| **Pré-condição** | Sessão iniciada como administrador do lar (ou administrador geral). |
| **Pós-condição** | Medicamento novo, ativo, disponível em todos os lares. |

**Fluxo principal**
1. Em "Medicamentos", o administrador clica em "Novo medicamento".
2. Preenche o nome, o princípio ativo, a marca, a dose, a via de toma e a forma.
3. «include» *Validar dados do medicamento*.
4. O sistema verifica que não existe outro medicamento com o mesmo nome, marca, dose, via de toma e forma.
5. O sistema grava o medicamento e volta à lista.

**Fluxos alternativos**
- **3a. Dados inválidos:** o sistema assinala os campos a corrigir e volta ao passo 2, sem perder o que foi escrito.
- **4a. O medicamento já existe:** o sistema mostra o medicamento igual e não grava. Se o existente estiver desativado, oferece a opção de o reativar.

## UC2.08 Editar medicamento

| | |
|---|---|
| **Ator** | Administrador do lar |
| **Pré-condição** | O medicamento existe. |
| **Pós-condição** | Os dados do medicamento ficam atualizados. |

**Fluxo principal**
1. Na lista de medicamentos, o administrador clica em "Editar".
2. O sistema mostra o formulário com os dados atuais.
3. O administrador muda os dados e guarda.
4. «include» *Validar dados do medicamento*, incluindo o medicamento repetido.
5. O sistema grava as alterações e volta à lista.

**Fluxos alternativos**
- **2a. O medicamento já está em alguma terapêutica:** o sistema bloqueia os campos nome, dose, via de toma e forma e explica que, para os mudar, é preciso registar um medicamento novo.
- **4a. Dados inválidos ou medicamento repetido:** o sistema assinala os campos e volta ao passo 3.

## UC2.09 Desativar ou reativar medicamento

| | |
|---|---|
| **Ator** | Administrador do lar |
| **Pré-condição** | O medicamento existe. |
| **Pós-condição** | O medicamento fica desativado (não aparece ao criar terapêuticas) ou de novo ativo. |

**Fluxo principal**
1. Na lista de medicamentos, o administrador clica em "Desativar" (ou "Reativar").
2. O sistema pede confirmação e diz em quantas terapêuticas ativas o medicamento está.
3. O sistema muda o estado. As terapêuticas que já usam o medicamento continuam a mostrá-lo.

**Fluxos alternativos**
- **2a. O administrador cancela:** nada muda.

## UC2.10 Importar medicamentos por CSV

| | |
|---|---|
| **Ator** | Administrador do lar |
| **Pré-condição** | Sessão iniciada como administrador do lar (ou administrador geral). |
| **Pós-condição** | As linhas válidas do ficheiro ficam gravadas como medicamentos novos e a importação fica no histórico. |

**Fluxo principal**
1. Em "Medicamentos", o administrador clica em "Importar CSV".
2. O sistema mostra o formato do ficheiro (colunas e exemplo) e um campo para escolher o ficheiro.
3. O administrador escolhe o ficheiro e confirma.
4. O sistema verifica o ficheiro: extensão `.csv`, tamanho até 2 MB, codificação UTF-8 e cabeçalho com as colunas certas.
5. Para cada linha, o sistema faz «include» *Validar dados do medicamento* e verifica se o medicamento já existe.
6. O sistema grava as linhas válidas e regista a importação (quem, quando, ficheiro e resultado).
7. O sistema mostra o relatório: número de linhas importadas, lista das linhas com erro (número da linha e motivo) e lista das linhas repetidas.

**Fluxos alternativos**
- **2a. «extend» *Descarregar ficheiro de exemplo*:** o administrador descarrega um CSV de exemplo com o cabeçalho e algumas linhas preenchidas, e volta ao passo 2.
- **4a. O ficheiro não é CSV, passa de 2 MB, não está em UTF-8 ou o cabeçalho está errado:** o sistema recusa o ficheiro todo, diz qual é o problema e volta ao passo 2. Nada é gravado.
- **5a. Uma linha tem dados inválidos:** essa linha não é gravada e entra no relatório com o motivo. A importação continua nas linhas seguintes.
- **5b. Uma linha repete um medicamento que já existe (ou outra linha do mesmo ficheiro):** essa linha é ignorada e entra no relatório como repetida.
- **6a. Nenhuma linha é válida:** o relatório mostra 0 linhas importadas e a lista dos erros.

## UC2.11 Consultar histórico de importações

| | |
|---|---|
| **Ator** | Administrador do lar |
| **Pré-condição** | Sessão iniciada como administrador do lar (ou administrador geral). |
| **Pós-condição** | Nenhuma (só consulta). |

**Fluxo principal**
1. Em "Medicamentos", o administrador abre "Histórico de importações".
2. O sistema lista as importações, da mais recente para a mais antiga, com a data e hora, quem importou, o nome do ficheiro, as linhas importadas e as linhas com erro.

**Fluxos alternativos**
- **2a. Ainda não houve importações:** o sistema mostra "Ainda não foram feitas importações."

## UC2.12 Mudar utente de lar

| | |
|---|---|
| **Ator** | Administrador geral |
| **Pré-condição** | Sessão iniciada como administrador geral. O utente está ativo. |
| **Pós-condição** | O utente passa a pertencer ao lar novo, com o mesmo número de utente e todo o histórico. |

**Fluxo principal**
1. Na ficha do utente, o administrador geral clica em "Mudar de lar".
2. O sistema mostra o lar atual e a lista dos outros lares ativos.
3. O administrador geral escolhe o lar novo e confirma.
4. O sistema muda o lar do utente. As terapêuticas, as tomas e o stock continuam ligados ao utente e passam a ser vistos pelo lar novo.
5. O sistema mostra a ficha do utente com o lar novo.

**Fluxos alternativos**
- **2a. Não há outro lar ativo:** o sistema mostra "Não há outro lar para onde mudar o utente."
- **3a. O administrador geral cancela:** nada muda.
