<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Equipamento.php';
require_once BASE_PATH . '/app/Models/Sala.php';

/**
 * Controlador de páginas do cadastro e listagem de equipamentos.
 */
class EquipamentoController extends Controller {
    /**
     * Lista equipamentos para usuários autenticados.
     */
    public function listar(): void {
        $this->requireAuth();
        $model = new Equipamento();
        $this->render('equipamentos/listar', ['equipamentos_list' => $model->listarTodos()]);
    }

    /**
     * Exibe formulário de cadastro (restrito a administrador).
     */
    public function cadastroForm(): void {
        $this->requireAdmin();
        $model = new Sala();
        $this->render('equipamentos/cadastro', ['salas' => $model->listarTodas()]);
    }
}
