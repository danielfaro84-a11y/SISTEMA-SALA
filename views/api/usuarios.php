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
if(!$isAdmin){
    echo json_encode(['status'=>'erro','msg'=>'Acesso negado']);
    exit;
}

$db = (new Database())->connect();

if($_SERVER['REQUEST_METHOD'] === 'GET'){
    $res = $db->query("SELECT id, nome, email, nivel, status, DATE_FORMAT(data_criacao,'%Y-%m-%d') data_criacao FROM usuarios ORDER BY nome");
    $users = [];
    while($u=$res->fetch_assoc()) $users[]=$u;
    echo json_encode(['status'=>'ok','data'=>$users]);
    exit;
}

$acao = $_POST['acao'] ?? null;
if($acao === 'criar'){
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    $nivel = trim($_POST['nivel'] ?? 'usuario');
    $status = trim($_POST['status'] ?? 'Ativo');
    if(!$nome || !$email || !$senha){ echo json_encode(['status'=>'erro','msg'=>'Nome, email e senha são obrigatórios']); exit; }
    $passHash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT INTO usuarios (nome, email, senha, nivel, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('sssss', $nome, $email, $passHash, $nivel, $status);
    if($stmt->execute()) echo json_encode(['status'=>'ok','msg'=>'Usuário criado']);
    else echo json_encode(['status'=>'erro','msg'=>'Erro ao criar usuário']);
    exit;
}

if($acao === 'editar'){
    $id = intval($_POST['id'] ?? 0);
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    $nivel = trim($_POST['nivel'] ?? 'usuario');
    $status = trim($_POST['status'] ?? 'Ativo');
    if(!$id || !$nome || !$email){ echo json_encode(['status'=>'erro','msg'=>'ID, nome e email são obrigatórios']); exit; }
    if($senha){
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE usuarios SET nome=?, email=?, senha=?, nivel=?, status=? WHERE id=?");
        $stmt->bind_param('sssssi',$nome,$email,$hash,$nivel,$status,$id);
    } else {
        $stmt = $db->prepare("UPDATE usuarios SET nome=?, email=?, nivel=?, status=? WHERE id=?");
        $stmt->bind_param('ssssi',$nome,$email,$nivel,$status,$id);
    }
    if($stmt->execute()) echo json_encode(['status'=>'ok','msg'=>'Usuário atualizado']);
    else echo json_encode(['status'=>'erro','msg'=>'Erro ao atualizar usuário']);
    exit;
}

if($acao === 'deletar'){
    $id = intval($_POST['id'] ?? 0);
    if(!$id){ echo json_encode(['status'=>'erro','msg'=>'ID obrigatório']); exit; }
    $stmt = $db->prepare("DELETE FROM usuarios WHERE id=?");
    $stmt->bind_param('i',$id);
    if($stmt->execute()) echo json_encode(['status'=>'ok','msg'=>'Usuário removido']);
    else echo json_encode(['status'=>'erro','msg'=>'Erro ao remover usuário']);
    exit;
}

echo json_encode(['status'=>'erro','msg'=>'Ação inválida']);
