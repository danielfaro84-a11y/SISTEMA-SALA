<?php
require_once BASE_PATH . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Classe para envio de notificações por e-mail.
 */
class Notification {
    private static function getMailer(): PHPMailer {
        $mail = new PHPMailer(true);

        // Configurações SMTP (ajuste em .env)
        $mail->isSMTP();
        $mail->Host = env('SMTP_HOST', 'smtp.gmail.com');
        $mail->SMTPAuth = true;
        $mail->Username = env('SMTP_USER', '');
        $mail->Password = env('SMTP_PASS', '');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = (int) env('SMTP_PORT', 587);

        $mail->setFrom(env('SMTP_FROM', 'noreply@sistema.com'), 'Sistema de Salas');
        $mail->isHTML(true);

        return $mail;
    }

    /**
     * Envia e-mail de confirmação de reserva.
     */
    public static function reservaConfirmada(string $email, string $nomeUsuario, string $sala, string $inicio, string $fim): bool {
        try {
            $mail = self::getMailer();
            $mail->addAddress($email, $nomeUsuario);

            $mail->Subject = 'Reserva Confirmada - Sistema de Salas';
            $mail->Body = "
                <h2>Olá, {$nomeUsuario}!</h2>
                <p>Sua reserva foi confirmada com sucesso.</p>
                <ul>
                    <li><strong>Sala:</strong> {$sala}</li>
                    <li><strong>Início:</strong> {$inicio}</li>
                    <li><strong>Fim:</strong> {$fim}</li>
                </ul>
                <p>Se precisar cancelar, acesse o sistema.</p>
                <p>Atenciosamente,<br>Sistema de Salas</p>
            ";

            return $mail->send();
        } catch (Exception $e) {
            error_log('Erro ao enviar e-mail de reserva: ' . $mail->ErrorInfo);
            return false;
        }
    }

    /**
     * Envia lembrete de reserva (ex.: 1h antes).
     */
    public static function lembreteReserva(string $email, string $nomeUsuario, string $sala, string $inicio): bool {
        try {
            $mail = self::getMailer();
            $mail->addAddress($email, $nomeUsuario);

            $mail->Subject = 'Lembrete de Reserva - Sistema de Salas';
            $mail->Body = "
                <h2>Olá, {$nomeUsuario}!</h2>
                <p>Lembrete: Sua reserva começa em breve.</p>
                <ul>
                    <li><strong>Sala:</strong> {$sala}</li>
                    <li><strong>Início:</strong> {$inicio}</li>
                </ul>
                <p>Chegue pontualmente!</p>
                <p>Atenciosamente,<br>Sistema de Salas</p>
            ";

            return $mail->send();
        } catch (Exception $e) {
            error_log('Erro ao enviar lembrete: ' . $mail->ErrorInfo);
            return false;
        }
    }

    /**
     * Envia notificação de chamado aberto.
     */
    public static function chamadoAberto(string $email, string $categoria, string $descricao): bool {
        try {
            $mail = self::getMailer();
            $mail->addAddress($email);

            $mail->Subject = 'Novo Chamado Aberto - Sistema de Salas';
            $mail->Body = "
                <h2>Novo Chamado</h2>
                <p>Um chamado foi aberto no sistema.</p>
                <ul>
                    <li><strong>Categoria:</strong> {$categoria}</li>
                    <li><strong>Descrição:</strong> {$descricao}</li>
                </ul>
                <p>Acesse o painel para mais detalhes.</p>
                <p>Atenciosamente,<br>Sistema de Salas</p>
            ";

            return $mail->send();
        } catch (Exception $e) {
            error_log('Erro ao enviar notificação de chamado: ' . $mail->ErrorInfo);
            return false;
        }
    }
}