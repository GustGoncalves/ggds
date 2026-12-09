CREATE DATABASE IF NOT EXISTS ggds_sistema CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ggds_sistema;

CREATE TABLE IF NOT EXISTS usuarios (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    nome  VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    senha VARCHAR(128) NOT NULL
);

CREATE DATABASE IF NOT EXISTS ggds_aplicacao CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ggds_aplicacao;

CREATE TABLE IF NOT EXISTS produtos (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(150) NOT NULL,
    preco      DECIMAL(10,2) NOT NULL DEFAULT 0,
    quantidade INT NOT NULL DEFAULT 0,
    descricao  TEXT
);