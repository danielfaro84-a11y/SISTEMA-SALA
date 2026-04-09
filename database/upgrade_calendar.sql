USE sistema_salas;

ALTER TABLE salas
  ADD COLUMN IF NOT EXISTS ac_status VARCHAR(50) DEFAULT 'Funcionando',
  ADD COLUMN IF NOT EXISTS manutencao TEXT DEFAULT '';

ALTER TABLE equipamentos
  ADD COLUMN IF NOT EXISTS marca VARCHAR(100) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS modelo VARCHAR(100) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS numero_serie VARCHAR(100) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS numero_patrimonio VARCHAR(100) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS polegadas INT DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS voltagem VARCHAR(20) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS btus INT DEFAULT NULL;

CREATE TABLE IF NOT EXISTS reservas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sala_id INT NOT NULL,
  usuario_id INT NOT NULL,
  data_inicio DATETIME NOT NULL,
  data_fim DATETIME NOT NULL,
  status VARCHAR(50) DEFAULT 'Aberto',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (sala_id) REFERENCES salas(id) ON DELETE CASCADE,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Índices para otimização de performance
CREATE INDEX idx_reservas_data_inicio ON reservas(data_inicio);
CREATE INDEX idx_reservas_data_fim ON reservas(data_fim);
CREATE INDEX idx_reservas_status ON reservas(status);
CREATE INDEX idx_reservas_sala_id ON reservas(sala_id);
CREATE INDEX idx_reservas_usuario_id ON reservas(usuario_id);
CREATE INDEX idx_salas_status ON salas(status);
CREATE INDEX idx_salas_ac_status ON salas(ac_status);

ALTER TABLE chamados
  ADD COLUMN IF NOT EXISTS sala_id INT DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS categoria VARCHAR(100) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS setor_responsavel VARCHAR(50) DEFAULT NULL;

CREATE INDEX idx_chamados_sala_id ON chamados(sala_id);
CREATE INDEX idx_chamados_setor_responsavel ON chamados(setor_responsavel);
CREATE INDEX idx_chamados_categoria ON chamados(categoria);

CREATE TABLE IF NOT EXISTS chamados_historico (
  id INT AUTO_INCREMENT PRIMARY KEY,
  chamado_id INT NOT NULL,
  usuario_id INT DEFAULT NULL,
  autor_nome VARCHAR(120) DEFAULT NULL,
  acao VARCHAR(80) NOT NULL,
  detalhes TEXT DEFAULT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (chamado_id) REFERENCES chamados(id) ON DELETE CASCADE,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

CREATE INDEX idx_chamados_historico_chamado_id ON chamados_historico(chamado_id);
CREATE INDEX idx_chamados_historico_criado_em ON chamados_historico(criado_em);
