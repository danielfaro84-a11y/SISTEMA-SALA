<?php /* View: cadastro de usuário */ ?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h3 class="mb-0"><i class="bi bi-person-plus me-2"></i>Novo Usuário</h3>
  <a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>usuarios">
    <i class="bi bi-arrow-left me-1"></i>Voltar à Lista
  </a>
</div>

<div class="row justify-content-center">
  <div class="col-lg-7 col-md-9">
    <div class="card shadow-sm">
      <div class="card-header fw-bold">
        <i class="bi bi-person-fill me-2"></i>Dados do Usuário
      </div>
      <div class="card-body">
        <form id="formUsuario" novalidate>
          <input type="hidden" name="acao" value="criar">

          <!-- Nome -->
          <div class="mb-3">
            <label for="u_nome" class="form-label fw-semibold">Nome completo <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input type="text" class="form-control" id="u_nome" name="nome"
                     placeholder="Ex.: Daniel Faro" required autocomplete="name">
              <div class="invalid-feedback">Informe o nome completo.</div>
            </div>
          </div>

          <!-- Email -->
          <div class="mb-3">
            <label for="u_email" class="form-label fw-semibold">E-mail <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope"></i></span>
              <input type="email" class="form-control" id="u_email" name="email"
                     placeholder="usuario@email.com" required autocomplete="email">
              <div class="invalid-feedback">Informe um e-mail válido.</div>
            </div>
          </div>

          <!-- Senha -->
          <div class="mb-3">
            <label for="u_senha" class="form-label fw-semibold">Senha <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input type="password" class="form-control" id="u_senha" name="senha"
                     placeholder="Mínimo 6 caracteres" required minlength="6" autocomplete="new-password">
              <button class="btn btn-outline-secondary" type="button" id="toggleSenha" tabindex="-1"
                      title="Mostrar/ocultar senha">
                <i class="bi bi-eye" id="iconeSenha"></i>
              </button>
              <div class="invalid-feedback">A senha deve ter ao menos 6 caracteres.</div>
            </div>
          </div>

          <!-- Nível + Status -->
          <div class="row g-3 mb-4">
            <div class="col-sm-6">
              <label for="u_nivel" class="form-label fw-semibold">Nível de acesso</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-shield"></i></span>
                <select class="form-select" id="u_nivel" name="nivel">
                  <option value="usuario" selected>Usuário</option>
                  <option value="professor">Professor</option>
                  <option value="recepcao">Recepção</option>
                  <option value="apoio">Apoio</option>
                  <option value="manutencao">Manutenção</option>
                  <option value="nti">NTI</option>
                  <option value="admin">Administrador</option>
                </select>
              </div>
            </div>
            <div class="col-sm-6">
              <label for="u_status" class="form-label fw-semibold">Status</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-toggle-on"></i></span>
                <select class="form-select" id="u_status" name="status">
                  <option value="Ativo" selected>Ativo</option>
                  <option value="Inativo">Inativo</option>
                </select>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit" id="btnSalvar">
              <i class="bi bi-check-circle me-1"></i>Criar Usuário
            </button>
            <a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>usuarios">
              <i class="bi bi-x-circle me-1"></i>Cancelar
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  // Toggle senha
  document.getElementById('toggleSenha').addEventListener('click', function () {
    const input  = document.getElementById('u_senha');
    const icone  = document.getElementById('iconeSenha');
    const isText = input.type === 'text';
    input.type   = isText ? 'password' : 'text';
    icone.className = isText ? 'bi bi-eye' : 'bi bi-eye-slash';
  });

  // Envio
  document.getElementById('formUsuario').addEventListener('submit', function (e) {
    e.preventDefault();
    if (!this.checkValidity()) {
      this.classList.add('was-validated');
      return;
    }

    const btn = document.getElementById('btnSalvar');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Salvando…';

    fetch('<?php echo BASE_URL; ?>api/usuarios', {
      method: 'POST',
      body: new URLSearchParams(new FormData(this))
    })
    .then(r => r.json())
    .then(res => {
      if (res.status === 'ok') {
        Swal.fire({
          icon: 'success',
          title: 'Usuário criado!',
          text: res.msg,
          confirmButtonColor: '#1f3464'
        }).then(() => {
          window.location.href = '<?php echo BASE_URL; ?>usuarios';
        });
      } else {
        Swal.fire({ icon: 'error', title: 'Erro', text: res.msg, confirmButtonColor: '#e4032e' });
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Criar Usuário';
      }
    })
    .catch(() => {
      Swal.fire({ icon: 'error', title: 'Erro', text: 'Falha na comunicação com o servidor.' });
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Criar Usuário';
    });
  });
})();
</script>