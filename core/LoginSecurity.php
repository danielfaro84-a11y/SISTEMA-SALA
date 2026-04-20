<?php
/**
 * Segurança de autenticação: rate-limit por IP/e-mail e bloqueio temporário.
 */
class LoginSecurity
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
        $this->ensureTable();
    }

    private function ensureTable(): void
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS login_attempts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(190) NOT NULL,
                ip VARCHAR(45) NOT NULL,
                success TINYINT(1) NOT NULL DEFAULT 0,
                attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_email_attempted (email, attempted_at),
                INDEX idx_ip_attempted (ip, attempted_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
    }

    public function registerFailure(string $email, string $ip): void
    {
        $stmt = $this->db->prepare('INSERT INTO login_attempts (email, ip, success) VALUES (?, ?, 0)');
        $stmt->bind_param('ss', $email, $ip);
        $stmt->execute();
    }

    public function registerSuccess(string $email, string $ip): void
    {
        $stmt = $this->db->prepare('INSERT INTO login_attempts (email, ip, success) VALUES (?, ?, 1)');
        $stmt->bind_param('ss', $email, $ip);
        $stmt->execute();
    }

    public function clearFailures(string $email, string $ip): void
    {
        $stmt = $this->db->prepare("DELETE FROM login_attempts WHERE success=0 AND (email = ? OR ip = ?)");
        $stmt->bind_param('ss', $email, $ip);
        $stmt->execute();
    }

    public function isBlocked(string $email, string $ip, int $windowMinutes = 15, int $maxFailures = 5): bool
    {
        return $this->failureCountByEmail($email, $windowMinutes) >= $maxFailures
            || $this->failureCountByIp($ip, $windowMinutes) >= $maxFailures;
    }

    public function failureCount(string $email, string $ip, int $windowMinutes = 15): int
    {
        return max(
            $this->failureCountByEmail($email, $windowMinutes),
            $this->failureCountByIp($ip, $windowMinutes)
        );
    }

    /**
     * Politica progressiva de bloqueio baseada em falhas recentes.
     *
     * @return array{window:int,max_failures:int,captcha_after:int}
     */
    public function recommendedPolicy(string $email, string $ip): array
    {
        $recent = $this->failureCount($email, $ip, 60);

        if ($recent >= 20) {
            return ['window' => 180, 'max_failures' => 5, 'captcha_after' => 3];
        }

        if ($recent >= 10) {
            return ['window' => 60, 'max_failures' => 5, 'captcha_after' => 3];
        }

        if ($recent >= 5) {
            return ['window' => 30, 'max_failures' => 5, 'captcha_after' => 3];
        }

        return ['window' => 15, 'max_failures' => 5, 'captcha_after' => 3];
    }

    public function secondsUntilUnlock(string $email, string $ip, int $windowMinutes = 15): int
    {
        $stmt = $this->db->prepare(
            "SELECT attempted_at FROM login_attempts
             WHERE success=0 AND (email = ? OR ip = ?)
               AND attempted_at >= DATE_SUB(NOW(), INTERVAL ? MINUTE)
             ORDER BY attempted_at ASC
             LIMIT 1"
        );
        $stmt->bind_param('ssi', $email, $ip, $windowMinutes);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result instanceof mysqli_result ? $result->fetch_assoc() : null;
        if (!$row) {
            return 0;
        }

        $first = strtotime((string) $row['attempted_at']);
        if ($first === false) {
            return 0;
        }

        $unlockAt = $first + ($windowMinutes * 60);
        return max(0, $unlockAt - time());
    }

    private function failureCountByEmail(string $email, int $windowMinutes): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) t FROM login_attempts
             WHERE success=0 AND email = ?
               AND attempted_at >= DATE_SUB(NOW(), INTERVAL ? MINUTE)"
        );
        $stmt->bind_param('si', $email, $windowMinutes);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result instanceof mysqli_result ? $result->fetch_assoc() : null;
        return (int) ($row['t'] ?? 0);
    }

    private function failureCountByIp(string $ip, int $windowMinutes): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) t FROM login_attempts
             WHERE success=0 AND ip = ?
               AND attempted_at >= DATE_SUB(NOW(), INTERVAL ? MINUTE)"
        );
        $stmt->bind_param('si', $ip, $windowMinutes);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result instanceof mysqli_result ? $result->fetch_assoc() : null;
        return (int) ($row['t'] ?? 0);
    }
}
