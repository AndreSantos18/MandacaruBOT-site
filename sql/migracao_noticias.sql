-- Acrescenta a coluna da cor do cartão de notícia.
-- A coluna "img" (imagem de capa) já existe no main.sql.
-- Rodar uma vez, no banco que já foi criado:
--   /opt/lampp/bin/mysql -u root < sql/migracao_noticias.sql
USE mandacaru_bot_website_db;
ALTER TABLE articles_tb ADD COLUMN IF NOT EXISTS cor VARCHAR(10) NOT NULL DEFAULT 'azul';
