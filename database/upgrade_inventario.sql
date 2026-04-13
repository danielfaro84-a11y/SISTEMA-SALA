-- ============================================================
-- Tabela de verificações de inventário
-- ============================================================
CREATE TABLE IF NOT EXISTS inventario_verificacoes (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    equipamento_id      INT NOT NULL,
    usuario_id          INT NOT NULL,
    local_confirmado    TINYINT(1) NOT NULL DEFAULT 1   COMMENT '1 = está no local cadastrado, 0 = não está',
    local_atual         VARCHAR(200) DEFAULT NULL        COMMENT 'Preenchido quando local_confirmado = 0',
    status_verificado   VARCHAR(50) NOT NULL             COMMENT 'Funcionando | Com Defeito | Em Manutenção',
    observacao          TEXT DEFAULT NULL,
    verificado_em       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_equip     (equipamento_id),
    INDEX idx_usuario   (usuario_id),
    INDEX idx_data      (verificado_em)
);
