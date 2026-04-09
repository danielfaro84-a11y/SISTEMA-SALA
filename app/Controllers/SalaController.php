<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Sala.php';
require_once BASE_PATH . '/app/Models/Equipamento.php';

class SalaController extends Controller {
    public function listar(): void {
        $this->requireAuth();
        $model = new Sala();
        $this->render('salas/listar', ['salas_list' => $model->listarTodas()]);
    }

    public function cadastroForm(): void {
        $this->requireAdmin();
        $this->render('salas/cadastro');
    }

    public function detalhes(): void {
        $this->requireAuth();

        $id = isset($_GET['sala_id']) && is_numeric($_GET['sala_id']) ? intval($_GET['sala_id']) : 0;
        if (!$id) {
            $this->redirect('salas');
        }

        $salaModel = new Sala();
        $equipModel = new Equipamento();

        $sala = $salaModel->encontrarPorId($id);
        if (!$sala) {
            $this->redirect('salas');
        }

        $this->render('salas/detalhes', [
            'sala'        => $sala,
            'equipamentos' => $equipModel->listarPorSala($id),
        ]);
    }

    public function calendario(): void {
        $this->requireAuth();
        $model = new Sala();
        $this->render('salas/calendario', ['salas_arr' => $model->listarTodas()]);
    }
}
