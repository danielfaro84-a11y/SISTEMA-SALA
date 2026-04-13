<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/core/AuditLogger.php';
require_once BASE_PATH . '/core/InputValidator.php';
require_once BASE_PATH . '/app/Models/Reserva.php';
require_once BASE_PATH . '/app/Models/Sala.php';
require_once BASE_PATH . '/config/cache.php';

/**
 * API do calendário/reservas com operações de leitura e manutenção.
 */
class ReservaApiController extends Controller {
    /**
     * Processa listagem de eventos e ações de criar/editar/remover reserva.
     */
    public function handle(): void {
        header('Content-Type: application/json; charset=utf-8');

        if (!isset($_SESSION['usuario']) || !isset($_SESSION['id'])) {
            $this->json(['status' => 'erro', 'msg' => 'Não autenticado'], 401);
        }

        $usuario_id = intval($_SESSION['id']);
        $isAdmin    = $this->isAdmin();
        $model      = new Reserva();

        // ── GET: listar eventos para o calendário ──────────────────────────
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $start = $_GET['start'] ?? date('Y-m-d');
            $end   = $_GET['end']   ?? date('Y-m-d', strtotime('+1 month'));
            $max_end = date('Y-m-d', strtotime('+3 months'));
            if (strtotime($end) > strtotime($max_end)) {
                $end = $max_end;
            }

            // Cache de janela temporal para reduzir carga em navegação de calendário.
            $cache_key   = "reservas_{$start}_{$end}";
            $cached_data = CalendarCache::get($cache_key);
            if ($cached_data !== false) {
                echo json_encode($cached_data);
                exit;
            }

            $reservas = $model->listarPorPeriodo($start, $end, $usuario_id, $isAdmin);
            $events   = [];

            foreach ($reservas as $row) {
                $events[] = [
                    'id'              => (int) $row['id'],
                    'title'           => $row['nome_sala'] . ' - ' . $row['usuario'] . ' (' . $row['status'] . ')',
                    'start'           => $row['data_inicio'],
                    'end'             => $row['data_fim'],
                    'backgroundColor' => $row['status'] === 'Aberto' ? '#e4032e' : '#1f3464',
                    'borderColor'     => '#e4032e',
                    'textColor'       => '#ffffff',
                    'className'       => 'reserva-confirmada',
                    'extendedProps'   => [
                        'usuario'    => $row['usuario'],
                        'sala'       => $row['nome_sala'],
                        'sala_id'    => (int) $row['sala_id'],
                        'status'     => $row['status'],
                        'tipo'       => 'reserva',
                        'usuario_id' => (int) $row['usuario_id'],
                    ],
                ];
            }

            // Disponibilidade das salas (fundo do calendário)
            $salaModel  = new Sala();
            $salas_disp = $salaModel->listarDisponiveis();
            $current    = strtotime($start);
            $end_ts     = strtotime($end);

            foreach ($salas_disp as $sala) {
                $status = 'livre';
                $cor    = '#1f3464';
                // Verificar se está em manutenção usando a query completa
                $db   = $this->db();
                $row2 = $db->query("SELECT ac_status, manutencao FROM salas WHERE id=" . intval($sala['id']))->fetch_assoc();
                if ($row2 && (strtolower(trim($row2['ac_status'])) === 'manutencao' || !empty(trim($row2['manutencao'])))) {
                    $status = 'manutencao';
                    $cor    = '#ffd500';
                }

                $temp = $current;
                while ($temp <= $end_ts) {
                    if (date('N', $temp) <= 5) {
                        $data_str = date('Y-m-d', $temp);
                        $events[] = [
                            'id'              => 'bg_' . $sala['id'] . '_' . $data_str,
                            'title'           => $sala['nome_sala'] . ' - ' . ucfirst($status),
                            'start'           => $data_str . 'T08:00:00',
                            'end'             => $data_str . 'T18:00:00',
                            'backgroundColor' => $cor,
                            'borderColor'     => $cor,
                            'display'         => 'background',
                            'className'       => 'disponibilidade-' . $status,
                            'extendedProps'   => ['sala' => $sala['nome_sala'], 'status' => $status, 'tipo' => 'disponibilidade'],
                        ];
                    }
                    $temp = strtotime('+1 day', $temp);
                }
            }

            CalendarCache::set($cache_key, $events);
            echo json_encode($events);
            exit;
        }

