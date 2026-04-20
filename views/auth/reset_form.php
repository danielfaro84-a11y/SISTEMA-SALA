<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redefinir Senha - Sistema de Salas</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="login-form">
            <h2>Redefinir Senha</h2>
            <p>Digite sua nova senha.</p>

            <?php if (isset($erro)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo BASE_URL; ?>password-reset/redefinir?token=<?php echo urlencode($token); ?>">
                <div class="form-group">
                    <label for="senha">Nova Senha:</label>
                    <input type="password" id="senha" name="senha" required minlength="8">
                    <small class="form-text">Mínimo 8 caracteres, incluindo maiúscula, minúscula, número e símbolo.</small>
                </div>

                <div class="form-group">
                    <label for="confirmacao">Confirmar Senha:</label>
                    <input type="password" id="confirmacao" name="confirmacao" required minlength="8">
                </div>

                <button type="submit" class="btn btn-primary">Redefinir Senha</button>
            </form>

            <div class="mt-3">
                <a href="<?php echo BASE_URL; ?>login">Voltar ao Login</a>
            </div>
        </div>
    </div>

    <script>
    // Validação de senha em tempo real
    document.getElementById('senha').addEventListener('input', function() {
        const senha = this.value;
        const confirmacao = document.getElementById('confirmacao');

        if (confirmacao.value && senha !== confirmacao.value) {
            confirmacao.setCustomValidity('As senhas não coincidem');
        } else {
            confirmacao.setCustomValidity('');
        }
    });

    document.getElementById('confirmacao').addEventListener('input', function() {
        const senha = document.getElementById('senha').value;
        const confirmacao = this.value;

        if (senha !== confirmacao) {
            this.setCustomValidity('As senhas não coincidem');
        } else {
            this.setCustomValidity('');
        }
    });
    </script>
</body>
</html>