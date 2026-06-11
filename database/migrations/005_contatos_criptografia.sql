-- Criptografia de telefone/e-mail em contatos (depende de 002_contatos.sql).
-- Aplicar na raiz do repositório:
--   sqlite3 database/database.sqlite < database/migrations/005_contatos_criptografia.sql

PRAGMA foreign_keys = ON;

ALTER TABLE contatos ADD COLUMN criptografado INTEGER NOT NULL DEFAULT 0;
ALTER TABLE contatos ADD COLUMN email_hash TEXT;

CREATE UNIQUE INDEX IF NOT EXISTS idx_contatos_usuario_email_hash
    ON contatos (usuario_id, email_hash);

-- Backfill de email_hash: feito em PHP (Contato::preencherEmailHashLegado) ao criptografar ou gravar.
