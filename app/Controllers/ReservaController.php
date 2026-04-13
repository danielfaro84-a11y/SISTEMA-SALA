<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Reserva.php';
require_once BASE_PATH . '/app/Models/Sala.php';
require_once BASE_PATH . '/app/Services/ReservaRules.php';

/**
 * Controlador do fluxo de solicitação de reservas por usuários finais.
 */
class ReservaController extends Controller {
    /**
     * Exibe formulário de solicitação com feedback de sessão.
     */
    public function solicitarForm(): void {
        $this->requireAuth();
        $model = new Sala();
        $error   = $_SESSION['error']   ?? null;
        $success = $_SESSION['success'] ?? null;
        unset($_SESSION['error'], $_SESSION['success']);

        $this->render('reservas/solicitar', [
            'salas_arr' => $model->listarDisponiveis(),
            'error'     => $error,
            'success'   => $success,
        ]);
    }

    /**
     * Valida dados de solicitação e cria reserva pendente de aprovação.
     */
    public function solicitar(): void {
        $this->requireAuth();

        $usuario_id = intval($_SESSION['id'] ?? 0);
        if (!$usuario_id) {
            $_SESSION['error'] = 'Usuário não autenticado.';
            $this->redirect('reservas/solicitar');
        }

        $sala_id    = intval($_POST['sala_id'] ?? 0);
        $inicioData = trim($_POST['inicio_data'] ?? '');
        $inicioHora = trim($_POST['inicio_hora'] ?? '');
        $fimData    = trim($_POST['fim_data']    ?? '');
        $fimHora    = trim($_POST['fim_hora']    ?? '');
        $inicio     = $inicioData && $inicioHora ? $inicioData . 'T' . $inicioHora : '';
        $fim        = $fimData    && $fimHora    ? $fimData    . 'T' . $fimHora    : '';

        // Validação básica dos campos obrigatórios de período e sala.
        if (!$sala_id || !$inicio || !$fim) {
            $_SESSION['error'] = 'Sala, data de início e fim são obrigatórios.';
            $this->redirect('reservas/solicitar');
        }

        $dt_inicio = DateTime::createFromFormat('Y-m-d\TH:i', $inicio);
        $dt_fim    = DateTime::createFromFormat('Y-m-d\TH:i', $fim);
        if (!$dt_inicio || !$dt_fim || !ReservaRules::periodoValido($inicio, $fim)) {
            $_SESSION['error'] = 'Período inválido.';
            $this->redirect('reservas/solicitar');
        }

        $salaModel   = new Sala();
        $reservaModel = new Reserva();

        $sala = $salaModel->encontrarPorId($sala_id);
        if (!$sala) {
            $_SESSION['error'] = 'Sala inexistente.';
            $this->redirect('reservas/solicitar');
        }

        if (!ReservaRules::salaDisponivelParaReserva($sala)) {
            $_SESSION['error'] = 'Sala indisponível para reserva.';
            $this->redirect('reservas/solicitar');
        }

        $inicio_str = $dt_inicio->format('Y-m-d H:i:s');
        $fim_str    = $dt_fim->format('Y-m-d H:i:s');

        if ($reservaModel->temConflito($sala_id, $inicio_str, $fim_str)) {
            $_SESSION['error'] = 'Este horário já está reservado.';
            $this->redirect('reservas/solicitar');
        }

        if ($reservaModel->criar($sala_id, $usuario_id, $inicio_str, $fim_str)) {
            $_SESSION['success'] = 'Reserva solicitada com sucesso! Aguarde aprovação.';
        } else {
            $_SESSION['error'] = 'Erro ao solicitar reserva.';
        }

        $this->redirect('reservas/solicitar');
    }
}
