CREATE DATABASE db_finance;

USE db_finance;

CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR (50) UNIQUE NOT NULL,
  `password` VARCHAR (255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = INNODB DEFAULT CHARSET = utf8mb4;

CREATE TABLE transactions (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  category ENUM ('income', 'expense') NOT NULL,
  amount DECIMAL (15, 2) NOT NULL CHECK (amount > 0),
  description TEXT,
  transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_transactions_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  INDEX idx_user_date (user_id, transaction_date DESC),
  INDEX idx_category (category)
) ENGINE = INNODB DEFAULT CHARSET = utf8mb4;

SELECT * FROM transactions;
SELECT * FROM users;

INSERT INTO users (username, `password`) VALUES
('username', '$2y$10$s4eEwOCYcHLmA6PHSOZqo.XKZqd2/9Sy/ksd/CA19fyjXeNAFT3zu'); #IKO BUEK USER BARU YO



