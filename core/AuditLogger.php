<?php
/**
 * Logger de auditoria com fallback para arquivo local.
 *
 * Quando Monolog estiver disponível, usa JSON estruturado.
 * Caso contrário, grava linhas JSON em logs/audit.log.
 */
class AuditLogger
{
    private static $logger = null;

    private static function filePath(): string
    {
        $dir = BASE_PATH . '/logs';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir . '/audit.log';
    }

    private static function getMonolog()
    {
        if (self::$logger !== null) {
            return self::$logger;
        }

        if (!class_exists('Monolog\\Logger') || !class_exists('Monolog\\Handler\\StreamHandler') || !class_exists('Monolog\\Level')) {
            return null;
        }

        $loggerClass = 'Monolog\\Logger';
        $handlerClass = 'Monolog\\Handler\\StreamHandler';

        $logger = new $loggerClass('audit');
        $logger->pushHandler(new $handlerClass(self::filePath()));
        self::$logger = $logger;
        return self::$logger;
    }

    /** @param array<string,mixed> $context */
    public static function log(string $event, array $context = []): void
    {
        $payload = [
            'event' => $event,
            'ts' => date('c'),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_id' => $_SESSION['id'] ?? null,
            'user' => $_SESSION['usuario'] ?? null,
            'context' => $context,
        ];

        $monolog = self::getMonolog();
        if ($monolog) {
            $monolog->info($event, $payload);
            self::persistToDatabase($payload);
            return;
        }

        file_put_contents(self::filePath(), json_encode($payload, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND);

        self::persistToDatabase($payload);
    }

    /** @param array<string,mixed> $payload */
    private static function persistToDatabase(array $payload): void
    {
        try {
            if (!class_exists('Database')) {
                return;
            }

            $db = (new Database())->connect();
            $db->query(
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

            $event = (string) ($payload['event'] ?? 'unknown');
            $userId = isset($payload['user_id']) ? (int) $payload['user_id'] : null;
            $userName = isset($payload['user']) ? (string) $payload['user'] : null;
            $ip = isset($payload['ip']) ? (string) $payload['ip'] : null;
            $contextJson = json_encode($payload['context'] ?? [], JSON_UNESCAPED_UNICODE);

            $stmt = $db->prepare('INSERT INTO audit_events (event, user_id, user_name, ip, context_json) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('sisss', $event, $userId, $userName, $ip, $contextJson);
            $stmt->execute();
        } catch (Throwable $e) {
            // Não interrompe o fluxo de negócio por falha de auditoria.
        }
    }
}