        // ── POST: criar / editar / deletar ────────────────────────────────
        $acao    = $_POST['acao']    ?? 'criar';
        $sala_id = intval($_POST['sala_id'] ?? 0);
        $inicio  = trim($_POST['inicio'] ?? '');
        $fim     = trim($_POST['fim']    ?? '');

        if ($acao === 'criar') {
            $requiredError = InputValidator::required($_POST, ['sala_id', 'inicio', 'fim']);
            if ($requiredError) {
                $this->json(['status' => 'erro', 'msg' => 'Campos obrigatórios']);
            }

            $salaModel = new Sala();
            $sala      = $salaModel->encontrarPorId($sala_id);
            if (!$sala) {
                $this->json(['status' => 'erro', 'msg' => 'Sala não encontrada']);
            }
            if ($sala['status'] !== 'Disponivel') {
                $this->json(['status' => 'erro', 'msg' => 'Sala indisponível']);
            }
            if ($model->temConflito($sala_id, $inicio, $fim)) {
                $this->json(['status' => 'erro', 'msg' => 'Horário já reservado']);
            }

            if ($model->criar($sala_id, $usuario_id, $inicio, $fim)) {
                CalendarCache::clear();
                AuditLogger::log('reserva.criar', ['usuario_id' => $usuario_id, 'sala_id' => $sala_id, 'inicio' => $inicio, 'fim' => $fim]);
                $this->json(['status' => 'ok', 'msg' => 'Reserva criada com sucesso']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao criar reserva']);
        }

        if ($acao === 'editar') {
            $reserva_id = intval($_POST['id'] ?? 0);
            $requiredError = InputValidator::required($_POST, ['id', 'inicio', 'fim']);
            if (!$reserva_id || $requiredError) {
                $this->json(['status' => 'erro', 'msg' => 'Campos obrigatórios']);
            }

            $reserva = $model->encontrarPorId($reserva_id);
            if (!$reserva || $reserva['status'] === 'Cancelado') {
                $this->json(['status' => 'erro', 'msg' => 'Reserva não encontrada']);
            }
            if (!$isAdmin && intval($reserva['usuario_id']) !== $usuario_id) {
                $this->json(['status' => 'erro', 'msg' => 'Permissão negada'], 403);
            }
            if ($model->temConflito(intval($reserva['sala_id']), $inicio, $fim, $reserva_id)) {
                $this->json(['status' => 'erro', 'msg' => 'Horário já reservado']);
            }

            if ($model->atualizar($reserva_id, $inicio, $fim)) {
                CalendarCache::clear();
                AuditLogger::log('reserva.editar', ['reserva_id' => $reserva_id, 'usuario_id' => $usuario_id, 'inicio' => $inicio, 'fim' => $fim]);
                $this->json(['status' => 'ok', 'msg' => 'Reserva atualizada']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao atualizar']);
        }

        if ($acao === 'deletar') {
            $reserva_id = intval($_POST['id'] ?? 0);
            if (!$reserva_id) {
                $this->json(['status' => 'erro', 'msg' => 'ID obrigatório']);
            }

            $reserva = $model->encontrarPorId($reserva_id);
            if (!$reserva) {
                $this->json(['status' => 'erro', 'msg' => 'Reserva não encontrada']);
            }
            if (!$isAdmin && intval($reserva['usuario_id']) !== $usuario_id) {
                $this->json(['status' => 'erro', 'msg' => 'Permissão negada'], 403);
            }

            if ($model->cancelar($reserva_id)) {
                CalendarCache::clear();
                AuditLogger::log('reserva.cancelar', ['reserva_id' => $reserva_id, 'usuario_id' => $usuario_id]);
                $this->json(['status' => 'ok', 'msg' => 'Reserva removida']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao remover reserva']);
        }

        $this->json(['status' => 'erro', 'msg' => 'Ação inválida']);
    }
}
