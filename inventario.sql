CREATE DATABASE lab204_inventario;
USE lab204_inventario;

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL
);

CREATE TABLE armarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    descricao VARCHAR(100)
);

CREATE TABLE itens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    categoria_id INT,
    armario_id INT,
    quantidade INT DEFAULT 0,
    contagem_lote BOOLEAN DEFAULT FALSE, -- 0 para exatos, 1 para massa (ex: resistores)
    FOREIGN KEY (categoria_id) REFERENCES categorias(id),
    FOREIGN KEY (armario_id) REFERENCES armarios(id)
);