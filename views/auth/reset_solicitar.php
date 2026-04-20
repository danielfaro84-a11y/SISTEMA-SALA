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
            <p>Digite seu e-mail para receber instruções de redefinição de senha.</p>

            <form id="resetForm" method="POST" action="<?php echo BASE_URL; ?>password-reset/solicitar">
                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <button type="submit" class="btn btn-primary">Enviar Instruções</button>
            </form>

            <div class="mt-3">
                <a href="<?php echo BASE_URL; ?>login">Voltar ao Login</a>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('resetForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;

        submitBtn.textContent = 'Enviando...';
        submitBtn.disabled = true;

        fetch(this.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'ok') {
                mostrarAlerta(data.msg, 'success');
                window.location.href = '<?php echo BASE_URL; ?>login';
            } else {
                mostrarAlerta('Erro: ' + data.msg, 'danger');
            }
        })
        .catch(error => {
            mostrarAlerta('Erro ao processar solicitação', 'danger');
            console.error(error);
        })
        .finally(() => {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        });
    });
    </script>
</body>
</html>