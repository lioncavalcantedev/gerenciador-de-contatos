# Arquitetura

Visão técnica do **gerenciador-de-contatos**: camadas, fluxos e decisões para quem for estender o código.

## Visão em camadas

```
┌─────────────────────────────────────────────────────────┐
│  Browser (HTML + CSS + JS inline nas views)             │
└───────────────────────────┬─────────────────────────────┘
                            │
┌───────────────────────────▼─────────────────────────────┐
│  public/index.php                                         │
│  session_start() → config/routes.php → Core\Route::run()  │
└───────────────────────────┬─────────────────────────────┘
                            │
        ┌───────────────────┼───────────────────┐
        ▼                   ▼                   ▼
  Middlewares          Controllers            abort(404)
  Auth / Guest         App\Controllers.*
        │                   │
        │                   ├── Core\Validacao
        │                   ├── App\Models.*
        │                   └── view() → views/
        ▼
  redirect / sessão
```

Não há container de DI, nem camada de serviço formal: controllers chamam models e helpers diretamente.

## Bootstrap

| Etapa | Arquivo | Responsabilidade |
|-------|---------|------------------|
| Autoload PSR-4 | `composer.json` | `App\` → `app/`, `Core\` → `core/` |
| Helpers globais | `core/functions.php` | `view`, `redirect`, `auth`, `config`, `env`, … |
| Sessão | `public/index.php` | `session_start()` antes das rotas |
| Rotas | `config/routes.php` | Registro fluente em `Core\Route` |

## Roteamento

`Core\Route` mantém um mapa `$routes[$httpMethod][$uri]`.

Cada rota armazena:

- `class` — controller
- `method` — método ou `__invoke` se a rota receber só o nome da classe
- `middleware` — classe opcional com `handle(): bool` (retorno `false` interrompe o pipeline)

Method spoofing: `request()->post('__method', $_SERVER['REQUEST_METHOD'])` permite simular PUT/DELETE via POST no futuro.

**404:** URI/método ausentes → `abort(404)` → `views/404.php` com template padrão `app`.

### Mapa de rotas atual

| Método | URI | Controller | Middleware |
|--------|-----|------------|------------|
| GET | `/` | `IndexController` | `AuthMiddleware` |
| GET | `/logout` | `LogoutController` | `AuthMiddleware` |
| GET/POST | `/login` | `LoginController` | `GuestMiddleware` |
| GET/POST | `/cadastro` | `CadastroController` | `GuestMiddleware` |
| POST | `/contatos` | `ContatoController::store` | `AuthMiddleware` |
| POST | `/contatos/ocultar` | `ContatoController::ocultar` | `AuthMiddleware` |
| GET | `/contatos/{id}` | `ContatoController::show` | `AuthMiddleware` |
| POST | `/contatos/{id}/visualizar` | `ContatoController::visualizar` | `AuthMiddleware` |
| PUT | `/contatos/{id}` | `ContatoController::update` | `AuthMiddleware` |
| DELETE | `/contatos/{id}` | `ContatoController::destroy` | `AuthMiddleware` |

## Autenticação

1. **Login** (`LoginController::store`): valida email/senha, `password_verify`, `session_regenerate_id`, grava `$_SESSION['auth']` com instância de `App\Models\Usuario`.
2. **AuthMiddleware:** se `auth()` for null → `redirect('/login')`.
3. **GuestMiddleware:** se `auth()` existir → `redirect('/')`.
4. **Logout:** limpa sessão e cookie, `redirect('/login')`.

Implicação de segurança: o objeto na sessão inclui o hash da senha. Para produção, considere guardar só `id`, `nome`, `email` ou reidratar o usuário a cada request.

## Camada de apresentação

### Helper `view($nome, $data, $template)`

1. Extrai `$data` para variáveis locais no escopo do partial.
2. Inclui `views/{nome}.php` com output buffering → `$content`.
3. Inclui `views/template/{template}.php`, que imprime `$content`.

Templates:

- **`app`** — área logada (sidebar, email do usuário, tema escuro).
- **`guest`** — login/cadastro + toast de flash (`sucesso` / `erro`).

Partials reutilizáveis: `views/partials/_validation-errors.php`, `_auth-panel.php`, etc.

### UI

- Tailwind CSS 4 e daisyUI 5 via CDN nos templates.
- Design tokens em `public/css/styles.css` (`--background-primary`, `--accent-brand`, …).
- Regra Cursor: `.cursor/rules/daisyui.mdc`.

A listagem (`index.view.php`) agrupa contatos no servidor e implementa filtro + scroll spy + índice alfabético no cliente (script inline).

## Validação

`Core\Validacao::validar($regras, $dados)`:

- Regras simples: `required`, `email`, `strong`, `confirmed`
- Com parâmetro: `min:8`, `max:30`, `unique:usuarios`
- Erros acumulados em `$validacao->validacoes`
- `naoPassou()` persiste em flash `validacoes` e retorna `true` se houver erros

Views guest usam `erros_validacao_ordenados($campos)` e `old_input($campo)` para reexibir o formulário.

## Persistência

### `Core\Database`

- PDO com `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `EMULATE_PREPARES => false`
- SQLite: DSN `sqlite:{caminho}`; MySQL preparado em comentários em `config/config.php`
- `query($sql, $class, $params)` — opcional `PDO::FETCH_CLASS` para hidratar models

