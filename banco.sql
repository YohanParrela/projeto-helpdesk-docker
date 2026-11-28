SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS helpdesk_db;
USE helpdesk_db;

CREATE TABLE IF NOT EXISTS chamados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    setor VARCHAR(50) NOT NULL,
    prioridade VARCHAR(30) NOT NULL,
    data_abertura TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO chamados (titulo, setor, prioridade) VALUES
('Computador sem acesso à internet', 'Laboratório 02', 'Alta'),
('Configurar Docker Desktop no Windows', 'Sala de Projetos', 'Média');
