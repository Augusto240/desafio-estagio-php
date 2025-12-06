CREATE DATABASE IF NOT EXISTS associacao_db;
USE associacao_db;

CREATE TABLE associados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    data_filiacao DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE anuidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ano INT NOT NULL UNIQUE,
    valor DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pagamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    associado_id INT NOT NULL,
    anuidade_id INT NOT NULL,
    pago TINYINT(1) DEFAULT 0,
    data_pagamento DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (associado_id) REFERENCES associados(id) ON DELETE CASCADE,
    FOREIGN KEY (anuidade_id) REFERENCES anuidades(id) ON DELETE CASCADE,
    UNIQUE KEY unique_associado_anuidade (associado_id, anuidade_id)
);

INSERT INTO anuidades (ano, valor) VALUES
(2022, 100.00),
(2023, 110.00),
(2024, 150.00),
(2025, 200.00);