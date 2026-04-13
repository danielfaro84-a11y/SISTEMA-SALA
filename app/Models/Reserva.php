<?php
require_once BASE_PATH . '/core/Model.php';

/**
 * Modelo de reservas com regras de conflito, status e consultas de calendário.
 */
class Reserva extends Model {
    /**
     * Lista reservas pendentes com dados de sala e solicitante.
     */
    public function listarPendentes(): array {
        $res = $this->db->query("
            SELECT r.*, s.nome_sala, s.status as sala_status, s.ac_status, s.manutencao, u.nome as usuario_nome
            FROM reservas r
            JOIN salas s ON s.id = r.sala_id
            JOIN usuarios u ON u.id = r.usuario_id
            WHERE r.status = 'aberto' OR r.status = 'Pendente'
            ORDER BY r.created_at DESC
        ");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        return $rows;
    }

    /**
     * Busca reserva por ID.
     */
    public function encontrarPorId(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM reservas WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            return $result->fetch_assoc() ?: null;
        }

        $id = (int) $id;
        $res = $this->db->query("SELECT * FROM reservas WHERE id = {$id}");
        if ($res instanceof mysqli_result) {
            return $res->fetch_assoc() ?: null;
        }

        return null;
    }

    /**
     * Cria uma nova reserva em status Pendente.
     */
    public function criar(int $sala_id, int $usuario_id, string $inicio, string $fim): bool {
        $stmt = $this->db->prepare("INSERT INTO reservas (sala_id, usuario_id, data_inicio, data_fim, status) VALUES (?, ?, ?, ?, 'Pendente')");
        $stmt->bind_param('iiss', $sala_id, $usuario_id, $inicio, $fim);
        return $stmt->execute();
    }

    /**
     * Atualiza intervalo de tempo de uma reserva.
     */
    public function atualizar(int $id, string $inicio, string $fim): bool {
        $stmt = $this->db->prepare("UPDATE reservas SET data_inicio=?, data_fim=? WHERE id=?");
        $stmt->bind_param('ssi', $inicio, $fim, $id);
        return $stmt->execute();
    }

