-- MandacaruBOT | banco de dados
-- Como importar (XAMPP): phpMyAdmin > Importar, ou no terminal:
--   /opt/lampp/bin/mysql -u root < sql/main.sql

CREATE DATABASE IF NOT EXISTS mandacaru_bot_website_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mandacaru_bot_website_db;

-- Papéis: su (administrador), member (membro da equipe, publica notícias), user (conta comum)
CREATE TABLE IF NOT EXISTS roles_tb (
  id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
  name VARCHAR(10) UNIQUE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users_tb (
  id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
  name VARCHAR(50) NOT NULL,
  role_id INT NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  passwd VARCHAR(255) NOT NULL,            -- hash gerado por password_hash()
  created_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_roles
    FOREIGN KEY (role_id) REFERENCES roles_tb(id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS articles_tb (
  id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
  title VARCHAR(255) NOT NULL,
  author_id INT NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  abstract TEXT,
  content LONGTEXT NOT NULL,
  img VARCHAR(255),                         -- caminho relativo, ex.: uploads/arquivo.jpg
  cor VARCHAR(10) NOT NULL DEFAULT 'azul',  -- cor do fundo do cartão quando não há imagem: azul, sol, verde
  created_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  published_on DATETIME,                    -- NULL = rascunho
  CONSTRAINT fk_articles_author
    FOREIGN KEY (author_id) REFERENCES users_tb(id)
    ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Pedidos de visita do MandacaruBOT (formulário público)
CREATE TABLE IF NOT EXISTS visitas_tb (
  id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
  responsavel VARCHAR(100) NOT NULL,
  escola VARCHAR(150) NOT NULL,
  cidade VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  telefone VARCHAR(25),
  alunos INT,
  data_sugerida DATE,
  mensagem TEXT,
  respondida TINYINT(1) NOT NULL DEFAULT 0,
  email_enviado TINYINT(1) NOT NULL DEFAULT 0,   -- 1 = aviso por e-mail enviado à equipe
  created_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO roles_tb (id, name) VALUES (1, 'su'), (2, 'member'), (3, 'user');

-- Administrador inicial. Senha: Mandacaru@2026  (TROQUE em "Minha conta" no primeiro acesso)
INSERT IGNORE INTO users_tb (id, name, role_id, email, passwd)
VALUES (1, 'Administrador', 1, 'admin@email.com', '$2y$10$nFtn33GR9rr4hfBwFSpk/.2U7NtpA4zdwXAS6iBlwd5SBuUWi45pi');
