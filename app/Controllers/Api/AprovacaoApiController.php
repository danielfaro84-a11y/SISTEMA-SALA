<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/core/AuditLogger.php';
require_once BASE_PATH . '/app/Models/Reserva.php';
require_once BASE_PATH . '/app/Models/Sala.php';
require_once BASE_PATH . '/app/Services/ReservaRules.php';
require_once BASE_PATH . '/config/cache.php';

/**
 * API para aprovar ou rejeitar reservas pendentes.
 */
class AprovacaoApiController extends Controller {
    /**
     * Processa ações de aprovação/rejeição com validação de permissão e conflito.
     */
    public function handle(): void {
        header('Content-Type: application/json; charset=utf-8');

        if (!isset($_SESSION['id'])) {
            $this->json(['status' => 'erro', 'msg' => 'Não autenticado'], 401);
        }

        if (!$this->hasRole(['admin', 'administrador', 'manutencao', 'manutenção', 'recepcao', 'recepção'])) {
            $this->json(['status' => 'erro', 'msg' => 'Acesso negado'], 403);
        }

        $acao = $_POST['acao'] ?? '';
        $id   = intval($_POST['id'] ?? 0);

        if (!$id || !in_array($acao, ['aprovar', 'rejeitar'])) {
            $this->json(['status' => 'erro', 'msg' => 'Parâmetros inválidos']);
        }

        $reservaModel = new Reserva();
        $reserva      = $reservaModel->encontrarPorId($id);

        if (!$reserva || $reserva['status'] !== 'Pendente') {
            $this->json(['status' => 'erro', 'msg' => 'Reserva não encontrada ou já processada']);
        }

        if ($acao === 'aprovar') {
            // Revalida disponibilidade no momento da aprovação para evitar corrida.
            $salaModel = new Sala();
            $sala      = $salaModel->encontrarPorId((int) $reserva['sala_id']);

            if (!$sala || !ReservaRules::salaDisponivelParaReserva($sala)) {
                $this->json(['status' => 'erro', 'msg' => 'Sala está em manutenção']);
            }
            if ($reservaModel->temConflito((int) $reserva['sala_id'], $reserva['data_inicio'], $reserva['data_fim'], $id)) {
                $this->json(['status' => 'erro', 'msg' => 'Conflito de horário detectado']);
            }

            if ($reservaModel->aprovar($id)) {
                CalendarCache::clear();
                AuditLogger::log('reserva.aprovar', ['reserva_id' => $id, 'sala_id' => $reserva['sala_id'] ?? null]);
                $this->json(['status' => 'ok', 'msg' => 'Reserva aprovada com sucesso']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao aprovar reserva']);
        }

        if ($acao === 'rejeitar') {
            if ($reservaModel->rejeitar($id)) {
                CalendarCache::clear();
                AuditLogger::log('reserva.rejeitar', ['reserva_id' => $id, 'sala_id' => $reserva['sala_id'] ?? null]);
                $this->json(['status' => 'ok', 'msg' => 'Reserva rejeitada']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao rejeitar reserva']);
        }

        $this->json(['status' => 'erro', 'msg' => 'Ação inválida']);
    }
}
