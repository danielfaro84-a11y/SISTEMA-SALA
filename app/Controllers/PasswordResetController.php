<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Usuario.php';
require_once BASE_PATH . '/app/Models/PasswordReset.php';
require_once BASE_PATH . '/core/InputValidator.php';

/**
 * Controlador para funcionalidades de reset de senha
 */
class PasswordResetController extends Controller {

    public function solicitarReset(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require_once BASE_PATH . '/views/auth/reset_solicitar.php';
            return;
        }

        $email = trim($_POST['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->json(['status' => 'error', 'msg' => 'E-mail inválido'], 400);
            return;
        }

        $usuarioModel = new Usuario();
        $usuario = $usuarioModel->encontrarPorEmail($email);

        if (!$usuario) {
            // Não revelar se o e-mail existe ou não por segurança
            $this->json(['status' => 'ok', 'msg' => 'Se o e-mail estiver cadastrado, você receberá instruções em breve.']);
            return;
        }

        $resetModel = new PasswordReset();
        $token = $resetModel->criarToken($usuario['id']);

        // Enviar e-mail com link de reset
        $this->enviarEmailReset($email, $usuario['nome'], $token);

        $this->json(['status' => 'ok', 'msg' => 'Se o e-mail estiver cadastrado, você receberá instruções em breve.']);
    }

    public function redefinirSenha(): void {
        $token = $_GET['token'] ?? '';

        if (empty($token)) {
            $this->view('auth/reset_invalido');
            return;
        }

        $resetModel = new PasswordReset();
        $usuario_id = $resetModel->validarToken($token);

        if (!$usuario_id) {
            require_once BASE_PATH . '/views/auth/reset_invalido.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require_once BASE_PATH . '/views/auth/reset_form.php';
            return;
        }

        $senha = $_POST['senha'] ?? '';
        $confirmacao = $_POST['confirmacao'] ?? '';

        if ($senha !== $confirmacao) {
            require_once BASE_PATH . '/views/auth/reset_form.php';
            return;
        }

        $reason = null;
        if (!InputValidator::strongPassword($senha, $reason)) {
            require_once BASE_PATH . '/views/auth/reset_form.php';
            return;
        }

        // Atualizar senha do usuário
        $usuarioModel = new Usuario();
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $this->db()->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
        $stmt->bind_param('si', $hash, $usuario_id);
        $stmt->execute();

        // Marcar token como usado
        $resetModel->usarToken($token);

        require_once BASE_PATH . '/views/auth/reset_sucesso.php';
    }

    private function enviarEmailReset(string $email, string $nome, string $token): void {
        $resetUrl = BASE_URL . "/password-reset/redefinir?token=" . urlencode($token);

        $assunto = 'Redefinição de Senha - Sistema de Salas';
        $mensagem = "
        Olá {$nome},

        Você solicitou a redefinição de senha do Sistema de Reservas de Salas.

        Para redefinir sua senha, clique no link abaixo:
        {$resetUrl}

        Este link é válido por 1 hora.

        Se você não solicitou esta redefinição, ignore este e-mail.

        Atenciosamente,
        Sistema de Reservas de Salas
        ";

        // Usar PHPMailer se disponível, senão mail()
        if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            require_once BASE_PATH . '/core/Notification.php';
            // Notification::enviarEmail($email, $assunto, $mensagem);
        } else {
            $headers = 'From: noreply@sistema-salas.com' . "\r\n" .
                      'Reply-To: noreply@sistema-salas.com' . "\r\n" .
                      'X-Mailer: PHP/' . phpversion();

            mail($email, $assunto, $mensagem, $headers);
        }
    }
}