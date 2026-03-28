-- Script para crear la base de datos y tabla de usuarios.
-- Úsalo en phpMyAdmin (MAMP) o en tu hosting.

CREATE DATABASE IF NOT EXISTS prueba_app
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE prueba_app;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  email VARCHAR(180) NOT NULL UNIQUE,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
