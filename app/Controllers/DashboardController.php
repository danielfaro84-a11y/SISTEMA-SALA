<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Sala.php';
require_once BASE_PATH . '/app/Models/Equipamento.php';
require_once BASE_PATH . '/app/Models/Chamado.php';
require_once BASE_PATH . '/app/Models/Reserva.php';

/**
 * Monta os indicadores exibidos na dashboard principal.
 */
class DashboardController extends Controller {
    /**
     * Carrega métricas consolidadas para o painel inicial.
     */
    public function index(): void {
        $this->requireAuth();

        $salaModel    = new Sala();
        $equipModel   = new Equipamento();
        $chamadoModel = new Chamado();
        $reservaModel = new Reserva();

        // Métricas usadas por cards e gráficos da tela inicial.
        $data = [
            'totalSalas'      => $salaModel->total(),
            'totalEquip'      => $equipModel->total(),
            'chamadosAbertos' => $chamadoModel->totalAbertos(),
            'totalReservas'   => $reservaModel->total(),
            'pendentes'       => $reservaModel->contarPorStatus('Pendente'),
            'abertas'         => $reservaModel->contarPorStatus('Aberto'),
            'canceladas'      => $reservaModel->contarPorStatus('Cancelado'),
            'topSalas'        => $reservaModel->topSalas(5),
        ];

        $this->render('dashboard/index', $data);
    }
}
