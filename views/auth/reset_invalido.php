<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link Inválido - Sistema de Salas</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="login-form">
            <h2>Link Inválido ou Expirado</h2>
            <p>O link de redefinição de senha é inválido ou já expirou.</p>
            <p>Solicite um novo link de redefinição.</p>

            <div class="mt-3">
                <a href="<?php echo BASE_URL; ?>password-reset/solicitar" class="btn btn-primary">Solicitar Novo Link</a>
            </div>

            <div class="mt-3">
                <a href="<?php echo BASE_URL; ?>login">Voltar ao Login</a>
            </div>
        </div>
    </div>
</body>
</html>