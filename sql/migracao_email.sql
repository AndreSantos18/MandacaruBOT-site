-- Para quem já tem a tabela visitas_tb: acrescenta o controle de envio de e-mail.
USE mandacaru_bot_website_db;
ALTER TABLE visitas_tb ADD COLUMN email_enviado TINYINT(1) NOT NULL DEFAULT 0 AFTER respondida;
