<?php
require_once(__DIR__ . '/../../config/path.php');
require_once(MIDDLEWARE_PATH . '/auth.php');
require_once(CONFIG_PATH . '/database.php');
$db=(new Database())->connect();

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: calendario.php');
    exit;
}

// identifica o usuario logado
$usuario_id = $_SESSION['id'] ?? null;
if(!$usuario_id){
    $_SESSION['error'] = 'Usuário não autenticado.';
    header('Location: calendario.php');
    exit;
}

$sala_id = intval($_POST['sala_id'] ?? 0);
$inicio = $_POST['inicio'] ?? '';
$fim = $_POST['fim'] ?? '';
$motivo = $_POST['motivo'] ?? '';

if(!$sala_id || !$inicio || !$fim){
    $_SESSION['error'] = 'Sala, data de início e fim são obrigatórios.';
    header("Location: ../reservas/solicitar.php");
    exit;
}

$dt_inicio = DateTime::createFromFormat('Y-m-d\TH:i', $inicio);
$dt_fim = DateTime::createFromFormat('Y-m-d\TH:i', $fim);
if(!$dt_inicio || !$dt_fim || $dt_inicio >= $dt_fim){
    $_SESSION['error'] = 'Período inválido.';
    header("Location: ../reservas/solicitar.php");
    exit;
}

$sala = $db->query("SELECT * FROM salas WHERE id=$sala_id")->fetch_assoc();
if(!$sala){
    $_SESSION['error'] = 'Sala inexistente.';
    header('Location: ../reservas/solicitar.php');
    exit;
}

if($sala['status'] !== 'Disponivel' || strtolower(trim($sala['ac_status'])) === 'manutencao' || !empty(trim($sala['manutencao']))){
    $_SESSION['error'] = 'Sala indisponível para reserva (status/ manutenção).';
    header("Location: ../reservas/solicitar.php");
    exit;
}

$inicio_str = $dt_inicio->format('Y-m-d H:i:s');
$fim_str = $dt_fim->format('Y-m-d H:i:s');

$stmt = $db->prepare("SELECT COUNT(*) t FROM reservas WHERE sala_id=? AND status!='Cancelado' AND data_inicio < ? AND data_fim > ?");
$stmt->bind_param('iss', $sala_id, $fim_str, $inicio_str);
$stmt->execute();
$countResult = $stmt->get_result();
if($countResult instanceof mysqli_result){
    $count = intval($countResult->fetch_assoc()['t'] ?? 0);
} else {
    $salaIdInt = (int)$sala_id;
    $inicioEsc = $db->real_escape_string($inicio_str);
    $fimEsc = $db->real_escape_string($fim_str);
    $resCount = $db->query("SELECT COUNT(*) t FROM reservas WHERE sala_id={$salaIdInt} AND status!='Cancelado' AND data_inicio < '{$fimEsc}' AND data_fim > '{$inicioEsc}'");
    $count = intval(($resCount && $resCount->fetch_assoc())['t'] ?? 0);
}
if($count > 0){
    $_SESSION['error'] = 'Este horário já está reservado.';
    header("Location: ../reservas/solicitar.php");
    exit;
}

$stmt = $db->prepare("INSERT INTO reservas (sala_id, usuario_id, data_inicio, data_fim, status, motivo) VALUES (?, ?, ?, ?, 'Pendente', ?)");
$stmt->bind_param('iisss', $sala_id, $usuario_id, $inicio_str, $fim_str, $motivo);
if($stmt->execute()){
    $_SESSION['success'] = 'Reserva solicitada com sucesso! Aguarde confirmação.';
    header("Location: ../reservas/solicitar.php");
    exit;
} else {
    $_SESSION['error'] = 'Erro ao criar reserva: ' . $db->error;
    header("Location: ../reservas/solicitar.php");
    exit;
}
?>
