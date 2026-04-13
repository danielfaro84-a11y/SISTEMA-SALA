<?php
require_once BASE_PATH . '/core/Model.php';
require_once BASE_PATH . '/core/InputValidator.php';

/**
 * Modelo de usuários: autenticação, listagem e administração de contas.
 */
class Usuario extends Model {
    /**
     * Lista usuários para tela administrativa.
     */
    public function listarTodos(): array {
        $res = $this->db->query("SELECT id, nome, email, nivel, status, data_criacao as criado FROM usuarios ORDER BY nome");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        return $rows;
    }

    /**
     * Busca usuário por ID.
     */
    public function encontrarPorId(int $id): ?array {
        $stmt = $this->db->prepare("SELECT id, nome, email, nivel, status FROM usuarios WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            return $result->fetch_assoc() ?: null;
        }

        $id = (int) $id;
        $res = $this->db->query("SELECT id, nome, email, nivel, status FROM usuarios WHERE id = {$id}");
        if ($res instanceof mysqli_result) {
            return $res->fetch_assoc() ?: null;
        }

        return null;
    }

    /**
     * Busca usuário pelo e-mail para fluxo de login.
     */
    public function encontrarPorEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            return $result->fetch_assoc() ?: null;
        }

        $emailEsc = $this->db->real_escape_string($email);
        $res = $this->db->query("SELECT * FROM usuarios WHERE email = '{$emailEsc}'");
        if ($res instanceof mysqli_result) {
            return $res->fetch_assoc() ?: null;
        }

        return null;
    }

    /**
     * Cria usuário novo com hash seguro de senha.
     */
    public function criar(string $nome, string $email, string $senha, string $nivel, string $status): bool {
        $reason = null;
        if (!InputValidator::strongPassword($senha, $reason)) {
            return false;
        }

        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO usuarios (nome, email, senha, nivel, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $nome, $email, $hash, $nivel, $status);
        return $stmt->execute();
    }

    /**
     * Atualiza dados do usuário, com troca opcional de senha.
     */
    public function atualizar(int $id, string $nome, string $email, string $nivel, string $status, string $senha = ''): bool {
        if ($senha) {
            $reason = null;
            if (!InputValidator::strongPassword($senha, $reason)) {
                return false;
            }

            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("UPDATE usuarios SET nome=?, email=?, senha=?, nivel=?, status=? WHERE id=?");
            $stmt->bind_param('sssssi', $nome, $email, $hash, $nivel, $status, $id);
        } else {
            $stmt = $this->db->prepare("UPDATE usuarios SET nome=?, email=?, nivel=?, status=? WHERE id=?");
            $stmt->bind_param('ssssi', $nome, $email, $nivel, $status, $id);
        }
        return $stmt->execute();
    }

    /**
     * Remove usuário por ID.
     */
    public function deletar(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}
