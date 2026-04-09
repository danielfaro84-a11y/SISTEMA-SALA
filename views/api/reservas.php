<?php
require_once(__DIR__ . '/../../config/path.php');
require_once(CONFIG_PATH . '/database.php');

header('Content-Type: application/json');

session_start();
if(!isset($_SESSION['usuario']) || !isset($_SESSION['id'])){
    http_response_code(401);
    echo json_encode(['status' => 'erro', 'msg' => 'Não autenticado']);
    exit;
}

$usuario_id = intval($_SESSION['id']);
$nivel = strtolower(trim($_SESSION['nivel'] ?? 'usuario'));
$isAdmin = in_array($nivel, ['admin', 'administrador']);

$db = (new Database())->connect();

if($_SERVER['REQUEST_METHOD'] === 'GET'){
    $start = $_GET['start'] ?? date('Y-m-d');
    $end = $_GET['end'] ?? date('Y-m-d', strtotime('+1 month'));

    $max_end = date('Y-m-d', strtotime('+3 months'));
    if(strtotime($end) > strtotime($max_end)){
        $end = $max_end;
    }

    $events = [];
    $sql = "SELECT r.id, r.sala_id, s.nome_sala, r.data_inicio, r.data_fim, r.status, r.usuario_id, u.nome as usuario
            FROM reservas r
            JOIN salas s ON s.id = r.sala_id
            JOIN usuarios u ON u.id = r.usuario_id
            WHERE r.data_inicio >= ? AND r.data_fim <= ?";

    if(!$isAdmin){
        $sql .= " AND (r.status = 'Aberto' OR (r.usuario_id = ?))";
    } else {
        $sql .= " AND r.status != 'Cancelado'";
    }

    $sql .= " ORDER BY r.data_inicio";

    $stmt = $db->prepare($sql);
    if(!$isAdmin){
        $stmt->bind_param('ssi', $start, $end, $usuario_id);
    } else {
        $stmt->bind_param('ss', $start, $end);
    }
    $stmt->execute();
    $result = $stmt->get_result();

    if($result instanceof mysqli_result){
        while($row = $result->fetch_assoc()){
            $events[] = [
                'id' => (int)$row['id'],
                'title' => $row['nome_sala'].' - '.$row['usuario'].' ('.$row['status'].')',
                'start' => $row['data_inicio'],
                'end' => $row['data_fim'],
                'backgroundColor' => $row['status'] === 'Aberto' ? '#dc3545' : '#fd7e14',
                'borderColor' => '#dc3545',
                'textColor' => '#ffffff',
                'className' => 'reserva-confirmada',
                'extendedProps' => [
                    'usuario' => $row['usuario'],
                    'sala' => $row['nome_sala'],
                    'sala_id' => (int)$row['sala_id'],
                    'status' => $row['status'],
                    'tipo' => 'reserva',
                    'usuario_id' => (int)$row['usuario_id']
                ]
            ];
        }
    } else {
        $startEsc = $db->real_escape_string($start);
        $endEsc = $db->real_escape_string($end);
        $sqlFallback = "SELECT r.id, r.sala_id, s.nome_sala, r.data_inicio, r.data_fim, r.status, r.usuario_id, u.nome as usuario
                        FROM reservas r
                        JOIN salas s ON s.id = r.sala_id
                        JOIN usuarios u ON u.id = r.usuario_id
                        WHERE r.data_inicio >= '{$startEsc}' AND r.data_fim <= '{$endEsc}'";
        if(!$isAdmin){
            $sqlFallback .= " AND (r.status = 'Aberto' OR (r.usuario_id = " . (int)$usuario_id . "))";
        } else {
            $sqlFallback .= " AND r.status != 'Cancelado'";
        }
        $sqlFallback .= " ORDER BY r.data_inicio";
        $resFallback = $db->query($sqlFallback);
        while($resFallback && ($row = $resFallback->fetch_assoc())){
            $events[] = [
                'id' => (int)$row['id'],
                'title' => $row['nome_sala'].' - '.$row['usuario'].' ('.$row['status'].')',
                'start' => $row['data_inicio'],
                'end' => $row['data_fim'],
                'backgroundColor' => $row['status'] === 'Aberto' ? '#dc3545' : '#fd7e14',
                'borderColor' => '#dc3545',
                'textColor' => '#ffffff',
                'className' => 'reserva-confirmada',
                'extendedProps' => [
                    'usuario' => $row['usuario'],
                    'sala' => $row['nome_sala'],
                    'sala_id' => (int)$row['sala_id'],
                    'status' => $row['status'],
                    'tipo' => 'reserva',
                    'usuario_id' => (int)$row['usuario_id']
                ]
            ];
        }
    }

    echo json_encode($events);
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $acao = $_POST['acao'] ?? 'criar';
    $sala_id = intval($_POST['sala_id'] ?? 0);
    $inicio = trim($_POST['inicio'] ?? '');
    $fim = trim($_POST['fim'] ?? '');

    if($acao === 'criar'){
        if(!$sala_id || !$inicio || !$fim){
            echo json_encode(['status'=>'erro','msg'=>'Campos obrigatórios']);
            exit;
        }

        // valida sala
        $sala = $db->query("SELECT * FROM salas WHERE id={$sala_id}")->fetch_assoc();
        if(!$sala){ echo json_encode(['status'=>'erro','msg'=>'Sala não encontrada']); exit; }
        if($sala['status'] !== 'Disponivel'){ echo json_encode(['status'=>'erro','msg'=>'Sala indisponível']); exit; }

        // conflito
        $stmt = $db->prepare("SELECT COUNT(*) t FROM reservas WHERE sala_id=? AND status!='Cancelado' AND data_inicio < ? AND data_fim > ?");
        $stmt->bind_param('iss', $sala_id, $fim, $inicio);
        $stmt->execute();
        $countResult = $stmt->get_result();
        if($countResult instanceof mysqli_result){
            $count = intval($countResult->fetch_assoc()['t'] ?? 0);
        } else {
            $salaIdInt = (int)$sala_id;
            $inicioEsc = $db->real_escape_string($inicio);
            $fimEsc = $db->real_escape_string($fim);
            $resCount = $db->query("SELECT COUNT(*) t FROM reservas WHERE sala_id={$salaIdInt} AND status!='Cancelado' AND data_inicio < '{$fimEsc}' AND data_fim > '{$inicioEsc}'");
            $count = intval(($resCount && $resCount->fetch_assoc())['t'] ?? 0);
        }
        if($count > 0){ echo json_encode(['status'=>'erro','msg'=>'Horário já reservado']); exit; }

        $stmt = $db->prepare("INSERT INTO reservas (sala_id, usuario_id, data_inicio, data_fim, status) VALUES (?, ?, ?, ?, 'Pendente')");
        $stmt->bind_param('iiss', $sala_id, $usuario_id, $inicio, $fim);
        if($stmt->execute()){ 
            echo json_encode(['status'=>'ok','msg'=>'Reserva criada']); 
        } else { echo json_encode(['status'=>'erro','msg'=>'Erro ao criar reserva']); }
        exit;
    }

    if($acao === 'editar'){
        $reserva_id = intval($_POST['id'] ?? 0);
        if(!$reserva_id || !$inicio || !$fim){ echo json_encode(['status'=>'erro','msg'=>'Campos obrigatórios']); exit; }

        $stmt = $db->prepare("SELECT * FROM reservas WHERE id=? AND status!='Cancelado'");
        $stmt->bind_param('i', $reserva_id);
        $stmt->execute();
        $reservaResult = $stmt->get_result();
        if($reservaResult instanceof mysqli_result){
            $reserva = $reservaResult->fetch_assoc();
        } else {
            $reservaIdInt = (int)$reserva_id;
            $reservaQuery = $db->query("SELECT * FROM reservas WHERE id={$reservaIdInt} AND status!='Cancelado'");
            $reserva = $reservaQuery ? $reservaQuery->fetch_assoc() : null;
        }
        if(!$reserva){ echo json_encode(['status'=>'erro','msg'=>'Reserva não encontrada']); exit; }

        if(!$isAdmin && intval($reserva['usuario_id']) !== $usuario_id){ echo json_encode(['status'=>'erro','msg'=>'Permissão negada']); exit; }

        $stmt = $db->prepare("SELECT COUNT(*) t FROM reservas WHERE sala_id=? AND status!='Cancelado' AND data_inicio < ? AND data_fim > ? AND id!=?");
        $stmt->bind_param('issi', $reserva['sala_id'], $fim, $inicio, $reserva_id);
        $stmt->execute();
        $countResult = $stmt->get_result();
        if($countResult instanceof mysqli_result){
            $count = intval($countResult->fetch_assoc()['t'] ?? 0);
        } else {
            $salaIdInt = (int)$reserva['sala_id'];
            $reservaIdInt = (int)$reserva_id;
            $inicioEsc = $db->real_escape_string($inicio);
            $fimEsc = $db->real_escape_string($fim);
            $resCount = $db->query("SELECT COUNT(*) t FROM reservas WHERE sala_id={$salaIdInt} AND status!='Cancelado' AND data_inicio < '{$fimEsc}' AND data_fim > '{$inicioEsc}' AND id!={$reservaIdInt}");
            $count = intval(($resCount && $resCount->fetch_assoc())['t'] ?? 0);
        }
        if($count > 0){ echo json_encode(['status'=>'erro','msg'=>'Horário já reservado']); exit; }

        $stmt = $db->prepare("UPDATE reservas SET data_inicio=?, data_fim=? WHERE id=?");
        $stmt->bind_param('ssi', $inicio, $fim, $reserva_id);
        if($stmt->execute()){ echo json_encode(['status'=>'ok','msg'=>'Reserva atualizada']); } else { echo json_encode(['status'=>'erro','msg'=>'Erro ao atualizar']); }
        exit;
    }

    if($acao === 'deletar'){
        $reserva_id = intval($_POST['id'] ?? 0);
        if(!$reserva_id){ echo json_encode(['status'=>'erro','msg'=>'ID obrigatório']); exit; }

        $stmt = $db->prepare("SELECT * FROM reservas WHERE id=?");
        $stmt->bind_param('i', $reserva_id);
        $stmt->execute();
        $reservaResult = $stmt->get_result();
        if($reservaResult instanceof mysqli_result){
            $reserva = $reservaResult->fetch_assoc();
        } else {
            $reservaIdInt = (int)$reserva_id;
            $reservaQuery = $db->query("SELECT * FROM reservas WHERE id={$reservaIdInt}");
            $reserva = $reservaQuery ? $reservaQuery->fetch_assoc() : null;
        }
        if(!$reserva){ echo json_encode(['status'=>'erro','msg'=>'Reserva não encontrada']); exit; }

        if(!$isAdmin && intval($reserva['usuario_id']) !== $usuario_id){ echo json_encode(['status'=>'erro','msg'=>'Permissão negada']); exit; }

        $stmt = $db->prepare("UPDATE reservas SET status='Cancelado' WHERE id=?");
        $stmt->bind_param('i', $reserva_id);
        if($stmt->execute()){ echo json_encode(['status'=>'ok','msg'=>'Reserva cancelada']); } else { echo json_encode(['status'=>'erro','msg'=>'Erro ao cancelar']); }
        exit;
    }

    echo json_encode(['status'=>'erro','msg'=>'Ação inválida']);
    exit;
}

http_response_code(405);
echo json_encode(['status'=>'erro','msg'=>'Método não suportado']);
