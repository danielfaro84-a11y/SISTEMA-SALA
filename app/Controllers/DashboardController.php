<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Sala.php';
require_once BASE_PATH . '/app/Models/Equipamento.php';
require_once BASE_PATH . '/app/Models/Chamado.php';
require_once BASE_PATH . '/app/Models/Reserva.php';

class DashboardController extends Controller {
    public function index(): void {
        $this->requireAuth();

        $salaModel    = new Sala();
        $equipModel   = new Equipamento();
        $chamadoModel = new Chamado();
        $reservaModel = new Reserva();

        $data = [
            'totalSalas'      => $salaModel->total(),
            'totalEquip'      => $equipModel->total(),
            'chamadosAbertos' => $chamadoModel->totalAbertos(),
            'totalReservas'   => $reservaModel->total(),
            'pendentes'       => $reservaModel->contarPorStatus('Pendente'),
            'abertas'         => $reservaModel->contarPorStatus('Aberto'),
            'canceladas'      => $reservaModel->contarPorStatus('Cancelado'),
            'topSalas'        => $reservaModel->topSalas(5),
            'reservasPorSala' => $reservaModel->reservasPorSala(),
            'estatisticasMensais' => $reservaModel->estatisticasMensais(),
        ];

        $this->render('dashboard/index', $data);
    }
}
