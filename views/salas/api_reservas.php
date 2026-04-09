<?php
require_once(__DIR__ . '/../../config/path.php');
require_once(__DIR__ . '/../../config/cache.php');
require_once(CONFIG_PATH . '/database.php');

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] === 'GET'){
    $db = (new Database())->connect();

    $start = isset($_GET['start']) ? $_GET['start'] : date('Y-m-d');
    $end = isset($_GET['end']) ? $_GET['end'] : date('Y-m-d', strtotime('+1 month'));

    // Limitar o período para no máximo 3 meses para performance
    $max_end = date('Y-m-d', strtotime('+3 months'));
    if(strtotime($end) > strtotime($max_end)) {
        $end = $max_end;
    }

    $events = [];

    // Tentar cache primeiro
    $cache_key = "reservas_{$start}_{$end}";
    $cached_data = CalendarCache::get($cache_key);

    if ($cached_data !== false) {
        echo json_encode($cached_data);
        exit;
    }

    // Buscar reservas aprovadas de uma vez
    $sql = "SELECT r.id, r.sala_id, s.nome_sala, r.data_inicio, r.data_fim, u.nome as usuario
            FROM reservas r
            JOIN salas s ON s.id = r.sala_id
            JOIN usuarios u ON u.id = r.usuario_id
            WHERE r.data_inicio >= ? AND r.data_fim <= ? AND r.status = 'Aberto'
            ORDER BY r.data_inicio";

    $stmt = $db->prepare($sql);
    $stmt->bind_param('ss', $start, $end);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result instanceof mysqli_result){
        while($row = $result->fetch_assoc()){
            $events[] = [
                'id' => $row['id'],
                'title' => $row['nome_sala'] . ' - ' . $row['usuario'],
                'start' => $row['data_inicio'],
                'end' => $row['data_fim'],
                'backgroundColor' => '#dc3545',
                'borderColor' => '#dc3545',
                'textColor' => '#ffffff',
                'className' => 'reserva-confirmada',
                'extendedProps' => [
                    'usuario' => $row['usuario'],
                    'sala' => $row['nome_sala'],
                    'sala_id' => intval($row['sala_id']),
                    'status' => 'Aberto',
                    'tipo' => 'reserva'
                ]
            ];
        }
    } else {
        $startEsc = $db->real_escape_string($start);
        $endEsc = $db->real_escape_string($end);
        $resFallback = $db->query("SELECT r.id, r.sala_id, s.nome_sala, r.data_inicio, r.data_fim, u.nome as usuario
                                   FROM reservas r
                                   JOIN salas s ON s.id = r.sala_id
                                   JOIN usuarios u ON u.id = r.usuario_id
                                   WHERE r.data_inicio >= '{$startEsc}' AND r.data_fim <= '{$endEsc}' AND r.status = 'Aberto'
                                   ORDER BY r.data_inicio");
        while($resFallback && ($row = $resFallback->fetch_assoc())){
            $events[] = [
                'id' => $row['id'],
                'title' => $row['nome_sala'] . ' - ' . $row['usuario'],
                'start' => $row['data_inicio'],
                'end' => $row['data_fim'],
                'backgroundColor' => '#dc3545',
                'borderColor' => '#dc3545',
                'textColor' => '#ffffff',
                'className' => 'reserva-confirmada',
                'extendedProps' => [
                    'usuario' => $row['usuario'],
                    'sala' => $row['nome_sala'],
                    'sala_id' => intval($row['sala_id']),
                    'status' => 'Aberto',
                    'tipo' => 'reserva'
                ]
            ];
        }
    }

    // Buscar salas disponíveis (otimizado - apenas salas ativas)
    $salas_query = $db->query("
        SELECT id, nome_sala, status, ac_status, manutencao
        FROM salas
        WHERE status = 'Disponivel'
        ORDER BY nome_sala
    ");

    $salas_data = [];
    while($sala = $salas_query->fetch_assoc()){
        $salas_data[] = $sala;
    }

    // Processar disponibilidade de forma mais eficiente
    $current_date = strtotime($start);
    $end_date = strtotime($end);

    foreach($salas_data as $sala){
        $status = 'livre';
        $cor = '#28a745';

        if(strtolower(trim($sala['ac_status'])) === 'manutencao' || !empty(trim($sala['manutencao']))){
            $status = 'manutencao';
            $cor = '#ffc107';
        }

        // Processar apenas dias úteis (segunda a sexta)
        $temp_date = $current_date;
        while($temp_date <= $end_date){
            if(date('N', $temp_date) <= 5){ // segunda a sexta
                $data_str = date('Y-m-d', $temp_date);
                $data_inicio = $data_str . 'T08:00:00';
                $data_fim = $data_str . 'T18:00:00';

                $events[] = [
                    'id' => 'bg_' . $sala['id'] . '_' . $data_str,
                    'title' => $sala['nome_sala'] . ' - ' . ucfirst($status),
                    'start' => $data_inicio,
                    'end' => $data_fim,
                    'backgroundColor' => $cor,
                    'borderColor' => $cor,
                    'display' => 'background',
                    'className' => 'disponibilidade-' . $status,
                    'extendedProps' => [
                        'sala' => $sala['nome_sala'],
                        'status' => $status,
                        'tipo' => 'disponibilidade'
                    ]
                ];
            }
            $temp_date = strtotime('+1 day', $temp_date);
        }
    }

    // Cache os dados por 5 minutos
    CalendarCache::set($cache_key, $events);

    echo json_encode($events);
} elseif($_SERVER['REQUEST_METHOD'] === 'POST'){
    session_start();
    $usuario_id = $_SESSION['id'] ?? null;
    if(!$usuario_id) die(json_encode(['status'=>'erro', 'msg'=>'Não autenticado']));
    
    $sala_id = intval($_POST['sala_id'] ?? 0);
    $inicio = $_POST['inicio'] ?? '';
    $fim = $_POST['fim'] ?? '';
    
    $db = (new Database())->connect();
    
    $acao = $_POST['acao'] ?? 'criar';

    if($acao === 'criar' && (!$sala_id || !$inicio || !$fim)){
        die(json_encode(['status'=>'erro', 'msg'=>'Campos obrigatórios']));
    }

    if($acao === 'editar' && (!$inicio || !$fim)){
        die(json_encode(['status'=>'erro', 'msg'=>'Campos obrigatórios']));
    }


    if($acao === 'criar'){
        $sala = $db->query("SELECT * FROM salas WHERE id=$sala_id")->fetch_assoc();
        if(!$sala) die(json_encode(['status'=>'erro', 'msg'=>'Sala não encontrada']));
        if($sala['status'] !== 'Disponivel' || strtolower(trim($sala['ac_status'])) === 'manutencao' || !empty(trim($sala['manutencao']))){
            die(json_encode(['status'=>'erro', 'msg'=>'Sala indisponível']));
        }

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
        if($count > 0) die(json_encode(['status'=>'erro', 'msg'=>'Horário já reservado']));

        $stmt = $db->prepare("INSERT INTO reservas (sala_id, usuario_id, data_inicio, data_fim, status) VALUES (?, ?, ?, ?, 'Pendente')");
        $stmt->bind_param('iiss', $sala_id, $usuario_id, $inicio, $fim);
        if($stmt->execute()){
            CalendarCache::clear();
            die(json_encode(['status'=>'ok', 'msg'=>'Reserva criada com sucesso']));
        } else {
            die(json_encode(['status'=>'erro', 'msg'=>'Erro ao criar reserva']));
        }
    }

    if($acao === 'editar'){
        $reserva_id = intval($_POST['id'] ?? 0);
        if(!$reserva_id) die(json_encode(['status'=>'erro', 'msg'=>'ID de reserva é obrigatório']));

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
        if(!$reserva) die(json_encode(['status'=>'erro', 'msg'=>'Reserva não encontrada']));

        $sala_id = $sala_id ?: intval($reserva['sala_id']);

        $sala = $db->query("SELECT * FROM salas WHERE id={$sala_id}")->fetch_assoc();
        if(!$sala) die(json_encode(['status'=>'erro', 'msg'=>'Sala não encontrada']));
        if($sala['status'] !== 'Disponivel' || strtolower(trim($sala['ac_status'])) === 'manutencao' || !empty(trim($sala['manutencao']))){
            die(json_encode(['status'=>'erro', 'msg'=>'Sala indisponível']));
        }

        $stmt = $db->prepare("SELECT COUNT(*) t FROM reservas WHERE sala_id=? AND status!='Cancelado' AND data_inicio < ? AND data_fim > ? AND id!=?");
        $stmt->bind_param('issi', $sala_id, $fim, $inicio, $reserva_id);
        $stmt->execute();
        $countResult = $stmt->get_result();
        if($countResult instanceof mysqli_result){
            $count = intval($countResult->fetch_assoc()['t'] ?? 0);
        } else {
            $salaIdInt = (int)$sala_id;
            $reservaIdInt = (int)$reserva_id;
            $inicioEsc = $db->real_escape_string($inicio);
            $fimEsc = $db->real_escape_string($fim);
            $resCount = $db->query("SELECT COUNT(*) t FROM reservas WHERE sala_id={$salaIdInt} AND status!='Cancelado' AND data_inicio < '{$fimEsc}' AND data_fim > '{$inicioEsc}' AND id!={$reservaIdInt}");
            $count = intval(($resCount && $resCount->fetch_assoc())['t'] ?? 0);
        }
        if($count > 0) die(json_encode(['status'=>'erro', 'msg'=>'Horário já reservado']));

        $stmt = $db->prepare("UPDATE reservas SET data_inicio=?, data_fim=? WHERE id=?");
        $stmt->bind_param('ssi', $inicio, $fim, $reserva_id);
        if($stmt->execute()){
            CalendarCache::clear();
            die(json_encode(['status'=>'ok', 'msg'=>'Reserva atualizada com sucesso']));
        } else {
            die(json_encode(['status'=>'erro', 'msg'=>'Erro ao atualizar reserva']));
        }
    }

    if($acao === 'deletar'){
        $reserva_id = intval($_POST['id'] ?? 0);
        if(!$reserva_id) die(json_encode(['status'=>'erro', 'msg'=>'ID de reserva é obrigatório']));

        $stmt = $db->prepare("UPDATE reservas SET status='Cancelado' WHERE id=?");
        $stmt->bind_param('i', $reserva_id);
        if($stmt->execute()){
            CalendarCache::clear();
            die(json_encode(['status'=>'ok', 'msg'=>'Reserva removida com sucesso']));
        } else {
            die(json_encode(['status'=>'erro', 'msg'=>'Erro ao remover reserva']));
        }
    }

    die(json_encode(['status'=>'erro', 'msg'=>'Ação inválida']));
}
?>
