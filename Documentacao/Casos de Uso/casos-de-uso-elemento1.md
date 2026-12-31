# Casos de uso – Elemento 1: Contas, lares e estatísticas

Diagrama: [casos-de-uso-elemento1.png](casos-de-uso-elemento1.png) (editável em `casos-de-uso-elemento1.drawio`).
Requisitos: [../Requisitos/requisitos-elemento1.md](../Requisitos/requisitos-elemento1.md).

## Resumo

| UC | Nome | Ator principal | Requisitos |
|---|---|---|---|
| UC1.01 | Iniciar sessão | Utilizador | RF1.01, RF1.02, RF1.03, RF1.06 |
| UC1.02 | Alterar a própria palavra-passe | Utilizador | RF1.05 |
| UC1.03 | Terminar sessão | Utilizador | RF1.04 |
| UC1.04 | Consultar contas | Administrador do lar | RF1.07, RF1.14 |
| UC1.05 | Criar técnico | Administrador do lar | RF1.13 |
| UC1.06 | Editar conta | Administrador do lar | RF1.15 |
| UC1.07 | Desativar ou reativar conta | Administrador do lar | RF1.16 |
| UC1.08 | Repor palavra-passe | Administrador do lar | RF1.17 |
| UC1.09 | Consultar lares | Administrador geral | RF1.11 |
| UC1.10 | Criar lar | Administrador geral | RF1.08 |
| UC1.11 | Editar lar | Administrador geral | RF1.09 |
| UC1.12 | Desativar ou reativar lar | Administrador geral | RF1.10 |
| UC1.13 | Criar administrador do lar | Administrador geral | RF1.12 |
| UC1.14 | Consultar estatísticas | Administrador geral | RF1.18 a RF1.22 |

O Administrador geral é uma especialização do Administrador do lar: faz os UC1.04 a UC1.08 em qualquer lar. O Administrador do lar só os faz no seu lar.

---

## UC1.01 Iniciar sessão

| | |
|---|---|
| **Ator** | Utilizador (Administrador geral, Administrador do lar ou Técnico) |
| **Pré-condição** | Nenhuma sessão iniciada. |
| **Pós-condição** | Sessão iniciada com o id, o nome, o perfil e o lar do utilizador; é aberta a primeira página do seu perfil. |

**Fluxo principal**
1. O utilizador abre a aplicação e o sistema mostra o ecrã de login.
2. O utilizador escreve o nome de utilizador e a palavra-passe e confirma.
3. O sistema procura a conta pelo nome de utilizador e verifica a palavra-passe (`password_verify`).
4. O sistema verifica que a conta está ativa e, se não for o administrador geral, que o lar está ativo.
5. O sistema guarda a data do login, inicia a sessão e abre a primeira página do perfil: o plano do dia (Técnico), as contas (Administrador do lar) ou os lares (Administrador geral).

**Fluxos alternativos**
- **3a. Nome de utilizador ou palavra-passe errados:** o sistema mostra "Nome de utilizador ou palavra-passe incorretos." sem dizer qual dos dois está errado, e volta ao passo 2.
- **4a. Conta ou lar desativados:** o sistema mostra "Esta conta está desativada. Fale com o administrador." e volta ao passo 1.
- **5a. A conta tem de mudar a palavra-passe** (primeiro login ou palavra-passe reposta) — «extend» *Definir palavra-passe nova*: o sistema pede a palavra-passe nova duas vezes, valida-a (mínimo 8 caracteres, com letras e números, diferente da temporária), guarda o *hash* e continua no passo 5.

## UC1.02 Alterar a própria palavra-passe

| | |
|---|---|
| **Ator** | Utilizador |
| **Pré-condição** | Sessão iniciada. |
| **Pós-condição** | A palavra-passe da conta passa a ser a nova. |

**Fluxo principal**
1. O utilizador abre "A minha conta → Mudar palavra-passe".
2. Escreve a palavra-passe atual e a nova duas vezes.
3. O sistema verifica a atual, valida a nova (as mesmas regras do UC1.01, 5a) e guarda o *hash*.
4. O sistema confirma a mudança.

