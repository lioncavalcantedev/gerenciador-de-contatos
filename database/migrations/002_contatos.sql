-- Tabela de contatos por usuário (depende de usuarios).
-- Aplicar na raiz do repositório, depois de 001_usuarios.sql:
--   sqlite3 database/database.sqlite < database/migrations/002_contatos.sql
--
-- Observação: no SQLite, chaves estrangeiras só são aplicadas com
--   PRAGMA foreign_keys = ON;
-- (o PDO do PHP costuma ativar isso por conexão; confira em core/Database.php se necessário.)

PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS contatos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    usuario_id INTEGER NOT NULL,
    nome TEXT NOT NULL,
    telefone TEXT NOT NULL,
    email TEXT NOT NULL,
    criado_em DATETIME NOT NULL DEFAULT (CURRENT_TIMESTAMP),
    atualizado_em DATETIME,
    UNIQUE (usuario_id, email),
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_contatos_usuario_nome
    ON contatos (usuario_id, nome COLLATE NOCASE);
