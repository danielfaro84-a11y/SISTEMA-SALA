<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Usuario.php';

class UsuarioController extends Controller {
    public function listar(): void {
        $this->requireAdmin();
        $model = new Usuario();
        $this->render('usuarios/listar', ['usuarios' => $model->listarTodos()]);
    }

    public function cadastroForm(): void {
        $this->requireAdmin();
        $this->render('usuarios/cadastro');
    }
}
