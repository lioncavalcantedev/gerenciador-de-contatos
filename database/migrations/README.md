# Migrações SQLite

Scripts SQL versionáveis para o banco `database/database.sqlite` (caminho em `config/config.php` → `database.database`).

## Banco do zero (clone novo)

Crie o arquivo SQLite vazio e rode **todas** as migrações **em ordem numérica** do nome do arquivo:

```bash
touch database/database.sqlite

sqlite3 database/database.sqlite < database/migrations/001_usuarios.sql
sqlite3 database/database.sqlite < database/migrations/002_contatos.sql
sqlite3 database/database.sqlite < database/migrations/004_contatos_foto.sql
sqlite3 database/database.sqlite < database/migrations/005_contatos_criptografia.sql
```

Equivalente em um único pipe (mantém a ordem):

```bash
touch database/database.sqlite
cat database/migrations/001_usuarios.sql \
  database/migrations/002_contatos.sql \
  database/migrations/004_contatos_foto.sql \
  database/migrations/005_contatos_criptografia.sql \
  | sqlite3 database/database.sqlite
```

Confira os schemas:

```bash
sqlite3 database/database.sqlite ".schema usuarios"
sqlite3 database/database.sqlite ".schema contatos"
```

## Aplicar uma migração avulsa

Use quando já existir `database.sqlite` e você só precisar de uma tabela nova (por exemplo, só `contatos` após já ter `usuarios`):

```bash
sqlite3 database/database.sqlite < database/migrations/002_contatos.sql
```

**Atenção:** `002_contatos.sql` exige que a tabela `usuarios` já exista; caso contrário a criação de `contatos` falha por causa da `FOREIGN KEY`.

## Ordem e numeração

| Arquivo              | Conteúdo                          |
|----------------------|-----------------------------------|
| `001_usuarios.sql`   | Tabela `usuarios`                 |
| `002_contatos.sql`   | Tabela `contatos` + índice        |
| `003_seed_contatos_indice_teste.sql` | Dados de exemplo (dev; opcional) |
| `004_contatos_foto.sql` | Coluna `foto` em `contatos` (upload de imagem) |
| `005_contatos_criptografia.sql` | Colunas `criptografado`, `email_hash` + índice único |

Novas migrações: use o próximo prefixo (`003_`, `004_`, …). **Não altere** arquivos já aplicados em produção ou em equipe; acrescente um novo script para alterações.

## Chaves estrangeiras (SQLite)

`contatos` usa `FOREIGN KEY` e `ON DELETE CASCADE`. No SQLite isso só vale por conexão com `PRAGMA foreign_keys = ON;` (por exemplo logo após abrir o PDO). Sem isso, `UNIQUE (usuario_id, email)` continua válido, mas exclusões em `usuarios` não removem contatos automaticamente.

## Banco já existente (só faltava uma tabela)

Se o SQLite já tiver `usuarios` (projeto antigo) e faltar só `contatos`, aplique apenas `002_contatos.sql`. Se faltar `usuarios`, aplique só `001_usuarios.sql`. Use `.tables` ou `.schema` para inspecionar antes:

```bash
sqlite3 database/database.sqlite ".tables"
```
