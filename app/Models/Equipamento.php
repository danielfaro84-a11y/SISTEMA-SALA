<?php
require_once BASE_PATH . '/core/Model.php';

class Equipamento extends Model {
    public function listarTodos(): array {
        $res = $this->db->query("SELECT e.*, s.nome_sala FROM equipamentos e LEFT JOIN salas s ON s.id = e.sala_id ORDER BY e.nome");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        return $rows;
    }

    public function listarPorSala(int $sala_id): array {
        $stmt = $this->db->prepare("SELECT * FROM equipamentos WHERE sala_id = ? ORDER BY nome");
        $stmt->bind_param('i', $sala_id);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            $rows = [];
            while ($r = $result->fetch_assoc()) $rows[] = $r;
            return $rows;
        }

        $sala_id = (int) $sala_id;
        $res = $this->db->query("SELECT * FROM equipamentos WHERE sala_id = {$sala_id} ORDER BY nome");
        $rows = [];
        if ($res instanceof mysqli_result) {
            while ($r = $res->fetch_assoc()) $rows[] = $r;
        }
        return $rows;
    }

    public function listarDisponiveis(): array {
        $res = $this->db->query("SELECT id, nome FROM equipamentos WHERE status='Disponivel' ORDER BY nome");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        return $rows;
    }

    public function listarFuncionandoPorTipo(string $tipo): array {
        $stmt = $this->db->prepare("SELECT e.*, s.nome_sala FROM equipamentos e LEFT JOIN salas s ON s.id = e.sala_id WHERE e.tipo = ? AND e.status = 'Funcionando' ORDER BY e.id DESC");
        $stmt->bind_param('s', $tipo);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            $rows = [];
            while ($r = $result->fetch_assoc()) $rows[] = $r;
            return $rows;
        }

        // Fallback para ambientes sem mysqlnd (get_result() pode retornar false)
        $tipoEsc = $this->db->real_escape_string($tipo);
        $res = $this->db->query("SELECT e.*, s.nome_sala FROM equipamentos e LEFT JOIN salas s ON s.id = e.sala_id WHERE e.tipo = '{$tipoEsc}' AND e.status = 'Funcionando' ORDER BY e.id DESC");
        $rows = [];
        if ($res instanceof mysqli_result) {
            while ($r = $res->fetch_assoc()) $rows[] = $r;
        }
        return $rows;
    }

    public function contarFuncionandoPorTipo(string $tipo): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) t FROM equipamentos WHERE status = 'Funcionando' AND tipo = ?");
        $stmt->bind_param('s', $tipo);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            $row = $result->fetch_assoc();
            return (int) ($row['t'] ?? 0);
        }

        // Fallback para ambientes sem mysqlnd
        $tipoEsc = $this->db->real_escape_string($tipo);
        $res = $this->db->query("SELECT COUNT(*) t FROM equipamentos WHERE status = 'Funcionando' AND tipo = '{$tipoEsc}'");
        if ($res instanceof mysqli_result) {
            $row = $res->fetch_assoc();
            return (int) ($row['t'] ?? 0);
        }

        return 0;
    }

    public function encontrarPorId(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM equipamentos WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            return $result->fetch_assoc() ?: null;
        }

        $id = (int) $id;
        $res = $this->db->query("SELECT * FROM equipamentos WHERE id = {$id}");
        if ($res instanceof mysqli_result) {
            return $res->fetch_assoc() ?: null;
        }

        return null;
    }

    public function criar(
        string $nome,
        string $tipo,
        int $sala_id,
        string $status,
        string $marca = '',
        string $modelo = '',
        string $numero_serie = '',
        string $numero_patrimonio = '',
        ?int $polegadas = null,
        string $voltagem = '',
        ?int $btus = null
    ): bool {
        $stmt = $this->db->prepare("INSERT INTO equipamentos (nome, tipo, sala_id, status, marca, modelo, numero_serie, numero_patrimonio, polegadas, voltagem, btus) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssisssssisi', $nome, $tipo, $sala_id, $status, $marca, $modelo, $numero_serie, $numero_patrimonio, $polegadas, $voltagem, $btus);
        return $stmt->execute();
    }

    public function atualizar(
        int $id,
        string $nome,
        string $tipo,
        int $sala_id,
        string $status,
        string $marca = '',
        string $modelo = '',
        string $numero_serie = '',
        string $numero_patrimonio = '',
        ?int $polegadas = null,
        string $voltagem = '',
        ?int $btus = null
    ): bool {
        $stmt = $this->db->prepare("UPDATE equipamentos SET nome=?, tipo=?, sala_id=?, status=?, marca=?, modelo=?, numero_serie=?, numero_patrimonio=?, polegadas=?, voltagem=?, btus=? WHERE id=?");
        $stmt->bind_param('ssisssssisii', $nome, $tipo, $sala_id, $status, $marca, $modelo, $numero_serie, $numero_patrimonio, $polegadas, $voltagem, $btus, $id);
        return $stmt->execute();
    }

    public function deletar(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM equipamentos WHERE id=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function total(): int {
        return (int) $this->db->query("SELECT COUNT(*) t FROM equipamentos")->fetch_assoc()['t'];
    }
}
