-- 1. Apaga se existir (seguro, ignora erro se não existir)
DROP DATABASE IF EXISTS livraria_mente_nutrida;

-- 2. Cria a base nova com encoding correto (suporte a acentos e português)
CREATE DATABASE livraria_mente_nutrida 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_general_ci;

-- 3. Entra na base recém-criada
USE livraria_mente_nutrida;

-- 4. Cria as tabelas (todas do zero)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    telefone VARCHAR(20) DEFAULT NULL,
    endereco TEXT DEFAULT NULL,
    data_registo DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE metodos_pagamento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    tipo VARCHAR(50) NOT NULL COMMENT 'ex: M-Pesa, e-Mola, Cartão',
    detalhes VARCHAR(100) NOT NULL COMMENT 'ex: número de telefone ou últimos 4 dígitos',
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE compras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    livro_titulo VARCHAR(200) NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    metodo_pagamento VARCHAR(50) NOT NULL,
    data_compra DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Pendente', 'Concluído', 'Cancelado') DEFAULT 'Pendente',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE livros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    preco_promo DECIMAL(10,2) DEFAULT NULL,
    imagem VARCHAR(255) DEFAULT NULL,
    estoque INT DEFAULT 0,
    descricao TEXT DEFAULT NULL
);

ALTER TABLE usuarios
ADD COLUMN is_admin TINYINT(1) DEFAULT 0 COMMENT '1 = administrador, 0 = usuário normal';

UPDATE usuarios
SET is_admin = 1
WHERE email = 'allanfilimaozita@gmail.com';