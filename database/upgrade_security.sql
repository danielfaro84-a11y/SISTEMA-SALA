-- Upgrade de seguranca e observabilidade

CREATE TABLE IF NOT EXISTS login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(190) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    success TINYINT(1) NOT NULL DEFAULT 0,
    attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email_attempted (email, attempted_at),
    INDEX idx_ip_attempted (ip, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS audit_events (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    event VARCHAR(120) NOT NULL,
    user_id INT NULL,
    user_name VARCHAR(120) NULL,
    ip VARCHAR(45) NULL,
    context_json JSON NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_event_created (event, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
