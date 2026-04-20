<?php
/**
 * Script para enviar lembretes de reservas (ex.: 1h antes).
 * Execute via cron: php lembrete_reservas.php
 */

require_once __DIR__ . '/../config/path.php';
require_once BASE_PATH . '/config/bootstrap.php';
require_once BASE_PATH . '/core/Notification.php';
require_once BASE_PATH . '/app/Models/Reserva.php';

$db = (new Database())->connect();
$model = new Reserva();

// Buscar reservas que começam em 1 hora
$agora = date('Y-m-d H:i:s');
$futura = date('Y-m-d H:i:s', strtotime('+1 hour'));

$stmt = $db->prepare("
    SELECT r.*, u.nome, u.email, s.nome_sala
    FROM reservas r
    JOIN usuarios u ON u.id = r.usuario_id
    JOIN salas s ON s.id = r.sala_id
    WHERE r.data_inicio BETWEEN ? AND ?
    AND r.status = 'Confirmado'
");
$stmt->bind_param('ss', $agora, $futura);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    Notification::lembreteReserva(
        $row['email'],
        $row['nome'],
        $row['nome_sala'],
        date('d/m/Y H:i', strtotime($row['data_inicio']))
    );
    echo "Lembrete enviado para {$row['email']}\n";
}

echo "Lembretes processados.\n";