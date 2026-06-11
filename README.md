# Gerenciador de contatos

Aplicação web em PHP 8+ para cadastro de usuários, login e listagem de contatos com índice alfabético (estilo agenda). Usa um mini-framework próprio (roteamento, views, PDO) — **não** é Laravel nem Symfony.

Documentação complementar:

- [Arquitetura e fluxos](docs/architecture.md)
- [Migrações SQLite](database/migrations/README.md)

## Requisitos

- PHP >= 8.0 com extensões `pdo`, `pdo_sqlite`, `mbstring` (recomendado: `intl` para agrupamento de letras com acento)
- [Composer](https://getcomposer.org/)
- SQLite 3 (`sqlite3` no terminal, para aplicar migrações)

## Instalação

```bash
composer install
cp .env.example .env   # opcional; valores padrão existem em config/config.php
```

### Banco de dados

Na raiz do repositório:

```bash
touch database/database.sqlite

sqlite3 database/database.sqlite < database/migrations/001_usuarios.sql
sqlite3 database/database.sqlite < database/migrations/002_contatos.sql
sqlite3 database/database.sqlite < database/migrations/004_contatos_foto.sql
sqlite3 database/database.sqlite < database/migrations/005_contatos_criptografia.sql
```

Dados de exemplo para o índice A–Z (opcional; exige usuário com `id = 1`, ex.: primeiro cadastro):

```bash
sqlite3 database/database.sqlite < database/migrations/003_seed_contatos_indice_teste.sql
```

Detalhes, ordem das migrações e FK no SQLite: [database/migrations/README.md](database/migrations/README.md).

## Executar em desenvolvimento

O document root deve ser a pasta `public/`:

```bash
php -S localhost:8000 -t public
```

Acesse [http://localhost:8000](http://localhost:8000). Rotas públicas: `/login`, `/cadastro`. A home `/` exige login.

## Estrutura do projeto

```
public/           Front controller (index.php) e assets
config/           Rotas e configuração (database, security)
core/             Roteador, Request, Database, Validação, helpers
app/
  Controllers/    Casos de uso HTTP
  Models/         Acesso a dados (PDO)
  Middlewares/    Auth / Guest
  Support/        Lógica de domínio reutilizável (agrupamento A–Z, upload de foto, criptografia…)
views/            Páginas (*.view.php), templates e partials
database/         database.sqlite e migrations SQL
docs/             Arquitetura (architecture.md)
```

## Fluxo de uma requisição

1. `public/index.php` — autoload, sessão, carrega rotas
2. `config/routes.php` — define URI → controller + middleware
3. `Core\Route::run()` — middleware, depois método do controller
4. Controller — models / validação
5. `view()` em `core/functions.php` — renderiza `views/{nome}.php` dentro de `views/template/{app|guest}.php`

## Onde alterar o quê

| Objetivo | Onde |
|----------|------|
| Nova rota | `config/routes.php` |
| Regra de acesso (logado / visitante) | `app/Middlewares/` |
| Lógica HTTP | `app/Controllers/` |
| SQL / entidades | `app/Models/` |
| Regras de formulário | `Core\Validacao` + flash `validacoes` |
| Página HTML | `views/*.view.php` + `views/partials/` |
| Layout autenticado / guest | `views/template/app.php`, `guest.php` |
| Estilos e tokens | `public/css/styles.css` + daisyUI/Tailwind (CDN) |
| Schema do banco | `database/migrations/` (novo arquivo numerado) |

## Convenções

- **Views:** nome `algo.view` → arquivo `views/algo.view.php`; terceiro argumento de `view()` é o template (`app` ou `guest`).
- **Controllers invokable:** rota pode apontar só para a classe; o router chama `__invoke`.
- **Sessão:** usuário logado em `$_SESSION['auth']`; helper `auth()`.
- **Validação:** `Validacao::validar([...], request()->postAll())`; erros via `flash()` e `old_input()` nas views.
- **Contatos:** sempre filtrar por `usuario_id` do usuário autenticado.

## Estado atual (funcionalidades)

| Área | Status |
|------|--------|
| Cadastro e login | Implementado |
| Logout | Implementado |
| Listagem de contatos + índice A–Z + busca (client-side) | Implementado |
| Criar contato (modal + foto opcional) | Implementado |
| Editar contato (modal + PUT) | Implementado |
| Ocultar / criptografar contatos (cadeado do cabeçalho) | Implementado |
| Revelar contato com senha (cadeado da linha) | Implementado |
| Excluir contato | Implementado |

## Variáveis de ambiente

Copie `.env.example` para `.env`. Chaves suportadas por `env()`:

- `ENCRYPT_FIRST_KEY`, `ENCRYPT_SECOND_KEY` — criptografia de telefone/e-mail (`App\Support\Criptografador`). Gere chaves fortes com `openssl_random_pseudo_bytes` (ver `.env.example`).

O caminho do SQLite está em `config/config.php` (`database.database`), não no `.env`.

## Desenvolvimento com Cursor

Regras em `.cursor/rules/`:

- `php-project.mdc` — stack e convenções deste repositório
- `daisyui.mdc` — UI com Tailwind 4 + daisyUI 5

## Licença

Projeto educacional (Rocketseat).
