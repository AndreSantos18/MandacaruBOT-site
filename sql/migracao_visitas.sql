-- Para quem já importou o main.sql antes: cria só a tabela de visitas.
USE mandacaru_bot_website_db;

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
  email_enviado TINYINT(1) NOT NULL DEFAULT 0,
  created_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