    /**
     * Cancela reserva (soft-cancel via status).
     */
    public function cancelar(int $id): bool {
        $stmt = $this->db->prepare("UPDATE reservas SET status='Cancelado' WHERE id=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    /**
     * Aprova reserva pendente para status Aberto.
     */
    public function aprovar(int $id): bool {
        $stmt = $this->db->prepare("UPDATE reservas SET status='Aberto' WHERE id=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    /**
     * Rejeita reserva pendente.
     */
    public function rejeitar(int $id): bool {
        $stmt = $this->db->prepare("UPDATE reservas SET status='Cancelado' WHERE id=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    /**
     * Verifica conflito de horários em reservas ativas.
     */
    public function temConflito(int $sala_id, string $inicio, string $fim, int $exceto_id = 0): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) t FROM reservas WHERE sala_id=? AND status!='Cancelado' AND data_inicio < ? AND data_fim > ? AND id != ?");
        $stmt->bind_param('issi', $sala_id, $fim, $inicio, $exceto_id);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            $row = $result->fetch_assoc();
            return (int) ($row['t'] ?? 0) > 0;
        }

        $sala_id = (int) $sala_id;
        $exceto_id = (int) $exceto_id;
        $inicioEsc = $this->db->real_escape_string($inicio);
        $fimEsc = $this->db->real_escape_string($fim);
        $sql = "SELECT COUNT(*) t FROM reservas WHERE sala_id={$sala_id} AND status!='Cancelado' AND data_inicio < '{$fimEsc}' AND data_fim > '{$inicioEsc}' AND id != {$exceto_id}";
        $res = $this->db->query($sql);
        if ($res instanceof mysqli_result) {
            $row = $res->fetch_assoc();
            return (int) ($row['t'] ?? 0) > 0;
        }

        return false;
    }

    /**
     * Verifica conflito apenas entre reservas pendentes.
     */
    public function temConflitoPendente(int $sala_id, string $inicio, string $fim, int $exceto_id): bool {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as conflitos FROM reservas
            WHERE sala_id = ? AND status IN ('Pendente')
            AND data_inicio < ? AND data_fim > ? AND id != ?
        ");
        $stmt->bind_param('issi', $sala_id, $fim, $inicio, $exceto_id);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            $row = $result->fetch_assoc();
            return (int) ($row['conflitos'] ?? 0) > 0;
        }

        $sala_id = (int) $sala_id;
        $exceto_id = (int) $exceto_id;
        $inicioEsc = $this->db->real_escape_string($inicio);
        $fimEsc = $this->db->real_escape_string($fim);
        $sql = "SELECT COUNT(*) as conflitos FROM reservas WHERE sala_id = {$sala_id} AND status IN ('Pendente') AND data_inicio < '{$fimEsc}' AND data_fim > '{$inicioEsc}' AND id != {$exceto_id}";
        $res = $this->db->query($sql);
        if ($res instanceof mysqli_result) {
            $row = $res->fetch_assoc();
            return (int) ($row['conflitos'] ?? 0) > 0;
        }

        return false;
    }

    /**
     * Lista reservas no período, respeitando escopo de permissão.
     */
    public function listarPorPeriodo(string $inicio, string $fim, int $usuario_id, bool $isAdmin): array {
        if (!$isAdmin) {
            $sql = "SELECT r.id, r.sala_id, s.nome_sala, r.data_inicio, r.data_fim, r.status, r.usuario_id, u.nome as usuario
                    FROM reservas r JOIN salas s ON s.id=r.sala_id JOIN usuarios u ON u.id=r.usuario_id
                    WHERE r.data_inicio >= ? AND r.data_fim <= ? AND (r.status='Aberto' OR r.usuario_id=?)
                    ORDER BY r.data_inicio";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('ssi', $inicio, $fim, $usuario_id);
        } else {
            $sql = "SELECT r.id, r.sala_id, s.nome_sala, r.data_inicio, r.data_fim, r.status, r.usuario_id, u.nome as usuario
                    FROM reservas r JOIN salas s ON s.id=r.sala_id JOIN usuarios u ON u.id=r.usuario_id
                    WHERE r.data_inicio >= ? AND r.data_fim <= ? AND r.status != 'Cancelado'
                    ORDER BY r.data_inicio";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('ss', $inicio, $fim);
        }
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            $rows = [];
            while ($r = $result->fetch_assoc()) $rows[] = $r;
            return $rows;
        }

        $inicioEsc = $this->db->real_escape_string($inicio);
        $fimEsc = $this->db->real_escape_string($fim);
        $usuario_id = (int) $usuario_id;
        if (!$isAdmin) {
            $sql = "SELECT r.id, r.sala_id, s.nome_sala, r.data_inicio, r.data_fim, r.status, r.usuario_id, u.nome as usuario
                    FROM reservas r JOIN salas s ON s.id=r.sala_id JOIN usuarios u ON u.id=r.usuario_id
                    WHERE r.data_inicio >= '{$inicioEsc}' AND r.data_fim <= '{$fimEsc}' AND (r.status='Aberto' OR r.usuario_id={$usuario_id})
                    ORDER BY r.data_inicio";
        } else {
            $sql = "SELECT r.id, r.sala_id, s.nome_sala, r.data_inicio, r.data_fim, r.status, r.usuario_id, u.nome as usuario
                    FROM reservas r JOIN salas s ON s.id=r.sala_id JOIN usuarios u ON u.id=r.usuario_id
                    WHERE r.data_inicio >= '{$inicioEsc}' AND r.data_fim <= '{$fimEsc}' AND r.status != 'Cancelado'
                    ORDER BY r.data_inicio";
        }
        $res = $this->db->query($sql);
        $rows = [];
        if ($res instanceof mysqli_result) {
            while ($r = $res->fetch_assoc()) $rows[] = $r;
        }
        return $rows;
    }

    /**
     * Lista metadados de disponibilidade de salas no período.
     */
    public function listarDisponibilidadeSalas(string $inicio, string $fim): array {
        $res = $this->db->query("SELECT id, nome_sala, status, ac_status, manutencao FROM salas WHERE status='Disponivel' ORDER BY nome_sala");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        return $rows;
    }

    /**
     * Conta reservas por status.
     */
    public function contarPorStatus(string $status): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) t FROM reservas WHERE status=?");
        $stmt->bind_param('s', $status);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            $row = $result->fetch_assoc();
            return (int) ($row['t'] ?? 0);
        }

        $statusEsc = $this->db->real_escape_string($status);
        $res = $this->db->query("SELECT COUNT(*) t FROM reservas WHERE status='{$statusEsc}'");
        if ($res instanceof mysqli_result) {
            $row = $res->fetch_assoc();
            return (int) ($row['t'] ?? 0);
        }

        return 0;
    }

    /**
     * Conta total de reservas.
     */
    public function total(): int {
        return (int) $this->db->query("SELECT COUNT(*) t FROM reservas")->fetch_assoc()['t'];
    }

    /**
     * Retorna ranking de salas mais reservadas.
     */
    public function topSalas(int $limit = 5): array {
        $res = $this->db->query("SELECT s.nome_sala, COUNT(r.id) total FROM reservas r JOIN salas s ON s.id=r.sala_id GROUP BY s.id ORDER BY total DESC LIMIT $limit");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        return $rows;
    }

    /**
     * Lista lembretes de término de uso para notificações ao usuário.
     */
    public function listarLembretesFimUso(int $usuarioId, int $minutosAntes = 10, int $minutosDepois = 30): array {
        $usuarioId = (int) $usuarioId;
        $minutosAntes = max(1, $minutosAntes);
        $minutosDepois = max(1, $minutosDepois);

        $sql = "
            SELECT
                r.id,
                r.sala_id,
                s.nome_sala,
                r.data_inicio,
                r.data_fim,
                CASE
                    WHEN r.data_fim >= NOW() THEN 'ending_soon'
                    ELSE 'ended'
                END AS reminder_type,
                TIMESTAMPDIFF(MINUTE, NOW(), r.data_fim) AS minutes_until_end,
                TIMESTAMPDIFF(MINUTE, r.data_fim, NOW()) AS minutes_since_end
            FROM reservas r
            JOIN salas s ON s.id = r.sala_id
            WHERE r.usuario_id = ?
              AND r.status = 'Aberto'
              AND (
                    r.data_fim BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL ? MINUTE)
                 OR r.data_fim BETWEEN DATE_SUB(NOW(), INTERVAL ? MINUTE) AND NOW()
              )
            ORDER BY r.data_fim ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('iii', $usuarioId, $minutosAntes, $minutosDepois);
        $stmt->execute();

        $result = $stmt->get_result();
        if (!($result instanceof mysqli_result)) {
            return [];
        }

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        return $rows;
    }
}
