<?php
require_once BASE_PATH . '/core/Model.php';

/**
 * Modelo de acesso e manutenção dos equipamentos.
 */
class Equipamento extends Model {
    /**
     * Lista todos os equipamentos com sala relacionada.
     */
    public function listarTodos(): array {
        $res = $this->db->query("SELECT e.*, s.nome_sala FROM equipamentos e LEFT JOIN salas s ON s.id = e.sala_id ORDER BY e.nome");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        return $rows;
    }

    /**
     * Lista equipamentos vinculados a uma sala.
     */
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

    /**
     * Lista equipamentos disponíveis para seleção em chamados.
     */
    public function listarDisponiveis(): array {
        $res = $this->db->query("SELECT id, nome FROM equipamentos WHERE status IN ('Disponivel', 'Disponível', 'Funcionando') ORDER BY nome");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        return $rows;
    }

    /**
     * Lista equipamentos funcionando por tipo (ex.: TV/Climatizador).
     */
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

    /**
     * Conta equipamentos funcionando por tipo para cartões de resumo.
     */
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

    /**
     * Busca equipamento por ID.
     */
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

    /**
     * Cria um novo equipamento.
     */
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

    /**
     * Atualiza dados de equipamento existente.
     */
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

    /**
     * Remove equipamento por ID.
     */
    public function deletar(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM equipamentos WHERE id=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    /**
     * Busca equipamento pelo número de patrimônio (para bater inventário).
     * Retorna o equipamento com o nome da sala vinculada.
     */
    public function buscarPorPatrimonio(string $patrimonio): ?array {
        $stmt = $this->db->prepare(
            "SELECT e.*, s.nome_sala FROM equipamentos e LEFT JOIN salas s ON s.id = e.sala_id WHERE e.numero_patrimonio = ? LIMIT 1"
        );
        $stmt->bind_param('s', $patrimonio);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            return $result->fetch_assoc() ?: null;
        }

        $esc = $this->db->real_escape_string($patrimonio);
        $res = $this->db->query("SELECT e.*, s.nome_sala FROM equipamentos e LEFT JOIN salas s ON s.id = e.sala_id WHERE e.numero_patrimonio = '{$esc}' LIMIT 1");
        if ($res instanceof mysqli_result) {
            return $res->fetch_assoc() ?: null;
        }
        return null;
    }

    /**
     * Conta total de equipamentos cadastrados.
     */
    public function total(): int {
        return (int) $this->db->query("SELECT COUNT(*) t FROM equipamentos")->fetch_assoc()['t'];
    }
}
