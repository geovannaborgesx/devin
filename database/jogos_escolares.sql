-- ============================================================
-- Banco de Dados: Jogos Escolares Esportivos
-- Sistema de Cadastro de Alunos - Ensino Fundamental II
-- ============================================================

CREATE DATABASE IF NOT EXISTS jogos_escolares
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE jogos_escolares;

-- Tabela de administradores
CREATE TABLE IF NOT EXISTS administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir admin padrao (senha: admin123)
INSERT INTO administradores (usuario, senha, nome, email) VALUES
('admin', '$2y$10$8K1p/a0dR1xqM8k.4CkbSOiKfCqFfT0UBMg0pWlVg6I9rHrUqOhW', 'Administrador', 'admin@jogosescolares.com');

-- Tabela de alunos
CREATE TABLE IF NOT EXISTS alunos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    idade INT NOT NULL,
    serie VARCHAR(10) NOT NULL,
    turma VARCHAR(5) NOT NULL,
    genero VARCHAR(20) NOT NULL,
    modalidade VARCHAR(50) NOT NULL,
    dia_jogo VARCHAR(20) NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_serie (serie),
    INDEX idx_modalidade (modalidade),
    INDEX idx_genero (genero),
    INDEX idx_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de equipes
CREATE TABLE IF NOT EXISTS equipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    serie VARCHAR(10) NOT NULL,
    turma VARCHAR(5) NOT NULL,
    modalidade VARCHAR(50) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de resultados dos jogos
CREATE TABLE IF NOT EXISTS resultados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    equipe1 VARCHAR(100) NOT NULL,
    equipe2 VARCHAR(100) NOT NULL,
    placar1 INT DEFAULT 0,
    placar2 INT DEFAULT 0,
    modalidade VARCHAR(50) NOT NULL,
    serie VARCHAR(10) NOT NULL,
    data_jogo DATE NOT NULL,
    status_jogo VARCHAR(20) DEFAULT 'agendado',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de pontuacao/ranking
CREATE TABLE IF NOT EXISTS pontuacao (
    id INT AUTO_INCREMENT PRIMARY KEY,
    equipe_id INT NOT NULL,
    pontos INT DEFAULT 0,
    vitorias INT DEFAULT 0,
    derrotas INT DEFAULT 0,
    empates INT DEFAULT 0,
    FOREIGN KEY (equipe_id) REFERENCES equipes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
