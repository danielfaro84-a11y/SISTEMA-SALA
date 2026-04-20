<?php
require_once BASE_PATH . '/core/Model.php';

/**
 * Modelo de leitura dos eventos de auditoria para uso administrativo.
 */
class AuditEvent extends Model {
    public function __construct() {
        parent::__construct();
        $this->ensureTable();
    }

    private function ensureTable(): void {
        $stmt = $this->db->prepare(
            "CREATE TABLE IF NOT EXISTS audit_events (
                id BIGINT AUTO_INCREMENT PRIMARY KEY,
                event VARCHAR(120) NOT NULL,
                user_id INT NULL,
                user_name VARCHAR(120) NULL,
                ip VARCHAR(45) NULL,
                context_json JSON NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_event_created (event, created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
        $stmt->execute();
    }

    /**
     * Lista eventos recentes com filtros simples por evento e usuário.
     */
    public function listarRecentes(string $eventFilter = '', string $userFilter = '', int $limit = 200): array {
        $limit = max(10, min(1000, $limit));

        $sql = 'SELECT id, event, user_id, user_name, ip, context_json, created_at FROM audit_events WHERE 1=1';
        $types = '';
        $params = [];

        if ($eventFilter !== '') {
            $sql .= ' AND event LIKE ?';
            $types .= 's';
            $params[] = '%' . $eventFilter . '%';
        }

        if ($userFilter !== '') {
            $sql .= ' AND user_name LIKE ?';
            $types .= 's';
            $params[] = '%' . $userFilter . '%';
        }

        $sql .= ' ORDER BY id DESC LIMIT ?';
        $types .= 'i';
        $params[] = $limit;

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return [];
        }

        $bind = [];
        $bind[] = &$types;
        foreach ($params as $k => $value) {
            $bind[] = &$params[$k];
        }

        call_user_func_array([$stmt, 'bind_param'], $bind);
        $stmt->execute();

        $result = $stmt->get_result();
        $rows = [];
        if ($result instanceof mysqli_result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }

        return $rows;
    }
}