**SQLite — foreign keys:** as migrations executam `PRAGMA foreign_keys = ON`, mas a classe `Database` **não** repete o pragma ao abrir a conexão. `ON DELETE CASCADE` em `contatos.usuario_id` pode não valer em runtime até isso ser adicionado no construtor do PDO.

### Models

Padrão: classes com propriedades públicas + métodos estáticos; cada método cria `new Database(config('database'))`.

| Model | Tabela | Observações |
|-------|--------|-------------|
| `Usuario` | `usuarios` | `password_hash` no cadastro |
| `Contato` | `contatos` | Sempre escopar por `usuario_id`; `UNIQUE (usuario_id, email)` |

`App\Support\AgrupadorContatosPorLetra` — domínio puro: primeira letra A–Z (transliteração) ou `#`; ordenação das chaves; `letrasDoIndice()` para o rail A–Z.

`App\Support\GerenciadorFoto` — encapsula todo o ciclo de upload: validação de MIME real (`finfo`), tamanho máximo (2 MB), gravação em `public/uploads/contatos/{userId}/{contatoId}.{ext}` e remoção com proteção contra path traversal.

`App\Support\Criptografador` — AES-256-CBC + HMAC-SHA3-512 sobre telefone e e-mail; chaves lidas de `ENCRYPT_FIRST_KEY` / `ENCRYPT_SECOND_KEY` no `.env`.

### Schema (resumo)

**usuarios:** `id`, `nome`, `email` (unique), `senha`, `criado_em`

**contatos:** `id`, `usuario_id` (FK → usuarios, CASCADE), `nome`, `telefone`, `email`, `foto`, `criptografado`, `email_hash`, `criado_em`, `atualizado_em`, unique `(usuario_id, email)`, índice `(usuario_id, nome COLLATE NOCASE)`, índice único `(usuario_id, email_hash)`

Migrações: arquivos numerados em `database/migrations/`; aplicar manualmente com `sqlite3` (sem runner automático).

## Configuração

`config/config.php` retorna array lido por `config('chave.aninhada')`.

`env('CHAVE', $default)` lê `.env` via `parse_ini_file` (arquivo ignorado pelo git).

Bloco `security` (`ENCRYPT_FIRST_KEY`, `ENCRYPT_SECOND_KEY`) — usado por `App\Support\Criptografador` (AES-256-CBC + HMAC SHA3-512) ao ocultar contatos (`POST /contatos/ocultar`).

## Extensões recomendadas

### Nova rota autenticada

```php
->get('/contatos/novo', [ContatoController::class, 'create'], AuthMiddleware::class)
->post('/contatos', [ContatoController::class, 'store'], AuthMiddleware::class)
```

### Novo formulário com validação

1. Regras em `Validacao::validar`
2. Se `naoPassou()`, re-renderizar view com `dadosView()` (padrão Login/Cadastro)
3. Partial `_validation-errors.php` + `old_input()`

### Novo CRUD de contato

1. Migration só se o schema mudar (preferir novo `00N_*.sql`)
2. Métodos no `App\Models\Contato` com `:usuario_id` em todo WHERE
3. Controller + rotas com `AuthMiddleware`
4. Views com template `app`

## Diagrama: listagem da home

```
IndexController
    │
    ├─ auth() → usuario_id
    ├─ Contato::listarPorUsuarioOrdenadoPorNome($id)
    ├─ AgrupadorContatosPorLetra::agrupar($contatos)
    ├─ AgrupadorContatosPorLetra::letrasDoIndice($grupos)
    └─ view('index.view', [...], 'app')
            └─ index.view.php (seções por letra + JS filtro/índice)
```

## Débitos técnicos documentados

| Item | Impacto |
|------|---------|
| PDO sem `PRAGMA foreign_keys` | `ON DELETE CASCADE` em `contatos.usuario_id` pode não funcionar em runtime |
| Senha na sessão (`$_SESSION['auth']`) | Hash da senha exposto na sessão; considere guardar só `id`, `nome`, `email` |
| Sem runner automático de migrações | Migrações aplicadas manualmente com `sqlite3` |

Atualize este arquivo quando corrigir ou adicionar camadas (ex.: camada Service, router com parâmetros `{id}`).
