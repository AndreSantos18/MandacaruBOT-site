CREATE DATABASE mandacaru_bot_website_db;
USE mandacaru_bot_website_db;

CREATE TABLE roles_tb (
  id INT UNIQUE PRIMARY KEY AUTO_INCREMENT NOT NULL,
  name VARCHAR(10) UNIQUE
);

CREATE TABLE categories_tb (
  id INT UNIQUE PRIMARY KEY AUTO_INCREMENT NOT NULL,
  name VARCHAR(30) UNIQUE
);

CREATE TABLE users_tb (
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

CREATE TABLE articles_tb (
  id INT UNIQUE PRIMARY KEY AUTO_INCREMENT NOT NULL,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  abstract TEXT,
  content LONGTEXT NOT NULL,
  img VARCHAR(255),
  author_id INT NOT NULL,
  CONSTRAINT fk_articles_authors
    FOREIGN KEY(author_id) REFERENCES users_tb(id)
    ON DELETE RESTRICT
    ON UPDATE RESTRICT,
  category_id INT,
  CONSTRAINT fk_articles_categories
    FOREIGN KEY(category_id) REFERENCES categories_tb(id)
    ON DELETE RESTRICT
    ON UPDATE RESTRICT,
  status ENUM('rascunho', 'publicado', 'arquivado') DEFAULT 'rascunho',
  created_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  published_on DATETIME NULL
);

INSERT INTO roles_tb (name) VALUES('owner');
INSERT INTO roles_tb (name) VALUES('admin');
INSERT INTO roles_tb (name) VALUES('member');
INSERT INTO roles_tb (name) VALUES('user');

INSERT INTO users_tb (name,role_id,email,passwd) VALUES('owner_adm',1,'teste@email.com','admin');
