# Gestão de Terapêuticas – Rodas & Bengalas (DSOS 2º trabalho)

Aplicação web para gerir os utentes, as terapêuticas e os stocks de medicamentos dos lares da Rodas & Bengalas, SA. Feita no âmbito de Desenvolvimento de Software Orientado a Serviços (ISEP, 2026/2027).
Tecnologias: PHP 8.2, HTML, CSS, JavaScript e MySQL (XAMPP).

## Requisitos
- [XAMPP](https://www.apachefriends.org/) (traz o PHP 8.2 e o MySQL)
- [Git](https://git-scm.com/)
- IntelliJ IDEA com a licença Ultimate de estudante (gratuita: pede-se em https://www.jetbrains.com/community/education/#students com o email do ISEP) e o plugin **PHP**

## Como correr o projeto
1. Clona o repositório e abre a pasta no IntelliJ (**File → Open**).
2. Instala o plugin PHP: **File → Settings → Plugins → Marketplace**, pesquisa **PHP** (da JetBrains), instala e reinicia. Se o plugin ficar cinzento com o aviso *available only with Ultimate subscription*, clica em **Activate subscription… → JetBrains Account → Log in** e entra com a conta que tem a licença de estudante.
3. Indica o PHP do XAMPP: **File → Settings → PHP → CLI Interpreter → …**, junta `C:\xampp\php\php.exe` e escolhe **PHP language level 8.2**.
4. Cria o `.env` (ver a secção seguinte) e a base de dados (ver *Scripts da base de dados*).
5. Inicia o site com duplo clique no `iniciar-servidor.bat` (ou, no terminal do IntelliJ, `.\iniciar-servidor.bat`).
6. Abre http://localhost:8000. A página inicial diz se a ligação à base de dados funciona.

## Configurar a base de dados (`.env`)
O `.env` tem as credenciais e **não** vai para o Git.

1. Na raiz do projeto, copia o `.env.example` para um novo ficheiro chamado `.env`.
2. Com o XAMPP, os valores do exemplo já servem (utilizador `root`, sem palavra-passe):

```
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=dsos_terapeuticas
DB_USER=root
DB_PASSWORD=
```

## Scripts da base de dados
Estão na pasta `BD`, numerados pela ordem em que se correm (`NN_descricao.sql`). Corre-os no phpMyAdmin (http://localhost/phpmyadmin → **Importar**) com o MySQL do XAMPP Control Panel ligado.

1. `00_criar_base_de_dados.sql`: cria a base de dados e todas as tabelas. Pode correr várias vezes sem erros.
2. `99_dados_demonstracao.sql` (quando existir): dados para a demonstração.

Uma alteração à base de dados vai num script novo com o número seguinte e também entra no `00`, no mesmo commit.

## Estrutura de pastas

| Pasta | Função |
|---|---|
| `public` | Raiz do site: `index.php` (único ponto de entrada), `css`, `js` e `uploads` (CSV) |
| `src/Model` | Entidades do negócio (`Utente`, `Medicamento`, `Terapeutica`...) |
| `src/Model/Enums` | Enumerações (`Perfil`, `ViaToma`, `EstadoToma`...) |
| `src/DAL` | Acesso a dados: a ligação (`ConexaoBD`) e as classes `...DAL` que falam com a base de dados |
| `src/DAL/Interfaces` | Interfaces da DAL (`I...DAL`) |
| `src/BLL` | Regras de negócio e validações (classes `...BLL` e `Permissoes`) |
| `src/Exception` | Exceções da aplicação (`ValidacaoException`, `DataAccessException`) |
| `src/Controller` | Controladores comuns (`InicioController`, login) |
| `src/Controller/<Área>` | Controladores de cada área: `AdminGeral`, `Administracao`, `Terapeuticas`, `Stock` |
| `src/Util` | Classes de apoio (`Env`, `Sessao`, `Vista`) |
| `src/rotas.php` | Lista das páginas (`?p=rota` → controlador e método) |
| `views` | Ecrãs: `layout.php`, os ecrãs comuns e uma pasta por área, com os nomes dos controladores |
| `BD` | Scripts SQL da base de dados (obrigatório na entrega) |
| `Documentacao` | Análise e design: casos de uso, modelo de domínio, diagramas de classes e de sequência, mockups |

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
| Script SQL | `NN_descricao.sql` | `BD` | `01_tabelas_utentes.sql` |

- Os namespaces seguem as pastas: `src/DAL/TerapeuticaDAL.php` é `App\DAL\TerapeuticaDAL` (carregada sozinha pelo `bootstrap.php`).
- Os controladores só falam com a BLL, e a BLL só fala com a base de dados através das interfaces da DAL.
- SQL sempre com *prepared statements* (`prepare` + `execute`), nunca a juntar valores à query.
- Nos ecrãs, qualquer valor mostrado passa por `Vista::e(...)`.
- Para criar uma página nova: controlador + ecrã + linha em `src/rotas.php`.

## Regras de Git
- Faz `git pull` antes de começar a trabalhar.
- Uma branch por funcionalidade: `feat-descricao` ou `fix-descricao`, em minúsculas (ex.: `feat-importar-csv`).
- Commits curtos, que dizem o que mudou, um por ideia.
- As alterações entram na `main` por pull request revisto por outro elemento.
- Nunca fazer commit do `.env`.

## Entregas

| Entrega | Conteúdo | Data |
|---|---|---|
| 1ª | Análise e design (`Documentacao`) | 17/12/2026 |
| Final | Código + base de dados (`BD`) | até 08/01/2027 |

Formato: ZIP no Moodle com o nome do grupo (ex.: `Grupo99.zip`).
