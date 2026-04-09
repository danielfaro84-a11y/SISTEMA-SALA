<?php
require_once(__DIR__ . '/../../config/path.php');
require_once(CONFIG_PATH . '/database.php');

header('Content-Type: application/json');
session_start();
if(!isset($_SESSION['usuario'])){
    http_response_code(401);
    echo json_encode(['status'=>'erro','msg'=>'Não autenticado']);
    exit;
}

$nivel = strtolower(trim($_SESSION['nivel'] ?? 'usuario'));
$isAdmin = in_array($nivel, ['admin', 'administrador']);


$db = (new Database())->connect();

if($_SERVER['REQUEST_METHOD'] === 'GET'){
    $res = $db->query("SELECT * FROM salas ORDER BY nome_sala");
    $salas = [];
    while($s = $res->fetch_assoc()) $salas[] = $s;
    echo json_encode(['status'=>'ok','data'=>$salas]);
    exit;
}

$acao = $_POST['acao'] ?? null;
if(!$isAdmin && $acao !== 'criar'){
    http_response_code(403);
    echo json_encode(['status'=>'erro','msg'=>'Ação permitida apenas para administrador']);
    exit;
}

if($acao === 'criar'){
    $nome = trim($_POST['nome'] ?? '');
    $capacidade = intval($_POST['capacidade'] ?? 0);
    $bloco = trim($_POST['bloco'] ?? '');
    $status = trim($_POST['status'] ?? 'Disponivel');
    $ac_status = trim($_POST['ac_status'] ?? 'OK');
    $manutencao = trim($_POST['manutencao'] ?? '');

    if(!$nome || !$capacidade){
        echo json_encode(['status'=>'erro','msg'=>'Nome e capacidade são obrigatórios']);
        exit;
    }

    $stmt = $db->prepare("INSERT INTO salas (nome_sala, capacidade, bloco, status, ac_status, manutencao) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('sissss', $nome, $capacidade, $bloco, $status, $ac_status, $manutencao);
    if($stmt->execute()){
        echo json_encode(['status'=>'ok','msg'=>'Sala criada com sucesso']);
    } else {
        echo json_encode(['status'=>'erro','msg'=>'Erro ao criar sala']);
    }
    exit;
}

if($acao === 'editar'){
    $id = intval($_POST['id'] ?? 0);
    if(!$id){ echo json_encode(['status'=>'erro','msg'=>'ID obrigatório']); exit; }
    $nome = trim($_POST['nome'] ?? '');
    $capacidade = intval($_POST['capacidade'] ?? 0);
    $bloco = trim($_POST['bloco'] ?? '');
    $status = trim($_POST['status'] ?? 'Disponivel');
    $ac_status = trim($_POST['ac_status'] ?? 'OK');
    $manutencao = trim($_POST['manutencao'] ?? '');

    if(!$nome || !$capacidade){ echo json_encode(['status'=>'erro','msg'=>'Nome e capacidade são obrigatórios']); exit; }
    $stmt = $db->prepare("UPDATE salas SET nome_sala=?, capacidade=?, bloco=?, status=?, ac_status=?, manutencao=? WHERE id=?");
    $stmt->bind_param('sissssi', $nome, $capacidade, $bloco, $status, $ac_status, $manutencao, $id);
    if($stmt->execute()){
        echo json_encode(['status'=>'ok','msg'=>'Sala atualizada']);
    } else { echo json_encode(['status'=>'erro','msg'=>'Erro ao atualizar sala']); }
    exit;
}

if($acao === 'deletar'){
    $id = intval($_POST['id'] ?? 0);
    if(!$id){ echo json_encode(['status'=>'erro','msg'=>'ID obrigatório']); exit; }
    $stmt = $db->prepare("DELETE FROM salas WHERE id=?");
    $stmt->bind_param('i', $id);
    if($stmt->execute()){
        echo json_encode(['status'=>'ok','msg'=>'Sala removida']);
    } else { echo json_encode(['status'=>'erro','msg'=>'Erro ao remover sala']); }
    exit;
}

echo json_encode(['status'=>'erro','msg'=>'Ação inválida']);
