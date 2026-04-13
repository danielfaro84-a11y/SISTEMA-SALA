<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/core/AuditLogger.php';
require_once BASE_PATH . '/core/LoginSecurity.php';

/**
 * Controla o ciclo de autenticação (login/logout) da aplicação web.
 */
class AuthController extends Controller {
    /**
     * Exibe a tela de login para usuários não autenticados.
     */
    public function showLogin(): void {
        if (isset($_SESSION['usuario'])) {
            $this->redirect('dashboard');
        }
        // Login tem layout próprio, não usa header/footer padrão
        require_once BASE_PATH . '/views/auth/login.php';
    }

    /**
     * Processa credenciais do formulário e cria a sessão autenticada.
     */
    public function doLogin(): void {
        require_once BASE_PATH . '/app/Models/Usuario.php';

        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        $security = new LoginSecurity($this->db());

        if ($email !== '' && $security->isBlocked($email, $ip)) {
            $seconds = $security->secondsUntilUnlock($email, $ip);
            $erro = 'Muitas tentativas de login. Tente novamente em ' . max(1, (int) ceil($seconds / 60)) . ' minuto(s).';
            AuditLogger::log('login.blocked', ['email' => $email, 'ip' => $ip, 'seconds_until_unlock' => $seconds]);
            require_once BASE_PATH . '/views/auth/login.php';
            return;
        }

        if (!$email || !$senha) {
            $erro = 'Preencha e-mail e senha.';
            require_once BASE_PATH . '/views/auth/login.php';
            return;
        }

        $model = new Usuario();
        $user  = $model->encontrarPorEmail($email);

        if ($user && password_verify($senha, $user['senha'])) {
            // Regenera ID de sessão após autenticar para mitigar session fixation.
            session_regenerate_id(true);

            // Persistimos somente os dados mínimos de identidade/autorização.
            $_SESSION['usuario'] = $user['nome'];
            $_SESSION['id']      = $user['id'];
            $_SESSION['nivel']   = $user['nivel'];

            $security->registerSuccess($email, $ip);
            $security->clearFailures($email, $ip);
            AuditLogger::log('login.success', ['email' => $email, 'ip' => $ip, 'user_id' => $user['id']]);

            $this->redirect('dashboard');
        } else {
            $security->registerFailure($email, $ip);
            AuditLogger::log('login.failure', ['email' => $email, 'ip' => $ip]);
            $erro = 'E-mail ou senha inválidos.';
            require_once BASE_PATH . '/views/auth/login.php';
        }
    }

    /**
     * Encerra a sessão autenticada e redireciona para o login.
     */
    public function logout(): void {
        AuditLogger::log('logout', []);

        // Limpa variáveis da sessão atual.
        $_SESSION = [];

        // Invalida o cookie da sessão no navegador.
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'] ?? '/',
                $params['domain'] ?? '',
                (bool) ($params['secure'] ?? false),
                (bool) ($params['httponly'] ?? true)
            );
        }

        // Finalmente destrói o estado da sessão no servidor.
        session_destroy();

        header('Location: ' . BASE_URL . 'login');
        exit;
    }
}
