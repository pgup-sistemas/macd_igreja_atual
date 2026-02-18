-- SQL para criar banco de dados e tabelas do Sistema Igreja
-- Execute no phpMyAdmin ou via linha de comando

-- Criar banco de dados (se não existir)
CREATE DATABASE IF NOT EXISTS igreja_macd CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE igreja_macd;

-- Criar tabela usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(120) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    perfil ENUM('admin','lider') NOT NULL DEFAULT 'lider',
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    data_criacao DATETIME NOT NULL
);

-- Criar tabela congregacoes
CREATE TABLE IF NOT EXISTS congregacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    ativa TINYINT(1) NOT NULL DEFAULT 1
);

-- Criar tabela lideres
CREATE TABLE IF NOT EXISTS lideres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    telefone VARCHAR(30),
    usuario_id INT NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Criar tabela celulas
CREATE TABLE IF NOT EXISTS celulas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    congregacao_id INT,
    lider_id INT,
    cidade VARCHAR(80),
    bairro VARCHAR(80),
    zona VARCHAR(40),
    ponto_referencia VARCHAR(180),
    ativa TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (congregacao_id) REFERENCES congregacoes(id),
    FOREIGN KEY (lider_id) REFERENCES lideres(id)
);

-- Criar tabela reunioes
CREATE TABLE IF NOT EXISTS reunioes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    celula_id INT NOT NULL,
    nome_celula VARCHAR(120) NOT NULL,
    lider_nome VARCHAR(120) NOT NULL,
    anfitriao_nome VARCHAR(120) NOT NULL,
    telefone_lider VARCHAR(30) NOT NULL,
    data DATE NOT NULL,
    dia_semana VARCHAR(20) NOT NULL,
    horario TIME NOT NULL,
    cadastrados INT NOT NULL DEFAULT 0,
    presentes INT NOT NULL DEFAULT 0,
    visitantes INT NOT NULL DEFAULT 0,
    mda INT NOT NULL DEFAULT 0,
    visitas INT NOT NULL DEFAULT 0,
    culto_celebracao INT NOT NULL DEFAULT 0,
    aceitacao INT NOT NULL DEFAULT 0,
    oferta DECIMAL(10,2) NOT NULL DEFAULT 0,
    observacoes TEXT,
    criado_por INT NOT NULL,
    criado_em DATETIME NOT NULL,
    UNIQUE KEY uniq_reuniao (celula_id, data, horario),
    FOREIGN KEY (celula_id) REFERENCES celulas(id),
    FOREIGN KEY (criado_por) REFERENCES usuarios(id)
);

-- Criar usuário admin
INSERT INTO usuarios (nome, email, senha, perfil, ativo, data_criacao)
VALUES ('Admin MACD', 'macd@igreja.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, NOW())
ON DUPLICATE KEY UPDATE nome = 'Admin MACD', perfil = 'admin', ativo = 1;

-- Senha gerada para: macd#123
