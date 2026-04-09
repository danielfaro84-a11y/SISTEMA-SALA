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
$isAdmin = in_array($nivel, ['admin','administrador']);
$usuario_id = intval($_SESSION['id']);
$db = (new Database())->connect();

if($_SERVER['REQUEST_METHOD'] === 'GET'){
    $sql = "SELECT c.*, e.nome as equipamento, s.nome_sala, u.nome as solicitante FROM chamados c LEFT JOIN equipamentos e ON e.id=c.equipamento_id LEFT JOIN salas s ON s.id=e.sala_id LEFT JOIN usuarios u ON u.id=c.usuario_id";
    $where = [];
    if(!$isAdmin){
        $where[] = "c.usuario_id={$usuario_id}";
    }
    if(isset($_GET['status'])){
        $status = $db->real_escape_string($_GET['status']);
        $where[] = "c.status='{$status}'";
    }
    if($where){ $sql .= ' WHERE ' . implode(' AND ', $where); }
    $sql .= ' ORDER BY c.data_abertura DESC';
    $res = $db->query($sql);
    $chamados = [];
    while($c=$res->fetch_assoc()) $chamados[]=$c;
    echo json_encode(['status'=>'ok','data'=>$chamados]);
    exit;
}

$acao = $_POST['acao'] ?? 'criar';
if($acao === 'criar'){
    $equipamento = intval($_POST['equipamento_id'] ?? 0);
    $descricao = trim($_POST['descricao'] ?? '');
    if(!$equipamento || !$descricao){ echo json_encode(['status'=>'erro','msg'=>'Equipamento e descrição são obrigatórios']); exit; }
    $stmt = $db->prepare("INSERT INTO chamados (equipamento_id, usuario_id, descricao, status, data_abertura) VALUES (?, ?, ?, 'Pendente', NOW())");
    $stmt->bind_param('iis', $equipamento, $usuario_id, $descricao);
    if($stmt->execute()) echo json_encode(['status'=>'ok','msg'=>'Chamado aberto']);
    else echo json_encode(['status'=>'erro','msg'=>'Erro ao abrir chamado']);
    exit;
}

if(!$isAdmin){ echo json_encode(['status'=>'erro','msg'=>'Aprovação somente admin']); exit; }

if($acao === 'atualizar'){
    $id = intval($_POST['id'] ?? 0);
    $status = trim($_POST['status'] ?? '');
    $comentario = trim($_POST['comentario'] ?? '');
    if(!$id || !$status){ echo json_encode(['status'=>'erro','msg'=>'ID e status obrigatórios']); exit; }
    $stmt = $db->prepare("UPDATE chamados SET status=?, descricao=CONCAT(descricao,'\n[Admin] ',?) WHERE id=?");
    $stmt->bind_param('ssi', $status, $comentario, $id);
    if($stmt->execute()) echo json_encode(['status'=>'ok','msg'=>'Chamado atualizado']);
    else echo json_encode(['status'=>'erro','msg'=>'Erro ao atualizar chamado']);
    exit;
}

if($acao === 'deletar'){
    $id = intval($_POST['id'] ?? 0);
    if(!$id){ echo json_encode(['status'=>'erro','msg'=>'ID obrigatório']); exit; }
    $stmt = $db->prepare("DELETE FROM chamados WHERE id=?");
    $stmt->bind_param('i',$id);
    if($stmt->execute()) echo json_encode(['status'=>'ok','msg'=>'Chamado removido']);
    else echo json_encode(['status'=>'erro','msg'=>'Erro ao remover']);
    exit;
}

echo json_encode(['status'=>'erro','msg'=>'Ação inválida']);
