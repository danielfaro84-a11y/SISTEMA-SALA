<?php
require_once BASE_PATH . '/core/Model.php';

/**
 * Sistema de auditoria de mudanças de dados
 * Registra todas as alterações em tabelas importantes
 */
class DataAudit extends Model {
    private static bool $initialized = false;

    public function __construct() {
        parent::__construct();
        $this->ensureTable();
    }

    /**
     * Garante que a tabela de auditoria existe
     */
    private function ensureTable(): void {
        if (self::$initialized) {
            return;
        }

        $stmt = $this->db->prepare(
            "CREATE TABLE IF NOT EXISTS data_audit_log (
                id BIGINT AUTO_INCREMENT PRIMARY KEY,
                table_name VARCHAR(100) NOT NULL,
                record_id INT NOT NULL,
                user_id INT,
                action VARCHAR(50) NOT NULL,
                before_data JSON,
                after_data JSON,
                changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_table_record (table_name, record_id),
                INDEX idx_changed_at (changed_at),
                INDEX idx_user (user_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
        $stmt->execute();

        self::$initialized = true;
    }

    /**
     * Registra uma mudança de dados
     */
    public function logChange(
        string $table,
        int $recordId,
        ?int $userId,
        string $action,
        ?array $before = null,
        ?array $after = null
    ): void {
        $stmt = $this->db->prepare(
            "INSERT INTO data_audit_log (table_name, record_id, user_id, action, before_data, after_data)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $beforeJson = $before ? json_encode($before) : null;
        $afterJson = $after ? json_encode($after) : null;

        $stmt->bind_param('siisss', $table, $recordId, $userId, $action, $beforeJson, $afterJson);
        $stmt->execute();
    }

    /**
     * Lista histórico de mudanças de uma tabela/registro
     */
    public function getHistory(string $table, int $recordId, int $limit = 50): array {
        $stmt = $this->db->prepare(
            "SELECT dal.*, u.nome as usuario_nome
             FROM data_audit_log dal
             LEFT JOIN usuarios u ON u.id = dal.user_id
             WHERE dal.table_name = ? AND dal.record_id = ?
             ORDER BY dal.changed_at DESC
             LIMIT ?"
        );
        $stmt->bind_param('sii', $table, $recordId, $limit);
        $stmt->execute();

        $result = $stmt->get_result();
        $history = [];
        while ($row = $result->fetch_assoc()) {
            // Decodifica JSON se existir
            if ($row['before_data']) {
                $row['before_data'] = json_decode($row['before_data'], true);
            }
            if ($row['after_data']) {
                $row['after_data'] = json_decode($row['after_data'], true);
            }
            $history[] = $row;
        }

        return $history;
    }

    /**
     * Lista mudanças recentes de um usuário
     */
    public function getUserActivity(int $userId, int $limit = 100): array {
        $stmt = $this->db->prepare(
            "SELECT dal.*, u.nome as usuario_nome
             FROM data_audit_log dal
             LEFT JOIN usuarios u ON u.id = dal.user_id
             WHERE dal.user_id = ?
             ORDER BY dal.changed_at DESC
             LIMIT ?"
        );
        $stmt->bind_param('ii', $userId, $limit);
        $stmt->execute();

        $result = $stmt->get_result();
        $activity = [];
        while ($row = $result->fetch_assoc()) {
            if ($row['before_data']) {
                $row['before_data'] = json_decode($row['before_data'], true);
            }
            if ($row['after_data']) {
                $row['after_data'] = json_decode($row['after_data'], true);
            }
            $activity[] = $row;
        }

        return $activity;
    }

    /**
     * Lista todas as mudanças em um período
     */
    public function getChangesInPeriod(string $startDate, string $endDate, int $limit = 1000): array {
        $stmt = $this->db->prepare(
            "SELECT dal.*, u.nome as usuario_nome
             FROM data_audit_log dal
             LEFT JOIN usuarios u ON u.id = dal.user_id
             WHERE dal.changed_at BETWEEN ? AND ?
             ORDER BY dal.changed_at DESC
             LIMIT ?"
        );
        $stmt->bind_param('ssi', $startDate, $endDate, $limit);
        $stmt->execute();

        $result = $stmt->get_result();
        $changes = [];
        while ($row = $result->fetch_assoc()) {
            if ($row['before_data']) {
                $row['before_data'] = json_decode($row['before_data'], true);
            }
            if ($row['after_data']) {
                $row['after_data'] = json_decode($row['after_data'], true);
            }
            $changes[] = $row;
        }

        return $changes;
    }
}