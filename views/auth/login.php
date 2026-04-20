<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login — Sistema de Salas</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root {
      --brand-red: #e4032e;
      --brand-yellow: #ffd500;
      --brand-blue: #1f3464;
      --brand-black: #000000;
      --surface-soft: #fffdf4;
      --surface-muted: #eef2f8;
      --border-soft: #d8deea;
      --text-main: #181818;
      --text-muted: #5d6779;
    }

    * { box-sizing: border-box; }

    body {
      min-height: 100vh;
      margin: 0;
      padding: 1.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      background:
        radial-gradient(circle at top left, rgba(255, 213, 0, .28) 0%, transparent 24%),
        radial-gradient(circle at bottom right, rgba(228, 3, 46, .18) 0%, transparent 28%),
        linear-gradient(135deg, var(--brand-black) 0%, var(--brand-blue) 52%, #314c87 100%);
      font-family: 'Montserrat', system-ui, sans-serif;
    }

    .login-container {
      width: 100%;
      max-width: 1020px;
      animation: fadeIn .5s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(.98); }
      to   { opacity: 1; transform: scale(1); }
    }

    .login-card {
      background: #fff;
      border-radius: 24px;
      border: 1px solid rgba(255,255,255,.14);
      box-shadow: 0 24px 60px rgba(0,0,0,.34), 0 0 0 1px rgba(255,255,255,.1) inset;
      overflow: hidden;
    }

    .login-content {
      display: grid;
      grid-template-columns: 1fr 1fr;
      min-height: 500px;
    }

    .login-form-side {
      padding: 3.5rem 3rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: linear-gradient(180deg, #ffffff 0%, var(--surface-soft) 100%);
      border-right: 1px solid rgba(31, 52, 100, 0.10);
    }

    .login-visual-side {
      background:
        linear-gradient(160deg, rgba(255, 213, 0, .94) 0%, #ffe889 38%, #fff7ce 100%);
      padding: 3rem 2.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }

    .login-visual-side::before {
      content: '';
      position: absolute;
      width: 300px;
      height: 300px;
      background: radial-gradient(circle, rgba(31, 52, 100, .16) 0%, transparent 70%);
      border-radius: 50%;
      top: -50px;
      right: -50px;
    }

    .login-visual-side::after {
      content: '';
      position: absolute;
      width: 250px;
      height: 250px;
      background: radial-gradient(circle, rgba(228, 3, 46, .12) 0%, transparent 70%);
      border-radius: 50%;
      bottom: -75px;
      left: -50px;
    }

    .logo-container {
      position: relative;
      z-index: 2;
      text-align: center;
    }

    .logo-container img {
      max-width: 300px;
      width: 100%;
      height: auto;
      filter: drop-shadow(0 16px 24px rgba(31, 52, 100, .18));
      transition: transform .3s ease;
    }

    .logo-container img:hover {
      transform: scale(1.05) translateY(-5px);
    }

    .login-title {
      font-size: 1.5rem;
      font-weight: 800;
      color: var(--brand-blue);
      margin-bottom: 0.5rem;
    }

    .login-subtitle {
      font-size: .9rem;
      color: var(--text-muted);
      margin-bottom: 2rem;
    }

    .form-group {
      margin-bottom: 1.25rem;
    }

    .form-label {
      font-weight: 700;
      font-size: .8rem;
      color: var(--brand-black);
      text-transform: uppercase;
      letter-spacing: .6px;
      margin-bottom: .5rem;
      display: block;
    }

    .input-rounded {
      width: 100%;
      padding: .75rem 1rem;
      border: 2px solid var(--border-soft);
      border-radius: 12px;
      font-size: .95rem;
      transition: all .2s ease;
      font-family: inherit;
    }

    .input-rounded:focus {
      outline: none;
      border-color: var(--brand-blue);
      box-shadow: 0 0 0 4px rgba(31, 52, 100, .12);
    }

    .form-check {
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: .5rem;
    }

    .form-check-input {
      width: 18px;
      height: 18px;
      margin: 0;
      cursor: pointer;
      accent-color: var(--brand-red);
    }

    .form-check-label {
      font-size: .85rem;
      color: var(--text-muted);
      cursor: pointer;
      margin: 0;
    }

    .login-footer-text {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      gap: 1rem;
      font-size: .85rem;
    }

    .login-footer-text a {
      color: var(--brand-red);
      text-decoration: none;
      font-weight: 600;
      transition: opacity .2s;
    }

    .login-footer-text a:hover {
      opacity: .8;
    }

    .btn-submit {
      width: 100%;
      padding: .85rem;
      background: linear-gradient(135deg, var(--brand-red), #b20826);
      color: #fff;
      border: none;
      border-radius: 12px;
      font-weight: 800;
      font-size: .9rem;
      letter-spacing: .8px;
      cursor: pointer;
      transition: all .2s ease;
      text-shadow: 0 1px 2px rgba(0,0,0,.1);
    }

    .btn-submit:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 28px rgba(228, 3, 46, .28);
    }

    .btn-submit:active {
      transform: translateY(0);
    }

    .btn-submit:disabled {
      opacity: .7;
      cursor: not-allowed;
    }

    .alert-danger {
      background: rgba(228, 3, 46, .08);
      border: 1.5px solid var(--brand-red);
      color: #921127;
      border-radius: 12px;
      font-size: .9rem;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: .75rem;
      padding: .9rem 1rem;
    }

    @media (max-width: 768px) {
      .login-content {
        grid-template-columns: 1fr;
        min-height: auto;
      }

      .login-form-side {
        padding: 2.5rem 1.5rem;
        border-right: none;
        border-bottom: 1px solid rgba(31, 52, 100, 0.10);
      }

      .login-visual-side {
        padding: 2rem 1.5rem;
        min-height: 300px;
      }

      .login-title {
        font-size: 1.2rem;
      }

      .logo-container img {
        max-width: 190px;
      }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-card">
      <div class="login-content">

        <!-- Lado esquerdo: Formulário -->
        <div class="login-form-side">
          <p class="login-title">User Login</p>
          <p class="login-subtitle">Acesse sua conta</p>

          <?php if (!empty($erro)): ?>
            <div class="alert-danger" role="alert">
              <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.1rem;"></i>
              <?php echo htmlspecialchars($erro); ?>
            </div>
          <?php endif; ?>

          <form method="POST" action="<?php echo BASE_URL; ?>login">
            <!-- E-mail -->
            <div class="form-group">
              <label class="form-label" for="email">E-mail</label>
              <input
                id="email"
                name="email"
                type="email"
                class="input-rounded"
                placeholder="seu@email.com"
                required
                autocomplete="email"
                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>

            <!-- Senha -->
            <div class="form-group">
              <label class="form-label" for="senha">Senha</label>
              <input
                id="senha"
                name="senha"
                type="password"
                class="input-rounded"
                placeholder="••••••••"
                required
                autocomplete="current-password">
            </div>

            <?php if (!empty($_SESSION['login_captcha_question'])): ?>
            <div class="form-group">
              <label class="form-label" for="captcha_answer">Verificacao</label>
              <input
                id="captcha_answer"
                name="captcha_answer"
                type="text"
                class="input-rounded"
                placeholder="<?php echo htmlspecialchars($_SESSION['login_captcha_question']); ?>"
                required
                autocomplete="off">
            </div>
            <?php endif; ?>

            <!-- Remember + Forgot -->
            <div class="login-footer-text">
              <label class="form-check">
                <input class="form-check-input" type="checkbox" name="remember">
                <span class="form-check-label">Lembrar</span>
              </label>
              <a href="#" onclick="mostrarAlerta('Contate o administrador para recuperar sua senha.', 'info'); return false;">Esqueceu a senha?</a>
            </div>

            <button type="submit" class="btn-submit" id="btnEntrar">ENTRAR</button>
          </form>
        </div>

        <!-- Lado direito: Visual com logo -->
        <div class="login-visual-side">
          <div class="logo-container">
            <img
              src="<?php echo BASE_URL; ?>assets/img/uninassau-logo.png"
              alt="UNINASSAU"
              onerror="this.parentElement.style.opacity='0.6'; this.style.display='block';">
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.querySelector('form').addEventListener('submit', function () {
      const btn = document.getElementById('btnEntrar');
      btn.disabled = true;
      btn.textContent = '⏳ Entrando...';
    });
  </script>
</body>
</html>