**Fluxos alternativos**
- **3a. A palavra-passe atual está errada, ou as duas novas não coincidem, ou a nova não cumpre as regras:** o sistema diz o que corrigir e volta ao passo 2.

## UC1.03 Terminar sessão

| | |
|---|---|
| **Ator** | Utilizador |
| **Pré-condição** | Sessão iniciada. |
| **Pós-condição** | Sessão destruída; aparece o ecrã de login. |

**Fluxo principal:** o utilizador clica em "Sair"; o sistema termina a sessão e mostra o login.
**Alternativo:** passados 30 minutos sem atividade, o sistema termina a sessão sozinho (RNF06).

## UC1.04 Consultar contas

| | |
|---|---|
| **Ator** | Administrador do lar (ou Administrador geral) |
| **Pré-condição** | Sessão iniciada com um destes perfis. |
| **Pós-condição** | Nenhuma (só consulta). |

**Fluxo principal**
1. O administrador abre "Contas".
2. O sistema lista as contas: nome, nome de utilizador, perfil, lar, estado e último login. O administrador do lar só vê as do seu lar; o administrador geral vê todas.
3. O administrador pode filtrar por lar (só o administrador geral), perfil e estado.

A partir da lista abrem-se o UC1.05 a UC1.08.

## UC1.05 Criar técnico

| | |
|---|---|
| **Ator** | Administrador do lar (ou Administrador geral) |
| **Pré-condição** | Sessão iniciada com um destes perfis. |
| **Pós-condição** | Conta TECNICO ativa no lar, com `mudar_password` ligado. |

**Fluxo principal**
1. Em "Contas", o administrador clica em "Novo técnico".
2. Preenche o nome, o nome de utilizador e o email. O administrador geral escolhe também o lar; o administrador do lar cria sempre no seu.
3. O sistema valida os dados: campos obrigatórios, nome de utilizador único (3 a 50 letras, números, `.` ou `_`) e email válido.
4. «include» *Gerar palavra-passe temporária*: o sistema gera uma palavra-passe aleatória de 10 caracteres e guarda só o *hash*.
5. O sistema cria a conta e mostra a palavra-passe temporária **uma única vez**, para ser entregue ao técnico.

**Fluxos alternativos**
- **3a. Dados inválidos ou nome de utilizador já usado:** o sistema assinala os campos a corrigir e volta ao passo 2, sem perder o que foi escrito.

## UC1.06 Editar conta

| | |
|---|---|
| **Ator** | Administrador do lar (ou Administrador geral) |
| **Pré-condição** | A conta é do lar do administrador (ou ele é o administrador geral). |
| **Pós-condição** | O nome e o email da conta ficam atualizados. |

**Fluxo principal:** na lista de contas, o administrador clica em "Editar", muda o nome e/ou o email e guarda; o sistema valida e grava.
O nome de utilizador, o perfil e o lar não se mudam (para isso cria-se outra conta).

## UC1.07 Desativar ou reativar conta

| | |
|---|---|
| **Ator** | Administrador do lar (ou Administrador geral) |
| **Pré-condição** | A conta é do lar do administrador (ou ele é o administrador geral). |
| **Pós-condição** | A conta fica desativada (não entra) ou de novo ativa. |

**Fluxo principal**
1. Na lista de contas, o administrador clica em "Desativar" (ou "Reativar").
2. O sistema pede confirmação e muda o estado da conta. O histórico (por exemplo as tomas que o técnico validou) mantém-se.

**Fluxos alternativos**
- **1a. É a própria conta:** o botão não aparece e o sistema recusa o pedido.
- **2a. Reativar um administrador de lar quando o lar já tem outro ativo:** o sistema recusa, porque cada lar só tem um administrador ativo.

## UC1.08 Repor palavra-passe

| | |
|---|---|
| **Ator** | Administrador do lar (ou Administrador geral) |
| **Pré-condição** | A conta é do lar do administrador (ou ele é o administrador geral). |
| **Pós-condição** | A conta tem uma palavra-passe temporária nova e `mudar_password` ligado. |

