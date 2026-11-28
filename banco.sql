CREATE TABLE chamados (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    setor VARCHAR(50) NOT NULL,
    prioridade ENUM('Baixa', 'Média', 'Alta') NOT NULL,
    data_abertura TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO chamados (titulo, setor, prioridade) VALUES
    ('Projetor não reconhece o cabo HDMI', 'Laboratório 02', 'Média'),
    ('Impressora sem papel', 'Secretaria', 'Baixa');
