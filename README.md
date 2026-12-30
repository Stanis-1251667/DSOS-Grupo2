# Gestão de Terapêuticas – Rodas & Bengalas (DSOS 2º trabalho)

Aplicação web para gerir os utentes, as terapêuticas e os stocks de medicamentos dos lares da Rodas & Bengalas, SA. Feita no âmbito de Desenvolvimento de Software Orientado a Serviços (ISEP, 2026/2027).
Tecnologias: PHP 8.2, HTML, CSS, JavaScript e MySQL (XAMPP no Windows, MAMP no Mac).

## Requisitos
- **Windows:** [XAMPP](https://www.apachefriends.org/) (traz o PHP 8.2 e o MySQL)
- **Mac:** [MAMP](https://www.mamp.info/), versão gratuita, com o PHP 8.2 ou mais recente
- [Git](https://git-scm.com/)
- [VS Code](https://code.visualstudio.com/) com as extensões **PHP Intelephense** e **GitLens**

Não é preciso o Composer: o `.env` é lido por `src/Util/Env.php` e as classes carregam com `spl_autoload_register`.

## Como correr o projeto
1. Clona o repositório e abre a pasta no VS Code:
   ```
   git clone https://github.com/Stanis-1251667/DSOS-Grupo2.git
   ```
2. Cria o `.env` (ver a secção seguinte).
3. Liga o MySQL e cria a base de dados (ver *Scripts da base de dados*).
4. Arranca o site, conforme o teu computador:

### Windows (XAMPP)
1. No XAMPP Control Panel, liga o **MySQL**.
2. Faz duplo clique no `iniciar-servidor.bat` (ou, no terminal do VS Code, `.\iniciar-servidor.bat`).
3. Abre http://localhost:8000.

### Mac (MAMP)
1. Nas preferências do MAMP, em **Web Server**, escolhe como **Document Root** a pasta `public` do projeto.
2. Em **Ports**, confirma o Apache na porta 8888 e o MySQL na 8889.
3. Carrega em **Start** e abre http://localhost:8888.

Aparece o login. As contas de teste estão no início do `BD/99_dados_teste.sql`. A conta `admin` tem de escolher uma palavra-passe nova no primeiro login. Se a base de dados não estiver a funcionar, a mensagem aparece ao tentar entrar.

## Configurar a base de dados (`.env`)
O `.env` tem as credenciais e **não** vai para o Git.

1. Na raiz do projeto, copia o `.env.example` para um novo ficheiro chamado `.env`.
2. Ajusta os valores ao teu computador:

| Variável | Windows (XAMPP) | Mac (MAMP) |
|---|---|---|
| `DB_HOST` | `localhost` | `127.0.0.1` |
| `DB_PORT` | `3306` | `8889` |
| `DB_DATABASE` | `dsos_terapeuticas` | `dsos_terapeuticas` |
| `DB_USER` | `root` | `root` |
| `DB_PASSWORD` | (vazia) | `root` |

No Windows, os valores do `.env.example` já servem. No Mac usa-se `127.0.0.1` porque, com `localhost`, o PHP pode ignorar a porta.

## Scripts da base de dados
Estão na pasta `BD`, numerados pela ordem em que se correm (`NN_descricao.sql`). Corre-os por ordem no phpMyAdmin, em **Importar** (Windows: http://localhost/phpmyadmin, com o Apache também ligado; Mac: pela página inicial do MAMP).

| Script | O que faz |
|---|---|
| `00_criar_base_de_dados.sql` | Cria a base de dados `dsos_terapeuticas` |
| `01_lares_utilizadores.sql` | Tabelas `lar` e `utilizador` e a conta inicial do administrador geral |
| `02_utentes_medicamentos.sql` | Tabelas `utente`, `importacao_csv` e `medicamento` |
| `03_terapeuticas_tomas.sql` | Tabelas `terapeutica`, `horario_toma` e `toma` |
| `04_stocks.sql` | Tabelas `stock` e `movimento_stock` |
| `99_dados_teste.sql` | Dados de teste fictícios: lares, contas, utentes, medicamentos, terapêuticas, tomas e stocks |

- O `99_dados_teste.sql` corre uma só vez, no fim. As datas contam a partir do dia em que se corre: para ter tomas recentes, apaga a base de dados e corre todos outra vez.
- As contas de teste estão no início do `99_dados_teste.sql`. Por exemplo `helena.costa` (administradora de lar) e `ana.silva` (técnica), com a palavra-passe `teste1234`.
- Só o Gui altera ou acrescenta scripts de estrutura. Quem precisar de uma tabela ou coluna nova pede-lha.
- Os scripts não alteram tabelas que já existem. Quando um script mudar, apaga a base de dados `dsos_terapeuticas` no phpMyAdmin e corre todos outra vez, por ordem.
- Tabelas e colunas em minúsculas e sem acentos, com chaves `id_<tabela>` (`id_lar`, `id_utente`).
- O desenho de todas as tabelas está em `Documentacao/Modelos/modelo-er-dicionario-dados.md`.

## Estrutura de pastas

| Pasta | Função |
|---|---|
| `public` | Raiz do site: `index.php` (único ponto de entrada), `css`, `js` e `uploads` (CSV) |
| `src/Model` | Entidades do negócio (`Utente`, `Medicamento`, `Terapeutica`...) |
| `src/Model/Enums` | Enumerações (`Perfil`, `ViaToma`, `EstadoToma`...) |
| `src/DAL` | Acesso a dados: a ligação (`ConexaoBD`) e as classes `...DAL` que falam com a base de dados |
| `src/DAL/Interfaces` | Interfaces da DAL (`I...DAL`) |
| `src/BLL` | Regras de negócio e validações (classes `...BLL` e `Permissoes`) |
| `src/Exception` | Exceções da aplicação (`ValidacaoException`, `CamposInvalidosException`, `AcessoRecusadoException`, `DataAccessException`) |
| `src/Controller` | Controladores comuns (`InicioController`, login) |
| `src/Controller/<Área>` | Controladores de cada área: `AdminGeral`, `Administracao`, `Terapeuticas`, `Stock` |
| `src/Util` | Classes de apoio (`Env`, `Sessao`, `Vista`) |
| `src/rotas.php` | Lista das páginas (`?p=rota` → controlador e método) |
| `views` | Ecrãs: `layout.php`, os ecrãs comuns e uma pasta por área, com os nomes dos controladores |
| `BD` | Scripts SQL da base de dados (obrigatório na entrega) |
| `Documentacao` | Análise e design: requisitos, casos de uso, modelo de domínio, modelo ER e dicionário de dados, diagramas de sequência, mockups |

### Áreas (perfis do enunciado)

| Área | Quem usa | O que tem |
|---|---|---|
| `AdminGeral` | Administrador geral | Criar lares, estatísticas (utentes por lar, medicamentos mais usados, utentes com mais SOS) |
| `Administracao` | Administrador do lar | Utentes, técnicos, medicamentos e importação de medicamentos por CSV |
| `Terapeuticas` | Técnico | Criar terapêuticas, administrar e validar as tomas (ou marcar como não administradas) |
| `Stock` | Técnico | Stock de cada utente e stock geral do lar, medicamentos a encomendar |

## Regras de nomes
Seguir sempre estas regras nas classes e nos ficheiros novos:

| O quê | Nome | Pasta | Exemplo |
|---|---|---|---|
| Entidade | `Xxx` | `src/Model` | `Terapeutica` |
| Enumeração | `Xxx` | `src/Model/Enums` | `ViaToma` |
| Interface da DAL | `IXxxDAL` | `src/DAL/Interfaces` | `ITerapeuticaDAL` |
| Acesso a dados | `XxxDAL` | `src/DAL` | `TerapeuticaDAL` |
| Regras de negócio | `XxxBLL` | `src/BLL` | `TerapeuticaBLL` |
| Exceção | `XxxException` | `src/Exception` | `ValidacaoException` |
| Controlador | `XxxController` | `src/Controller/<Área>` (ou `src/Controller` se servir todas) | `Controller/Stock/VerStockController` |
| Ecrã | `xxx-view.php`, com o mesmo nome do controlador | `views/<área>` | `views/stock/ver-stock-view.php` |
| Script SQL | `NN_descricao.sql` | `BD` | `01_lares_utilizadores.sql` |

- Os namespaces seguem as pastas: `src/DAL/TerapeuticaDAL.php` é `App\DAL\TerapeuticaDAL` (carregada sozinha pelo `bootstrap.php`).
- Os controladores só falam com a BLL, e a BLL só fala com a base de dados através das interfaces da DAL.
- SQL sempre com *prepared statements* (`prepare` + `execute`), nunca a juntar valores à query.
- Nos ecrãs, qualquer valor mostrado passa por `Vista::e(...)`.
- Para criar uma página nova: controlador + ecrã + linha em `src/rotas.php`. Os perfis que a abrem estão em `src/BLL/Permissoes.php`.
- Um formulário que altera dados usa `method="post"`, escrito assim. O token CSRF é posto e verificado sozinho.

## Regras de Git
- Antes de começar: `git checkout main` e `git pull`.
- Um ramo por tarefa, com o número da tarefa: `feature/NN-descricao` (ex.: `feature/12-importar-csv`).
- Commits pequenos, com o número no início: `#NN o que mudou` (ex.: `#12 valida colunas do CSV`).
- Ninguém faz push direto para o `main`. As alterações entram por pull request, revisto e testado por outro elemento.
- Quem abriu o pull request resolve os conflitos.
- Nunca fazer commit do `.env`.

## Entregas

| Entrega | Conteúdo | Data |
|---|---|---|
| 1ª | Análise e design (`Documentacao`) | 17/12/2026 |
| Final | Código + base de dados (`BD`) | até 08/01/2027 |

Formato: ZIP no Moodle com o nome do grupo (ex.: `Grupo99.zip`).
