-- Importante: este script elimina a base de dados helicoptero existente e recria-a.
DROP DATABASE IF EXISTS helicoptero;
CREATE DATABASE helicoptero CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE helicoptero;

CREATE TABLE utilizadores (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  papel ENUM('aluno','admin') NOT NULL DEFAULT 'aluno',
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tipos_helicoptero (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  descricao TEXT NOT NULL,
  funcao_principal VARCHAR(200) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE perguntas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  texto VARCHAR(255) NOT NULL,
  opcao_a VARCHAR(150) NOT NULL,
  opcao_b VARCHAR(150) NOT NULL,
  opcao_c VARCHAR(150) NOT NULL,
  opcao_d VARCHAR(150) NOT NULL,
  resposta_correta ENUM('A','B','C','D') NOT NULL,
  tipo_id INT UNSIGNED NULL,
  CONSTRAINT fk_pergunta_tipo FOREIGN KEY (tipo_id) REFERENCES tipos_helicoptero(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE resultados (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  utilizador_id INT UNSIGNED NULL,
  pontuacao INT UNSIGNED NOT NULL,
  total INT UNSIGNED NOT NULL,
  realizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_resultado_utilizador FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO tipos_helicoptero (nome, descricao, funcao_principal) VALUES
('Helicóptero civil', 'Utilizado no transporte de passageiros e cargas em zonas civis.', 'Transporte e serviços urbanos'),
('Helicóptero militar', 'Aeronave preparada para missões de defesa, patrulha e apoio.', 'Defesa e operações militares'),
('Helicóptero de emergência', 'Equipado para transportar doentes e pessoal médico rapidamente.', 'Assistência médica'),
('Helicóptero de combate a incêndios', 'Transporta água ou retardante para controlar incêndios.', 'Combate a incêndios'),
('Helicóptero de resgate', 'Consegue operar em locais de difícil acesso para salvar pessoas.', 'Busca e salvamento');

INSERT INTO perguntas (texto, opcao_a, opcao_b, opcao_c, opcao_d, resposta_correta, tipo_id) VALUES
('Qual é a principal função de um helicóptero civil de transporte?', 'Combate', 'Transportar pessoas e cargas', 'Fornecer água', 'Lançar satélites', 'B', 1),
('Que helicóptero é mais associado à evacuação médica?', 'Agrícola', 'Militar', 'Emergência', 'Turismo', 'C', 3),
('O que distingue principalmente um helicóptero militar?', 'Uso exclusivamente privado', 'Funções de defesa e apoio', 'Cor azul', 'Tamanho pequeno', 'B', 2),
('Qual recurso é usado no combate a incêndios?', 'Combustível em pó', 'Água e retardante', 'Aterragem a vapor', 'Oxigénio líquido', 'B', 4),
('Qual a missão típica de um helicóptero de resgate?', 'Levar passageiros ao aeroporto', 'Buscar e salvar pessoas', 'Transportar correio', 'Lançar satélites', 'B', 5);

-- Conta inicial: admin / admin123. O PHP cria um hash seguro ao primeiro login.
INSERT INTO utilizadores (nome, username, password_hash, papel) VALUES
('Administrador', 'admin', 'SETUP_REQUIRED', 'admin');
