<?php
/**
 * Middleware de Rate Limiting para APIs
 * Limita requisições por IP/usuário para prevenir abuso
 */
class RateLimiter {
    private mysqli $db;
    private string $key;
    private int $maxRequests = 60; // 60 requisições
    private int $windowSeconds = 60; // por minuto

    public function __construct(mysqli $db, string $identifier) {
        $this->db = $db;
        $this->key = $identifier;
    }

    /**
     * Verifica se a requisição é permitida
     */
    public function isAllowed(): bool {
        $this->ensureTable();

        $now = time();
        $windowStart = $now - $this->windowSeconds;

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) as cnt FROM api_rate_limits
             WHERE identifier = ? AND requested_at >= FROM_UNIXTIME(?)
             AND requested_at <= FROM_UNIXTIME(?)"
        );
        $stmt->bind_param('sii', $this->key, $windowStart, $now);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if (($result['cnt'] ?? 0) >= $this->maxRequests) {
            return false;
        }

        // Registrar esta requisição
        $stmt = $this->db->prepare(
            "INSERT INTO api_rate_limits (identifier, requested_at) VALUES (?, FROM_UNIXTIME(?))"
        );
        $stmt->bind_param('si', $this->key, $now);
        $stmt->execute();

        return true;
    }

    /**
     * Cria tabela se não existir
     */
    private function ensureTable(): void {
        $stmt = $this->db->prepare(
            "CREATE TABLE IF NOT EXISTS api_rate_limits (
                id INT AUTO_INCREMENT PRIMARY KEY,
                identifier VARCHAR(255) NOT NULL,
                requested_at DATETIME NOT NULL,
                INDEX idx_identifier_time (identifier, requested_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
        $stmt->execute();
    }

    /**
     * Limpa registros antigos (executar periodicamente)
     */
    public function cleanup(): int {
        $stmt = $this->db->prepare(
            "DELETE FROM api_rate_limits WHERE requested_at < DATE_SUB(NOW(), INTERVAL 1 HOUR)"
        );
        $stmt->execute();
        return $this->db->affected_rows;
    }
}