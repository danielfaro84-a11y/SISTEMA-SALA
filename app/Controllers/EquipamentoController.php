<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Equipamento.php';
require_once BASE_PATH . '/app/Models/Sala.php';

class EquipamentoController extends Controller {
    public function listar(): void {
        $this->requireAuth();
        $model = new Equipamento();
        $this->render('equipamentos/listar', ['equipamentos_list' => $model->listarTodos()]);
    }

    public function cadastroForm(): void {
        $this->requireAdmin();
        $model = new Sala();
        $this->render('equipamentos/cadastro', ['salas' => $model->listarTodas()]);
    }
}
