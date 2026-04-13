<?php
require_once BASE_PATH . '/core/Model.php';

/**
 * Modelo de acesso a dados da entidade Sala.
 */
class Sala extends Model {
    /**
     * Retorna todas as salas cadastradas.
     */
    public function listarTodas(): array {
        $res = $this->db->query("SELECT * FROM salas ORDER BY nome_sala");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        return $rows;
    }

    /**
     * Retorna salas marcadas como disponíveis para reserva.
     */
    public function listarDisponiveis(): array {
        $res = $this->db->query("SELECT id, nome_sala FROM salas WHERE status='Disponivel' ORDER BY nome_sala");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        return $rows;
    }

    /**
     * Busca uma sala pelo identificador primário.
     */
    public function encontrarPorId(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM salas WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            return $result->fetch_assoc() ?: null;
        }

        $id = (int) $id;
        $res = $this->db->query("SELECT * FROM salas WHERE id = {$id}");
        if ($res instanceof mysqli_result) {
            return $res->fetch_assoc() ?: null;
        }

        return null;
    }

    /**
     * Cria uma nova sala.
     */
    public function criar(string $nome, int $capacidade, string $bloco, string $status, string $ac_status, string $manutencao): bool {
        $stmt = $this->db->prepare("INSERT INTO salas (nome_sala, capacidade, bloco, status, ac_status, manutencao) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sissss', $nome, $capacidade, $bloco, $status, $ac_status, $manutencao);
        return $stmt->execute();
    }

    /**
     * Atualiza cadastro de sala existente.
     */
    public function atualizar(int $id, string $nome, int $capacidade, string $bloco, string $status, string $ac_status, string $manutencao): bool {
        $stmt = $this->db->prepare("UPDATE salas SET nome_sala=?, capacidade=?, bloco=?, status=?, ac_status=?, manutencao=? WHERE id=?");
        $stmt->bind_param('sissssi', $nome, $capacidade, $bloco, $status, $ac_status, $manutencao, $id);
        return $stmt->execute();
    }

    /**
     * Remove uma sala pelo ID.
     */
    public function deletar(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM salas WHERE id=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    /**
     * Conta total de salas para métricas da dashboard.
     */
    public function total(): int {
        return (int) $this->db->query("SELECT COUNT(*) t FROM salas")->fetch_assoc()['t'];
    }
}
