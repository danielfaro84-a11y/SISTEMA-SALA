<?php
require_once BASE_PATH . '/core/Model.php';

/**
 * Modelo de verificações de inventário de equipamentos.
 */
class InventarioVerificacao extends Model {

    /**
     * Garante que a tabela existe (cria na primeira execução).
     */
    public function ensureTable(): void {
        $stmt = $this->db->prepare("
            CREATE TABLE IF NOT EXISTS inventario_verificacoes (
                id                INT AUTO_INCREMENT PRIMARY KEY,
                equipamento_id    INT NOT NULL,
                usuario_id        INT NOT NULL,
                local_confirmado  TINYINT(1) NOT NULL DEFAULT 1,
                local_atual       VARCHAR(200) DEFAULT NULL,
                status_verificado VARCHAR(50)  NOT NULL,
                observacao        TEXT DEFAULT NULL,
                verificado_em     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_equip  (equipamento_id),
                INDEX idx_usuario(usuario_id),
                INDEX idx_data   (verificado_em)
            )
        ");
        $stmt->execute();
    }

    /**
     * Insere um registro de verificação.
     */
    public function registrar(
        int     $equipamento_id,
        int     $usuario_id,
        bool    $local_confirmado,
        string  $status_verificado,
        string  $local_atual = '',
        string  $observacao  = ''
    ): bool {
        $this->ensureTable();
        $localConfirmadoInt = $local_confirmado ? 1 : 0;
        $localAtual = $local_atual === '' ? null : $local_atual;
        $obs        = $observacao === '' ? null : $observacao;

        $stmt = $this->db->prepare(
            "INSERT INTO inventario_verificacoes
                (equipamento_id, usuario_id, local_confirmado, local_atual, status_verificado, observacao)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('iiisss', $equipamento_id, $usuario_id, $localConfirmadoInt, $localAtual, $status_verificado, $obs);
        return $stmt->execute();
    }

    /**
     * Lista verificações do dia atual para um usuário (ou todos os usuários se $usuario_id = 0).
     * Inclui dados de equipamento e sala via JOIN.
     */
    public function listarHoje(int $usuario_id = 0): array {
        $this->ensureTable();

        if ($usuario_id > 0) {
            $stmt = $this->db->prepare("
                SELECT iv.*,
                       e.nome          AS equip_nome,
                       e.tipo          AS equip_tipo,
                       e.numero_patrimonio,
                       s.nome_sala,
                       u.nome          AS verificador
                FROM inventario_verificacoes iv
                LEFT JOIN equipamentos e ON e.id = iv.equipamento_id
                LEFT JOIN salas        s ON s.id  = e.sala_id
                LEFT JOIN usuarios     u ON u.id  = iv.usuario_id
                WHERE DATE(iv.verificado_em) = CURDATE() AND iv.usuario_id = ?
                ORDER BY iv.verificado_em DESC
            ");
            $stmt->bind_param('i', $usuario_id);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $stmt = $this->db->prepare("
                SELECT iv.*,
                       e.nome          AS equip_nome,
                       e.tipo          AS equip_tipo,
                       e.numero_patrimonio,
                       s.nome_sala,
                       u.nome          AS verificador
                FROM inventario_verificacoes iv
                LEFT JOIN equipamentos e ON e.id = iv.equipamento_id
                LEFT JOIN salas        s ON s.id  = e.sala_id
                LEFT JOIN usuarios     u ON u.id  = iv.usuario_id
                WHERE DATE(iv.verificado_em) = CURDATE()
                ORDER BY iv.verificado_em DESC
            ");
            $stmt->execute();
            $result = $stmt->get_result();
        }

        $rows = [];
        while ($r = $result->fetch_assoc()) $rows[] = $r;
        return $rows;
    }

    /**
     * Contagens resumo do dia para o dashboard de inventário.
     * Retorna: total, ok (local + funcionando), local_errado, com_defeito.
     */
    public function resumoHoje(): array {
        $this->ensureTable();

        $stmt = $this->db->prepare("
            SELECT
                COUNT(*)                                          AS total,
                SUM(local_confirmado = 1 AND status_verificado = 'Funcionando') AS ok,
                SUM(local_confirmado = 0)                        AS local_errado,
                SUM(status_verificado IN ('Com Defeito','Em Manutenção','Em Manutencao','Em Manutenção'))
                                                                 AS com_problema
            FROM inventario_verificacoes
            WHERE DATE(verificado_em) = CURDATE()
        ");
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            return $result->fetch_assoc() ?? ['total' => 0, 'ok' => 0, 'local_errado' => 0, 'com_problema' => 0];
        }
        return ['total' => 0, 'ok' => 0, 'local_errado' => 0, 'com_problema' => 0];
    }
}
