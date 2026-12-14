# Requisitos – Elemento 1: Contas, lares e estatísticas

Gestão de Terapêuticas – Rodas & Bengalas, SA (DSOS 2026/2027, 1ª entrega)

Os requisitos de cada elemento têm um prefixo próprio (`RF1.xx` para o Elemento 1, `RF2.xx` para o Elemento 2, ...), para se juntarem sem conflitos. Os requisitos não funcionais (`RNFxx`) valem para todo o sistema.

## 1. Atores

| Ator | Descrição |
|---|---|
| **Administrador geral** | Tem privilégios totais. Cria e gere os lares e os administradores de cada lar, e consulta as estatísticas de todos os lares. Não pertence a nenhum lar. Pode fazer tudo o que um administrador de lar faz, em qualquer lar. |
| **Administrador do lar** | Um por lar. Gere a aplicação do seu lar: insere os técnicos (Elemento 1), os utentes e os medicamentos (Elemento 2). |
| **Técnico** | Trabalha num só lar. Cria e administra as terapêuticas (Elemento 3) e consulta os stocks (Elemento 4) do seu lar. |

Os três são **Utilizadores**: todos iniciam e terminam sessão e mudam a própria palavra-passe.

## 2. Pressupostos (decisões do grupo)

O enunciado é omisso nestes pontos; o grupo decidiu:

1. **Login** com nome de utilizador e palavra-passe. Credenciais erradas mostram só uma mensagem genérica, sem dizer qual dos dois está errado.
2. **Administrador geral** não está associado a nenhum lar; os outros perfis pertencem sempre a um (e só um) lar.
3. **Um administrador por lar**, como diz o enunciado. Para trocar de administrador, o administrador geral desativa o atual e cria (ou reativa) outro.
4. **Nada se apaga**: lares e contas são **desativados**, para não se perder o histórico das tomas, que guarda o técnico que as validou. Uma conta desativada, ou de um lar desativado, não entra na aplicação.
5. **Palavras-passe**: ao criar uma conta ou ao repor a palavra-passe, o sistema gera uma palavra-passe temporária, mostrada uma única vez a quem criou a conta. No primeiro login a pessoa tem de escolher uma nova.
6. **Estatísticas**: "medicamento mais usado" é o que tem mais **tomas administradas** no período; os medicamentos SOS contam pelas tomas SOS registadas. Lêem as tabelas `utente` (Elemento 2) e `toma` (Elemento 3).
7. A conta inicial do administrador geral (`admin`) é criada pelo script `BD/01_lares_utilizadores.sql`.

## 3. Requisitos funcionais

### Autenticação e sessão (todos os utilizadores)

| ID | Requisito | Prioridade |
|---|---|---|
| RF1.01 | Iniciar sessão com o nome de utilizador e a palavra-passe. | Must |
| RF1.02 | Recusar o login de contas desativadas ou de lares desativados, com uma mensagem própria. | Must |
| RF1.03 | No primeiro login, ou depois de a palavra-passe ser reposta, obrigar a escolher uma palavra-passe nova antes de usar a aplicação. | Must |
| RF1.04 | Terminar sessão. | Must |
| RF1.05 | Alterar a própria palavra-passe, indicando a atual. | Should |
| RF1.06 | Mostrar o menu de acordo com o perfil e recusar o acesso a páginas de outro perfil, mesmo escrevendo o endereço diretamente. | Must |
| RF1.07 | O administrador do lar e o técnico só veem e alteram dados do seu lar. | Must |

### Lares (administrador geral)

| ID | Requisito | Prioridade |
|---|---|---|
| RF1.08 | Criar um lar com nome (único), morada, código postal (`0000-000`), localidade, telefone e email. | Must |
| RF1.09 | Editar os dados de um lar. | Must |
| RF1.10 | Desativar e reativar um lar. | Should |
| RF1.11 | Listar os lares com o administrador, o número de técnicos e o número de utentes de cada um. | Must |

### Contas (administrador geral e administrador do lar)

| ID | Requisito | Prioridade |
|---|---|---|
| RF1.12 | O administrador geral cria o administrador de um lar (nome, nome de utilizador único e email). Não deixa criar um segundo administrador ativo no mesmo lar. | Must |
| RF1.13 | O administrador do lar cria técnicos no seu lar; o administrador geral cria técnicos em qualquer lar. | Must |
| RF1.14 | Listar as contas, com filtro por lar, perfil e estado (ativa ou desativada). | Must |
| RF1.15 | Editar o nome e o email de uma conta. | Should |
| RF1.16 | Desativar e reativar contas. Ninguém pode desativar a própria conta. | Must |
| RF1.17 | Repor a palavra-passe de uma conta: o sistema gera uma temporária, mostra-a uma vez e obriga a mudá-la no login seguinte. | Should |

### Estatísticas (administrador geral)

| ID | Requisito | Prioridade |
|---|---|---|
| RF1.18 | Número de utentes ativos por lar. | Must |
| RF1.19 | Medicamentos mais usados (top 10 por número de tomas administradas). | Must |
| RF1.20 | Utentes que tomam mais medicamentos SOS (top 10 por número de tomas SOS). | Must |
| RF1.21 | Número de tomas não administradas por lar, no período. | Could |
| RF1.22 | Filtrar as estatísticas por lar e por intervalo de datas (por omissão, os últimos 30 dias). | Should |

## 4. Requisitos não funcionais (todo o sistema)

| ID | Categoria | Requisito |
|---|---|---|
| RNF01 | Tecnologia | Aplicação web em PHP 8.2, HTML, CSS e JavaScript, com base de dados MySQL (MariaDB do XAMPP), como pede o enunciado. Sem frameworks PHP. |
| RNF02 | Arquitetura | Camadas separadas: Model, DAL (com interfaces), BLL, Controller e View. Os controladores só falam com a BLL; só a DAL fala com a base de dados. |
| RNF03 | Segurança | Palavras-passe guardadas só como *hash* (`password_hash` / `password_verify`, bcrypt). Nunca em texto. |
| RNF04 | Segurança | Todo o SQL com *prepared statements*; todo o texto mostrado nas páginas é escapado (`htmlspecialchars`). |
| RNF05 | Segurança | O controlo de acesso por perfil e por lar é feito no servidor em todas as páginas, não só escondendo botões. |
| RNF06 | Segurança | A sessão é renovada no login (`session_regenerate_id`) e termina após 30 minutos sem atividade. Os formulários que alteram dados têm *token* CSRF. |
| RNF07 | Segurança | As credenciais da base de dados ficam no ficheiro `.env`, fora do Git. |
| RNF08 | Integridade | Chaves estrangeiras em todas as ligações entre tabelas. Os registos com histórico (lares, contas, utentes, medicamentos) desativam-se em vez de se apagarem. |
| RNF09 | Usabilidade | Interface em português de Portugal, com mensagens de erro que dizem o que corrigir. Datas `dd/mm/aaaa` e horas de 24 h (fuso `Europe/Lisbon`). |
| RNF10 | Usabilidade | As páginas usadas pelos técnicos (tomas e stock) funcionam num tablet (largura mínima de 768 px). |
| RNF11 | Compatibilidade | Funciona nas versões atuais do Chrome, Edge e Firefox. |
| RNF12 | Desempenho | Cada página responde em menos de 2 segundos com os dados de demonstração. |
| RNF13 | Dados | Texto em UTF-8 (`utf8mb4`) do browser à base de dados. |
| RNF14 | Manutenção | Seguir as regras de nomes do README. Cada alteração à base de dados vai num script numerado em `BD/`. |
