-- Лабораторна робота № 6. Навчальна БД «secdemo»
CREATE DATABASE IF NOT EXISTS secdemo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE secdemo;
SET NAMES utf8mb4;


CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  login         VARCHAR(30)  NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,          -- bcrypt: використовує виправлений варіант
  role          ENUM('admin','user') NOT NULL DEFAULT 'user',
  email         VARCHAR(100) NOT NULL,
  secret_note   VARCHAR(200),                   -- «чутливі» дані, які не мають бачити інші
  balance       DECIMAL(10,2) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (login, password_hash, role, email, secret_note, balance) VALUES
    ('demo_admin', '$2y$12$M2RXTABZGzNcnBbP9kJHCeoG9p9fc3HI0u55Sl741kdLvP5ivcawG', 'admin', 'admin@example.invalid', 'Вигаданий запис адміністратора', 1000.00),
    ('demo_user', '$2y$12$M2RXTABZGzNcnBbP9kJHCeoG9p9fc3HI0u55Sl741kdLvP5ivcawG', 'user', 'user@example.invalid', 'Демонстраційна нотатка', 300.00),
    ('demo_guest', '$2y$12$M2RXTABZGzNcnBbP9kJHCeoG9p9fc3HI0u55Sl741kdLvP5ivcawG', 'user', 'guest@example.invalid', 'Вигаданий запис отримувача', 100.00);

CREATE TABLE students (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  full_name  VARCHAR(100) NOT NULL,
  group_name VARCHAR(20)  NOT NULL,
  email      VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO students (full_name, group_name, email) VALUES
    ('Демо Студент Один', 'DEMO-1', 'student01@example.invalid'),
    ('Демо Студент Два', 'DEMO-1', 'student02@example.invalid'),
    ('Демо Студент Три', 'DEMO-1', 'student03@example.invalid'),
    ('Демо Студент Чотири', 'DEMO-2', 'student04@example.invalid'),
    ('Демо Студент П’ять', 'DEMO-2', 'student05@example.invalid'),
    ('Демо Студент Шість', 'DEMO-2', 'student06@example.invalid');

CREATE TABLE messages (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  author     VARCHAR(50) NOT NULL,
  body       TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO messages (author, body) VALUES
    ('Демо автор', 'Вигадане повідомлення для перевірки гостьової книги.');
