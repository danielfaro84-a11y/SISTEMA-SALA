<?php
require_once BASE_PATH . '/core/Model.php';

/**
 * Modelo para gerenciamento de tokens de reset de senha
 */
class PasswordReset extends Model {

    /**
     * Cria um token de reset de senha para um usuário
     */
    public function criarToken(int $usuario_id): string {
        // Gerar token seguro
        $token = bin2hex(random_bytes(32));

        // Invalidar tokens anteriores do usuário
        $stmt = $this->db->prepare("UPDATE password_reset_tokens SET usado = 1 WHERE usuario_id = ? AND usado = 0");
        $stmt->bind_param('i', $usuario_id);
        $stmt->execute();

        // Inserir novo token (expira em 1 hora)
        $expira_em = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $stmt = $this->db->prepare("INSERT INTO password_reset_tokens (usuario_id, token, expira_em) VALUES (?, ?, ?)");
        $stmt->bind_param('iss', $usuario_id, $token, $expira_em);
        $stmt->execute();

        return $token;
    }

    /**
     * Valida um token de reset de senha
     */
    public function validarToken(string $token): ?int {
        $stmt = $this->db->prepare(
            "SELECT usuario_id FROM password_reset_tokens
             WHERE token = ? AND usado = 0 AND expira_em > NOW()
             LIMIT 1"
        );
        $stmt->bind_param('s', $token);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result && $row = $result->fetch_assoc()) {
            return (int) $row['usuario_id'];
        }

        return null;
    }

    /**
     * Marca um token como usado
     */
    public function usarToken(string $token): bool {
        $stmt = $this->db->prepare("UPDATE password_reset_tokens SET usado = 1 WHERE token = ?");
        $stmt->bind_param('s', $token);
        return $stmt->execute();
    }

    /**
     * Remove tokens expirados (limpeza)
     */
    public function limparTokensExpirados(): int {
        $stmt = $this->db->prepare("DELETE FROM password_reset_tokens WHERE expira_em < NOW()");
        $stmt->execute();
        return $this->db->affected_rows;
    }
}