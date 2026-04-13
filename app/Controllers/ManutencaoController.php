<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Chamado.php';

/**
 * Controlador do módulo de manutenção e aprovação operacional de reservas.
 */
class ManutencaoController extends Controller {
    /**
     * Exibe painel de chamados do setor de manutenção.
     */
    public function painel(): void {
        // Rota legada: redireciona para o painel unificado dentro de Chamados.
        $this->redirect('chamados/manutencao');
    }

    /**
     * Exibe lista de reservas pendentes com análise de disponibilidade.
     */
    public function aprovacao(): void {
        $this->requireRole(['admin', 'administrador', 'manutencao', 'manutenção', 'recepcao', 'recepção']);

        require_once BASE_PATH . '/app/Models/Reserva.php';
        $reservaModel = new Reserva();

        $pendentes_raw = $reservaModel->listarPendentes();

        // Pré-computa disponibilidade para cada reserva (evita lógica na view)
        $pendentes_arr = [];
        foreach ($pendentes_raw as $reserva) {
            $disponivel = true;
            $motivo     = '';

            if ($reserva['sala_status'] !== 'Disponivel') {
                $disponivel = false;
                $motivo     = 'Sala não disponível';
            } elseif (strtolower(trim($reserva['ac_status'] ?? '')) === 'manutencao' || !empty(trim($reserva['manutencao'] ?? ''))) {
                $disponivel = false;
                $motivo     = 'Sala em manutenção';
            } elseif ($reservaModel->temConflitoPendente($reserva['sala_id'], $reserva['data_inicio'], $reserva['data_fim'], $reserva['id'])) {
                $disponivel = false;
                $motivo     = 'Conflito de horário';
            }

            $reserva['disponivel'] = $disponivel;
            $reserva['motivo']     = $motivo;
            $pendentes_arr[]       = $reserva;
        }

        $this->render('manutencao/aprovacao_reservas', ['pendentes_arr' => $pendentes_arr]);
    }
}
