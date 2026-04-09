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
    $res = $db->query("SELECT e.*, s.nome_sala FROM equipamentos e LEFT JOIN salas s ON s.id=e.sala_id ORDER BY e.nome");
    $equipamentos = [];
    while($e = $res->fetch_assoc()) $equipamentos[] = $e;
    echo json_encode(['status'=>'ok','data'=>$equipamentos]);
    exit;
}

$acao = $_POST['acao'] ?? null;
if(!$isAdmin){ echo json_encode(['status'=>'erro','msg'=>'Ação permitida apenas para administrador']); exit; }

if($acao === 'criar'){
    $nome = trim($_POST['nome'] ?? '');
    $tipo = trim($_POST['tipo'] ?? '');
    $sala_id = intval($_POST['sala_id'] ?? 0);
    $status = trim($_POST['status'] ?? 'Disponivel');
    $marca = trim($_POST['marca'] ?? '');
    $modelo = trim($_POST['modelo'] ?? '');
    $numero_serie = trim($_POST['numero_serie'] ?? '');
    $numero_patrimonio = trim($_POST['numero_patrimonio'] ?? '');
    $polegadasInput = trim($_POST['polegadas'] ?? '');
    $polegadas = $polegadasInput === '' ? null : intval($polegadasInput);
    $voltagem = trim($_POST['voltagem'] ?? '');
    $btusInput = trim($_POST['btus'] ?? '');
    $btus = $btusInput === '' ? null : intval($btusInput);
    if(!$nome || !$tipo){ echo json_encode(['status'=>'erro','msg'=>'Nome e tipo são obrigatórios']); exit; }
    if($polegadas !== null && $polegadas <= 0){ echo json_encode(['status'=>'erro','msg'=>'Polegadas deve ser maior que zero']); exit; }
    if($btus !== null && $btus <= 0){ echo json_encode(['status'=>'erro','msg'=>'BTUs deve ser maior que zero']); exit; }
    $stmt = $db->prepare("INSERT INTO equipamentos (nome, tipo, sala_id, status, marca, modelo, numero_serie, numero_patrimonio, polegadas, voltagem, btus) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('ssisssssisi', $nome, $tipo, $sala_id, $status, $marca, $modelo, $numero_serie, $numero_patrimonio, $polegadas, $voltagem, $btus);
    if($stmt->execute()) echo json_encode(['status'=>'ok','msg'=>'Equipamento criado']);
    else echo json_encode(['status'=>'erro','msg'=>'Erro ao criar equipamento']);
    exit;
}

if($acao === 'editar'){
    $id = intval($_POST['id'] ?? 0);
    if(!$id){ echo json_encode(['status'=>'erro','msg'=>'ID obrigatório']); exit; }
    $nome = trim($_POST['nome'] ?? '');
    $tipo = trim($_POST['tipo'] ?? '');
    $sala_id = intval($_POST['sala_id'] ?? 0);
    $status = trim($_POST['status'] ?? 'Disponivel');
    $marca = trim($_POST['marca'] ?? '');
    $modelo = trim($_POST['modelo'] ?? '');
    $numero_serie = trim($_POST['numero_serie'] ?? '');
    $numero_patrimonio = trim($_POST['numero_patrimonio'] ?? '');
    $polegadasInput = trim($_POST['polegadas'] ?? '');
    $polegadas = $polegadasInput === '' ? null : intval($polegadasInput);
    $voltagem = trim($_POST['voltagem'] ?? '');
    $btusInput = trim($_POST['btus'] ?? '');
    $btus = $btusInput === '' ? null : intval($btusInput);
    if(!$nome || !$tipo){ echo json_encode(['status'=>'erro','msg'=>'Nome e tipo são obrigatórios']); exit; }
    if($polegadas !== null && $polegadas <= 0){ echo json_encode(['status'=>'erro','msg'=>'Polegadas deve ser maior que zero']); exit; }
    if($btus !== null && $btus <= 0){ echo json_encode(['status'=>'erro','msg'=>'BTUs deve ser maior que zero']); exit; }
    $stmt = $db->prepare("UPDATE equipamentos SET nome=?, tipo=?, sala_id=?, status=?, marca=?, modelo=?, numero_serie=?, numero_patrimonio=?, polegadas=?, voltagem=?, btus=? WHERE id=?");
    $stmt->bind_param('ssisssssisii', $nome, $tipo, $sala_id, $status, $marca, $modelo, $numero_serie, $numero_patrimonio, $polegadas, $voltagem, $btus, $id);
    if($stmt->execute()) echo json_encode(['status'=>'ok','msg'=>'Equipamento atualizado']);
    else echo json_encode(['status'=>'erro','msg'=>'Erro ao atualizar equipamento']);
    exit;
}

if($acao === 'deletar'){
    $id = intval($_POST['id'] ?? 0);
    if(!$id){ echo json_encode(['status'=>'erro','msg'=>'ID obrigatório']); exit; }
    $stmt = $db->prepare("DELETE FROM equipamentos WHERE id=?");
    $stmt->bind_param('i', $id);
    if($stmt->execute()) echo json_encode(['status'=>'ok','msg'=>'Equipamento removido']);
    else echo json_encode(['status'=>'erro','msg'=>'Erro ao remover equipamento']);
    exit;
}

echo json_encode(['status'=>'erro','msg'=>'Ação inválida']);
