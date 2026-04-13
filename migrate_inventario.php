<?php
// Script de migração temporário - executar via navegador e deletar depois
// Acesse: http://localhost/sistema_salas_v3_avancado/migrate_inventario.php

require_once __DIR__ . '/config/path.php';
require_once __DIR__ . '/config/database.php';

$db = (new Database())->connect();

$sql = "
CREATE TABLE IF NOT EXISTS inventario_verificacoes (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    equipamento_id      INT NOT NULL,
    usuario_id          INT NOT NULL,
    local_confirmado    TINYINT(1) NOT NULL DEFAULT 1,
    local_atual         VARCHAR(200) DEFAULT NULL,
    status_verificado   VARCHAR(50) NOT NULL,
    observacao          TEXT DEFAULT NULL,
    verificado_em       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_equip     (equipamento_id),
    INDEX idx_usuario   (usuario_id),
    INDEX idx_data      (verificado_em)
)";

if ($db->query($sql)) {
    echo '<p style="color:green;font-family:sans-serif">✔ Tabela <strong>inventario_verificacoes</strong> criada (ou já existia).</p>';
} else {
    echo '<p style="color:red;font-family:sans-serif">✘ Erro: ' . htmlspecialchars($db->error) . '</p>';
}

// Confirma estrutura
$res = $db->query("DESCRIBE inventario_verificacoes");
echo '<table border="1" cellpadding="4" style="font-family:sans-serif;border-collapse:collapse">';
echo '<tr><th>Campo</th><th>Tipo</th><th>Null</th><th>Key</th><th>Default</th></tr>';
while ($row = $res->fetch_assoc()) {
    echo '<tr>';
    foreach ($row as $v) echo '<td>' . htmlspecialchars((string)$v) . '</td>';
    echo '</tr>';
}
echo '</table>';
echo '<p style="font-family:sans-serif;color:red;margin-top:16px">⚠ Delete este arquivo após executar!</p>';
