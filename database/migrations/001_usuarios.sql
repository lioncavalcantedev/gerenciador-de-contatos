-- Tabela de usuários (cadastro e login).
-- Aplicar na raiz do repositório (antes de 002_contatos.sql):
--   sqlite3 database/database.sqlite < database/migrations/001_usuarios.sql

PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS usuarios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    senha TEXT NOT NULL,
    criado_em DATETIME NOT NULL DEFAULT (CURRENT_TIMESTAMP)
);
