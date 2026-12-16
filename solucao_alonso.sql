-- Banco de dados obrigatório: solucao_alonso
CREATE DATABASE IF NOT EXISTS solucao_alonso
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE solucao_alonso;

CREATE TABLE IF NOT EXISTS mensagens_contato (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  assunto VARCHAR(160) NOT NULL,
  mensagem TEXT NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
