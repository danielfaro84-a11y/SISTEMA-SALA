
CREATE DATABASE sistema_salas;
USE sistema_salas;

CREATE TABLE usuarios(
id INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(100),
email VARCHAR(100),
senha VARCHAR(255),
nivel VARCHAR(50),
status VARCHAR(20),
data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE salas(
id INT AUTO_INCREMENT PRIMARY KEY,
nome_sala VARCHAR(100),
capacidade INT,
bloco VARCHAR(50),
status VARCHAR(50)
);

CREATE TABLE equipamentos(
id INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(100),
tipo VARCHAR(50),
sala_id INT,
marca VARCHAR(100) DEFAULT NULL,
modelo VARCHAR(100) DEFAULT NULL,
numero_serie VARCHAR(100) DEFAULT NULL,
numero_patrimonio VARCHAR(100) DEFAULT NULL,
polegadas INT DEFAULT NULL,
voltagem VARCHAR(20) DEFAULT NULL,
btus INT DEFAULT NULL,
status VARCHAR(50)
);

CREATE TABLE chamados(
id INT AUTO_INCREMENT PRIMARY KEY,
equipamento_id INT,
sala_id INT,
categoria VARCHAR(100) DEFAULT NULL,
setor_responsavel VARCHAR(50) DEFAULT NULL,
descricao TEXT,
usuario_id INT,
status VARCHAR(50),
data_abertura DATETIME,
data_fechamento DATETIME
);

CREATE TABLE chamado_categorias(
id INT AUTO_INCREMENT PRIMARY KEY,
categoria VARCHAR(120) NOT NULL,
setor_responsavel VARCHAR(50) NOT NULL,
ativo TINYINT(1) NOT NULL DEFAULT 1,
criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
UNIQUE KEY uq_chamado_categorias_categoria (categoria)
);

CREATE TABLE chamados_historico(
id INT AUTO_INCREMENT PRIMARY KEY,
chamado_id INT NOT NULL,
usuario_id INT DEFAULT NULL,
autor_nome VARCHAR(120) DEFAULT NULL,
acao VARCHAR(80) NOT NULL,
detalhes TEXT DEFAULT NULL,
criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE inventario_verificacoes(
id INT AUTO_INCREMENT PRIMARY KEY,
equipamento_id INT NOT NULL,
usuario_id INT NOT NULL,
local_confirmado TINYINT(1) NOT NULL DEFAULT 1,
local_atual VARCHAR(200) DEFAULT NULL,
status_verificado VARCHAR(50) NOT NULL,
observacao TEXT DEFAULT NULL,
verificado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
INDEX idx_equip (equipamento_id),
INDEX idx_usuario (usuario_id),
INDEX idx_data (verificado_em)
);

CREATE TABLE login_attempts(
id INT AUTO_INCREMENT PRIMARY KEY,
email VARCHAR(190) NOT NULL,
ip VARCHAR(45) NOT NULL,
success TINYINT(1) NOT NULL DEFAULT 0,
attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
INDEX idx_email_attempted (email, attempted_at),
INDEX idx_ip_attempted (ip, attempted_at)
);

CREATE TABLE audit_events(
id BIGINT AUTO_INCREMENT PRIMARY KEY,
event VARCHAR(120) NOT NULL,
user_id INT NULL,
user_name VARCHAR(120) NULL,
ip VARCHAR(45) NULL,
context_json JSON NULL,
created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
INDEX idx_event_created (event, created_at)
);
