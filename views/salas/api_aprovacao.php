<?php
require_once(__DIR__ . '/../../config/path.php');
require_once(__DIR__ . '/../../config/cache.php');
require_once(CONFIG_PATH . '/database.php');

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    session_start();
    $usuario_id = $_SESSION['id'] ?? null;
    if(!$usuario_id) die(json_encode(['status'=>'erro', 'msg'=>'Não autenticado']));

    $acao = $_POST['acao'] ?? '';
    $id = intval($_POST['id'] ?? 0);
    $motivo = $_POST['motivo'] ?? '';

    if(!$id || !in_array($acao, ['aprovar', 'rejeitar'])){
        die(json_encode(['status'=>'erro', 'msg'=>'Parâmetros inválidos']));
    }

    $db = (new Database())->connect();

    // Verificar se a reserva existe e está pendente
    $reserva = $db->query("SELECT * FROM reservas WHERE id=$id AND status='Pendente'")->fetch_assoc();
    if(!$reserva){
        die(json_encode(['status'=>'erro', 'msg'=>'Reserva não encontrada ou já processada']));
    }

    if($acao === 'aprovar'){
        // Verificar novamente a disponibilidade antes de aprovar
        $sala = $db->query("SELECT * FROM salas WHERE id={$reserva['sala_id']}")->fetch_assoc();

        if($sala['status'] !== 'Disponivel'){
            die(json_encode(['status'=>'erro', 'msg'=>'Sala não está mais disponível']));
        }

        if(strtolower(trim($sala['ac_status'])) === 'manutencao' || !empty(trim($sala['manutencao']))){
            die(json_encode(['status'=>'erro', 'msg'=>'Sala está em manutenção']));
        }

        // Verificar conflitos de horário
        $stmt = $db->prepare("
            SELECT COUNT(*) as conflitos
            FROM reservas
            WHERE sala_id = ? AND status = 'Confirmado'
            AND data_inicio < ? AND data_fim > ?
            AND id != ?
        ");
        $stmt->bind_param('issi', $reserva['sala_id'], $reserva['data_fim'], $reserva['data_inicio'], $id);
        $stmt->execute();
        $conflitoResult = $stmt->get_result();
        if($conflitoResult instanceof mysqli_result){
            $conflito = intval($conflitoResult->fetch_assoc()['conflitos'] ?? 0);
        } else {
            $salaIdInt = (int)$reserva['sala_id'];
            $idInt = (int)$id;
            $inicioEsc = $db->real_escape_string($reserva['data_inicio']);
            $fimEsc = $db->real_escape_string($reserva['data_fim']);
            $resConflito = $db->query("SELECT COUNT(*) as conflitos FROM reservas WHERE sala_id = {$salaIdInt} AND status = 'Confirmado' AND data_inicio < '{$fimEsc}' AND data_fim > '{$inicioEsc}' AND id != {$idInt}");
            $conflito = intval(($resConflito && $resConflito->fetch_assoc())['conflitos'] ?? 0);
        }

        if($conflito > 0){
            die(json_encode(['status'=>'erro', 'msg'=>'Conflito de horário detectado']));
        }

        // Aprovar a reserva
        $db->query("UPDATE reservas SET status='Confirmado' WHERE id=$id");
        CalendarCache::clear(); // Limpar cache após aprovação
        die(json_encode(['status'=>'ok', 'msg'=>'Reserva aprovada com sucesso']));

    } elseif($acao === 'rejeitar'){
        // Rejeitar a reserva
        $db->query("UPDATE reservas SET status='Rejeitado' WHERE id=$id");
        CalendarCache::clear(); // Limpar cache após rejeição

        // Opcional: registrar o motivo da rejeição (poderíamos adicionar uma coluna para isso)
        die(json_encode(['status'=>'ok', 'msg'=>'Reserva rejeitada']));
    }
}
?>