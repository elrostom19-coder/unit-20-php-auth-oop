CREATE DATABASE IF NOT EXISTS school_db;
USE school_db;

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  score INT NOT NULL
);

DROP TABLE IF EXISTS users;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','owner','student') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO users (username, password, role) VALUES
('admin', '$2y$12$0YBns.ztmCFoA.BFIRLt5.oE2c.Czn5oFasL8EjIqGvy46/qPKJpe', 'admin'),
('owner', '$2y$12$1HGG0Px/TCotRKtA5jAcfurrKlMF5ROarnxFNm4xb2gvo1/i6N4du', 'owner'),
('student', '$2y$12$QU1DFgUPlVQpEhfvpAUOa.gThUh8IoCBLgFwNlh9tFo2TWt/xQJl2', 'student');
