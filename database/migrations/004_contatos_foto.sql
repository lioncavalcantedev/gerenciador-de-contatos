-- Coluna opcional para caminho público da foto do contato.
-- Aplicar após 002_contatos.sql:
--   sqlite3 database/database.sqlite < database/migrations/004_contatos_foto.sql

ALTER TABLE contatos ADD COLUMN foto TEXT;
