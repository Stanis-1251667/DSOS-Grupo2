# DSOS – 2º Trabalho: Gestão de Terapêuticas

Aplicação web para a Rodas & Bengalas, SA: gestão de utentes, terapêuticas e stocks de medicamentos nos lares.
Tecnologias: PHP, HTML, CSS, JavaScript e MySQL (ISEP, DSOS 2026/2027).

## Estrutura

```
BD/          Script da base de dados (schema.sql) — obrigatório na entrega
config/      Configuração (config.php é local e não vai para o Git)
docs/        Análise e design (1ª entrega)
public/      Raiz do site: páginas PHP, css/, js/
src/         Código PHP partilhado (ligação à BD, funções, etc.)
```

## Setup (cada elemento do grupo faz isto uma vez)

1. **Instalar**
   - [XAMPP](https://www.apachefriends.org/) (traz PHP 8 e MySQL/MariaDB)
   - [Git](https://git-scm.com/)
   - [VS Code](https://code.visualstudio.com/) — ao abrir a pasta aceita as extensões recomendadas

2. **Clonar o repositório**
   ```
   git clone <URL-do-repositório>
   cd DSOS-Trabalho2
   ```

3. **Base de dados**
   - Abre o XAMPP Control Panel e inicia o **MySQL**.
   - Em http://localhost/phpmyadmin → *Importar* → escolhe `BD/schema.sql`.

4. **Configuração**
   - Copia `config/config.example.php` para `config/config.php`.
   - Ajusta utilizador/password da BD se não usares os valores do XAMPP (`root`, sem password).

5. **Correr o site**
   - No VS Code: `Ctrl+Shift+B` (tarefa *Iniciar servidor PHP*), ou no terminal:
     ```
     C:\xampp\php\php.exe -S localhost:8000 -t public
     ```
   - Abre http://localhost:8000 — a página inicial indica se a ligação à BD está a funcionar.

## Regras do grupo (Git)

- Faz sempre `git pull` antes de começar a trabalhar.
- Cria um branch por funcionalidade: `git checkout -b feature/nome-da-funcionalidade`.
- Commits pequenos e com mensagens claras (ex.: `Adiciona listagem de utentes`).
- Faz merge para `main` através de Pull Request no GitHub.
- Alterações à BD: atualiza **sempre** `BD/schema.sql` no mesmo commit.
- Nunca faças commit de `config/config.php` (já está no `.gitignore`).

## Entregas

| Entrega | Conteúdo | Data |
|---|---|---|
| 1ª | Análise e design (`docs/`) | 17/12/2026 |
| Final | Código + base de dados | até 08/01/2027 |

Formato: ZIP no Moodle com o nome do grupo (ex.: `Grupo99.zip`).
