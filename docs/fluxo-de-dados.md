# Fluxo de dados

Visão do percurso dos dados no **gerenciador-de-contatos**: da requisição HTTP até SQLite, sessão, uploads e resposta ao browser.

Complementa [architecture.md](./architecture.md) com diagramas Mermaid.

## Visão geral — ciclo de requisição

```mermaid
flowchart TB
    subgraph Cliente["Browser"]
        UI[HTML + JS inline<br/>views/index.view.php]
        Forms[Formulários guest<br/>login / cadastro]
    end

    subgraph Entrada["Entrada HTTP"]
        FC[public/index.php<br/>session_start]
        RT[config/routes.php<br/>Core\Route::run]
    end

    subgraph Gate["Middlewares"]
        AM[AuthMiddleware<br/>$_SESSION auth]
        GM[GuestMiddleware]
    end

    subgraph App["Aplicação"]
        CTRL[App\Controllers\*]
        VAL[Core\Validacao]
        SUP[App\Support\*<br/>Agrupador, Formatador, Iniciais]
        MOD[App\Models\*]
    end

    subgraph Persistencia["Persistência"]
        DB[(SQLite<br/>database.sqlite)]
        FS[public/uploads/contatos/<br/>fotos por usuario_id]
        SESS[($_SESSION + Flash)]
    end

    UI -->|GET /| FC
    Forms -->|GET/POST /login, /cadastro| FC
    UI -->|POST /contatos FormData JSON| FC

    FC --> RT
    RT --> AM
    RT --> GM
    AM -->|redirect /login| Forms
    GM -->|redirect /| UI
    AM --> CTRL
    GM --> CTRL

    CTRL --> VAL
    CTRL --> SUP
    CTRL --> MOD
    VAL -->|erros| SESS
    MOD --> DB
    CTRL -->|foto upload| FS
    CTRL -->|auth login| SESS
    MOD -->|foto path| DB

    CTRL -->|view HTML| UI
    CTRL -->|json_response| UI
```

## Fluxos por funcionalidade

### Autenticação, listagem e criar contato

```mermaid
flowchart LR
    subgraph Auth["Autenticação"]
        direction TB
        L1[POST /login] --> L2[Validacao email/senha]
        L2 --> L3[Usuario::buscarPorEmail]
        L3 --> L4[(usuarios)]
        L4 --> L5{password_verify?}
        L5 -->|sim| L6[session_regenerate_id<br/>$_SESSION auth = Usuario]
        L5 -->|não| L7[Flash validacoes]
        L6 --> L8[redirect /]
        C1[POST /cadastro] --> C2[Validacao + unique:usuarios]
        C2 --> C3[Usuario::criar password_hash]
        C3 --> L4
        C3 --> C4[Flash sucesso → /login]
    end

    subgraph Home["Listagem (SSR)"]
        direction TB
        H1[GET / IndexController] --> H2[auth id]
        H2 --> H3[Contato::listarPorUsuarioOrdenadoPorNome]
        H3 --> H4[(contatos WHERE usuario_id)]
        H4 --> H5[AgrupadorContatosPorLetra]
        H5 --> H6[view index.view + template app]
        H6 --> H7[HTML agrupado A–Z + JS filtro/índice]
    end

    subgraph Contato["Criar contato (API)"]
        direction TB
        P1[POST /contatos FormData] --> P2[auth + Validacao]
        P2 --> P3[Contato::emailJaUsadoPorUsuario]
        P3 --> P4[(contatos)]
        P2 --> P5[FormatadorTelefone]
        P5 --> P6[Contato::criar]
        P6 --> P4
        P6 --> P7{foto?}
        P7 -->|sim| P8[GerenciadorFoto::salvar]
        P8 --> P9[public/uploads/...]
        P8 --> P10[Contato::atualizarFoto]
        P10 --> P4
        P6 --> P11[json 201 contato + letra + iniciais]
        P11 --> P12[JS inserirContatoNaLista DOM]
    end
```

## Modelo de dados

```mermaid
erDiagram
    USUARIOS ||--o{ CONTATOS : "possui"
    USUARIOS {
        int id PK
        string nome
        string email UK
        string senha
        datetime criado_em
    }
    CONTATOS {
        int id PK
        int usuario_id FK
        string nome
        string telefone "plain ou cifrado AES-256"
        string email "plain ou cifrado AES-256"
        string foto "path web opcional"
        int criptografado "0 ou 1"
        string email_hash "SHA-256 para unicidade"
        datetime criado_em
        datetime atualizado_em
    }

    SESSAO {
        object auth "Usuario hidratado"
    }
    FLASH {
        array validacoes
        string sucesso
        string erro
    }

    USUARIOS ||--|| SESSAO : "login grava"
    CONTATOS ||--o| UPLOADS : "foto em disco"
```

