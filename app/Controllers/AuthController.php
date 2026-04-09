<?php
require_once BASE_PATH . '/core/Controller.php';

class AuthController extends Controller {
    public function showLogin(): void {
        if (isset($_SESSION['usuario'])) {
            $this->redirect('dashboard');
        }
        // Login tem layout próprio, não usa header/footer padrão
        require_once BASE_PATH . '/views/auth/login.php';
    }

    public function doLogin(): void {
        require_once BASE_PATH . '/app/Models/Usuario.php';

        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if (!$email || !$senha) {
            $erro = 'Preencha e-mail e senha.';
            require_once BASE_PATH . '/views/auth/login.php';
            return;
        }

        $model = new Usuario();
        $user  = $model->encontrarPorEmail($email);

        if ($user && password_verify($senha, $user['senha'])) {
            $_SESSION['usuario'] = $user['nome'];
            $_SESSION['id']      = $user['id'];
            $_SESSION['nivel']   = $user['nivel'];
            $this->redirect('dashboard');
        } else {
            $erro = 'E-mail ou senha inválidos.';
            require_once BASE_PATH . '/views/auth/login.php';
        }
    }

    public function logout(): void {
        session_destroy();
        header('Location: ' . BASE_URL . 'login');
        exit;
    }
}
