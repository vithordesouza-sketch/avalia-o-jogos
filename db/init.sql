CREATE DATABASE IF NOT EXISTS jogos_db;

USE jogos_db;

CREATE TABLE jogos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    genero VARCHAR(50)
);

CREATE TABLE avaliacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jogo_id INT,
    usuario VARCHAR(100),
    nota INT,
    comentario TEXT,
    FOREIGN KEY (jogo_id) REFERENCES jogos(id)
);

INSERT INTO jogos (nome, genero) VALUES
('Minecraft', 'Sandbox'),
('FIFA 24', 'Esporte'),
('GTA V', 'Ação');