## Sequência — adicionar contato via modal

```mermaid
sequenceDiagram
    actor U as Usuário
    participant B as Browser (index.view.js)
    participant I as public/index.php
    participant R as Core\Route
    participant M as AuthMiddleware
    participant C as ContatoController
    participant V as Core\Validacao
    participant CT as App\Models\Contato
    participant DB as SQLite
    participant FS as uploads/contatos

    U->>B: Preenche modal + Salvar
    B->>I: POST /contatos (FormData)
    I->>R: run()
    R->>M: handle()
    M->>M: auth() em $_SESSION
    M->>C: store()
    C->>V: validar nome, telefone, email
    C->>CT: emailJaUsadoPorUsuario
    CT->>DB: SELECT
    alt validação falha
        C-->>B: JSON 422 { errors }
    else OK
        C->>CT: criar(...)
        CT->>DB: INSERT contatos
        opt com foto
            C->>FS: GerenciadorFoto::salvar
            C->>CT: atualizarFoto
            CT->>DB: UPDATE foto
        end
        C-->>B: JSON 201 { contato }
        B->>B: inserirContatoNaLista(DOM)
    end
```

## Canais de dados

| Origem | Destino | Formato | Uso |
|--------|---------|---------|-----|
| `$_POST` / `$_FILES` | Controllers | form / multipart | Login, cadastro, criar contato |
| `$_SESSION['auth']` | Middleware + Controllers | objeto `Usuario` | Escopo por `usuario_id` |
| Flash (`$_SESSION`) | Views guest | arrays/mensagens | Erros de validação, toast |
| PDO prepared | SQLite | rows → Models | CRUD de usuários e contatos |
| Disco | `public/uploads/contatos/{userId}/` | JPEG/PNG/WebP | Fotos de contato |
| `json_response` | Browser | JSON | Resposta do POST `/contatos` |
| `view()` | Browser | HTML (SSR) | Home, login, cadastro |

## Rotas e destinos

| Método | URI | Controller | Resposta | Persistência |
|--------|-----|------------|----------|--------------|
| GET | `/` | `IndexController` | HTML (`app`) | `contatos` (leitura) |
| GET/POST | `/login` | `LoginController` | HTML (`guest`) / redirect | `usuarios`, sessão |
| GET/POST | `/cadastro` | `CadastroController` | HTML (`guest`) / redirect | `usuarios`, flash |
| GET | `/logout` | `LogoutController` | redirect | limpa sessão |
| POST | `/contatos` | `ContatoController::store` | JSON 201 | `contatos` + uploads |
| POST | `/contatos/ocultar` | `ContatoController::ocultar` | JSON | `contatos` (cifra) |
| GET | `/contatos/{id}` | `ContatoController::show` | JSON | `contatos` (leitura) |
| POST | `/contatos/{id}/visualizar` | `ContatoController::visualizar` | JSON | `contatos` (leitura + decifra) |
| PUT | `/contatos/{id}` | `ContatoController::update` | JSON | `contatos` + uploads |
| DELETE | `/contatos/{id}` | `ContatoController::destroy` | JSON | `contatos` + uploads |

## Escopo e segurança

- Todo acesso a **contatos** usa `usuario_id` de `auth()->id` nos models (`WHERE usuario_id = :usuario_id`).
- `AuthMiddleware` bloqueia rotas autenticadas sem sessão; `GuestMiddleware` evita login/cadastro duplicado para usuário logado.
- Upload de foto: validação de MIME real (`finfo`), tamanho máximo 2 MB, extensões `jpg` / `png` / `webp`; caminho salvo no banco como URL web (`/uploads/contatos/...`).

## Referências no código

| Peça | Arquivo |
|------|---------|
| Front controller | `public/index.php` |
| Rotas | `config/routes.php` |
| Roteador | `core/Route.php` |
| Sessão / JSON / views | `core/functions.php` |
| Listagem | `app/Controllers/IndexController.php` |
| Criar contato | `app/Controllers/ContatoController.php` |
| Model contatos | `app/Models/Contato.php` |
| Modal + fetch | `views/index.view.php` |
