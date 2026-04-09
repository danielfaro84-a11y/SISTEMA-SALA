<?php
require_once(__DIR__ . '/../config/path.php');
require_once(CONFIG_PATH . '/database.php');
session_start();

$db=(new Database())->connect();

if(isset($_POST['email'])){
    $stmt=$db->prepare("SELECT * FROM usuarios WHERE email=?");
    $stmt->bind_param("s",$_POST['email']);
    $stmt->execute();
    $user=$stmt->get_result()->fetch_assoc();

    if($user && password_verify($_POST['senha'],$user['senha'])){
        $_SESSION['usuario']=$user['nome'];
        $_SESSION['id']=$user['id'];
        header("Location: dashboard/index.php");
        exit;
    }else{
        $erro="Login inválido";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Sistema de Salas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-sm p-3" style="width: 100%; max-width: 420px;">
        <div class="card-body">
            <h4 class="card-title text-center mb-4">Acesso ao Sistema</h4>
            <?php if(isset($erro)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input id="email" name="email" type="email" class="form-control" required placeholder="seu@email.com">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="senha">Senha</label>
                    <input id="senha" name="senha" type="password" class="form-control" required placeholder="Senha">
                </div>
                <button type="submit" class="btn btn-primary w-100">Entrar</button>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
