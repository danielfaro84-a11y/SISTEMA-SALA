<?php
require_once BASE_PATH . '/core/Model.php';

class Usuario extends Model {
    public function listarTodos(): array {
        $stmt = $this->db->prepare("SELECT id, nome, email, nivel, status, data_criacao as criado FROM usuarios ORDER BY nome");
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        while ($r = $result->fetch_assoc()) $rows[] = $r;
        return $rows;
    }

    public function encontrarPorId(int $id): ?array {
        $stmt = $this->db->prepare("SELECT id, nome, email, nivel, status FROM usuarios WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            return $result->fetch_assoc() ?: null;
        }

        return null;
    }

    public function encontrarPorEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            return $result->fetch_assoc() ?: null;
        }

        return null;
    }

    public function criar(string $nome, string $email, string $senha, string $nivel, string $status): bool {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO usuarios (nome, email, senha, nivel, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $nome, $email, $hash, $nivel, $status);
        return $stmt->execute();
    }

    public function atualizar(int $id, string $nome, string $email, string $nivel, string $status, string $senha = ''): bool {
        if ($senha) {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("UPDATE usuarios SET nome=?, email=?, senha=?, nivel=?, status=? WHERE id=?");
            $stmt->bind_param('sssssi', $nome, $email, $hash, $nivel, $status, $id);
        } else {
            $stmt = $this->db->prepare("UPDATE usuarios SET nome=?, email=?, nivel=?, status=? WHERE id=?");
            $stmt->bind_param('ssssi', $nome, $email, $nivel, $status, $id);
        }
        return $stmt->execute();
    }

    public function deletar(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}
