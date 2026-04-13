<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Usuario.php';

/**
 * Controlador de telas administrativas de usuários.
 */
class UsuarioController extends Controller {
    /**
     * Lista usuários cadastrados (somente admin).
     */
    public function listar(): void {
        $this->requireAdmin();
        $model = new Usuario();
        $this->render('usuarios/listar', ['usuarios' => $model->listarTodos()]);
    }

    /**
     * Exibe formulário de criação de usuário (somente admin).
     */
    public function cadastroForm(): void {
        $this->requireAdmin();
        $this->render('usuarios/cadastro');
    }
}