**Fluxo principal**
1. Na lista de contas, o administrador clica em "Repor palavra-passe" e confirma.
2. «include» *Gerar palavra-passe temporária*.
3. O sistema mostra a palavra-passe temporária uma única vez. No login seguinte a pessoa tem de a mudar (UC1.01, 5a).

## UC1.09 Consultar lares

| | |
|---|---|
| **Ator** | Administrador geral |
| **Pré-condição** | Sessão iniciada como administrador geral. |
| **Pós-condição** | Nenhuma (só consulta). |

**Fluxo principal:** o administrador geral abre "Lares"; o sistema lista cada lar com a localidade, o administrador, o número de técnicos, o número de utentes ativos e o estado. A partir da lista abrem-se o UC1.10 a UC1.13.

## UC1.10 Criar lar

| | |
|---|---|
| **Ator** | Administrador geral |
| **Pré-condição** | Sessão iniciada como administrador geral. |
| **Pós-condição** | Lar novo, ativo e ainda sem administrador. |

**Fluxo principal**
1. Em "Lares", o administrador geral clica em "Novo lar".
2. Preenche o nome, a morada, o código postal, a localidade, o telefone e o email.
3. O sistema valida: nome único, código postal no formato `0000-000`, email e telefone válidos quando preenchidos.
4. O sistema grava o lar e sugere criar logo o administrador (UC1.13).

**Fluxos alternativos**
- **3a. Dados inválidos ou nome já usado:** o sistema assinala os campos e volta ao passo 2.

## UC1.11 Editar lar

| | |
|---|---|
| **Ator** | Administrador geral |
| **Pré-condição** | O lar existe. |
| **Pós-condição** | Os dados do lar ficam atualizados. |

**Fluxo principal:** na lista de lares, o administrador geral clica em "Editar", muda os dados e guarda; o sistema valida como no UC1.10 e grava.

## UC1.12 Desativar ou reativar lar

| | |
|---|---|
| **Ator** | Administrador geral |
| **Pré-condição** | O lar existe. |
| **Pós-condição** | O lar fica desativado (as suas contas deixam de entrar) ou de novo ativo. |

**Fluxo principal**
1. Na lista de lares, o administrador geral clica em "Desativar" (ou "Reativar").
2. O sistema mostra quantas contas e utentes ativos o lar tem, pede confirmação e muda o estado. Nada é apagado.

## UC1.13 Criar administrador do lar

| | |
|---|---|
| **Ator** | Administrador geral |
| **Pré-condição** | O lar existe, está ativo e não tem administrador ativo. |
| **Pós-condição** | Conta ADMIN_LAR ativa no lar, com `mudar_password` ligado. |

**Fluxo principal**
1. Na lista de lares, o administrador geral clica em "Criar administrador" no lar escolhido.
2. Preenche o nome, o nome de utilizador e o email.
3. O sistema valida como no UC1.05 e confirma que o lar não tem outro administrador ativo.
4. «include» *Gerar palavra-passe temporária*.
5. O sistema cria a conta e mostra a palavra-passe temporária uma única vez.

**Fluxos alternativos**
- **3a. O lar já tem um administrador ativo:** o sistema recusa e indica quem é; para o trocar, desativa-se primeiro o atual (UC1.07).

## UC1.14 Consultar estatísticas

| | |
|---|---|
| **Ator** | Administrador geral |
| **Pré-condição** | Sessão iniciada como administrador geral. |
| **Pós-condição** | Nenhuma (só consulta). |

**Fluxo principal**
1. O administrador geral abre "Estatísticas".
2. O sistema mostra, para os últimos 30 dias e todos os lares:
   - o número de utentes ativos por lar;
   - o top 10 dos medicamentos mais usados (tomas administradas);
   - o top 10 dos utentes com mais tomas SOS;
   - o número de tomas não administradas por lar.

**Fluxos alternativos**
- **2a. «extend» *Filtrar por lar e por período*:** o administrador escolhe um lar e/ou outro intervalo de datas e o sistema recalcula. Se a data de início for posterior à de fim, o sistema avisa e não recalcula.
- **2b. Ainda não há tomas no período:** cada quadro mostra "Sem dados neste período".
