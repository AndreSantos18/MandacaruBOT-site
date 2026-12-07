CREATE DATABASE IF NOT EXISTS mandacaru_bot_website_db;
USE mandacaru_bot_website_db;

CREATE TABLE IF NOT EXISTS roles_tb (
  id INT UNIQUE PRIMARY KEY AUTO_INCREMENT NOT NULL,
  name VARCHAR(10) UNIQUE
);

CREATE TABLE IF NOT EXISTS users_tb (
  id INT UNIQUE PRIMARY KEY AUTO_INCREMENT NOT NULL,
  name VARCHAR(50) NOT NULL,
  role_id INT,
  CONSTRAINT fk_users_roles
    FOREIGN KEY(role_id) REFERENCES roles_tb(id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  email VARCHAR(60) UNIQUE NOT NULL,
  passwd VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS articles_tb (
  id INT UNIQUE PRIMARY KEY AUTO_INCREMENT NOT NULL,
  title VARCHAR(255) NOT NULL,
  author_id INT NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  abstract TEXT,
  content LONGTEXT NOT NULL,
  img VARCHAR(255),
  cor VARCHAR(10) NOT NULL DEFAULT 'azul',
  -- status ENUM('rascunho', 'publicado', 'arquivado') DEFAULT 'rascunho',
  created_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  published_on DATETIME,

  CONSTRAINT fk_articles_author
    FOREIGN KEY(author_id) REFERENCES users_tb(id)
    ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS members_tb (
  id INT UNIQUE PRIMARY KEY AUTO_INCREMENT NOT NULL,
  name VARCHAR(40) NOT NULL,
  email VARCHAR(40) UNIQUE NOT NULL,
  check_in DATE NOT NULL,
  check_out DATE DEFAULT NULL,
  active BOOLEAN DEFAULT TRUE
);

INSERT INTO roles_tb (name) VALUES('admin');
INSERT INTO roles_tb (name) VALUES('user');

INSERT INTO users_tb (name,role_id,email,passwd) VALUES('admin',1,'admin@email.com','admin');
