<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Sala.php';
require_once BASE_PATH . '/app/Models/Equipamento.php';

/**
 * Controlador de páginas do módulo de salas.
 */
class SalaController extends Controller {
    /**
     * Lista salas cadastradas para usuários autenticados.
     */
    public function listar(): void {
        $this->requireAuth();
        $model = new Sala();
        $this->render('salas/listar', ['salas_list' => $model->listarTodas()]);
    }

    /**
     * Exibe formulário de cadastro de sala (admin).
     */
    public function cadastroForm(): void {
        $this->requireAdmin();
        $this->render('salas/cadastro');
    }

    /**
     * Exibe detalhes de uma sala e seus equipamentos vinculados.
     */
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

    /**
     * Exibe calendário operacional de reservas por sala.
     */
    public function calendario(): void {
        $this->requireAuth();
        $model = new Sala();
        $this->render('salas/calendario', ['salas_arr' => $model->listarTodas()]);
    }
}
