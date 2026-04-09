<?php /* View: lista de usuários – dados fornecidos pelo UsuarioController */ ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Usuários</h3>
  <a class="btn btn-primary btn-sm" href="<?php echo BASE_URL; ?>usuarios/cadastro">Novo Usuário</a>
</div>

<div class="table-responsive">
  <table class="table table-hover align-middle datatable">
    <thead>
      <tr><th>Nome</th><th>Email</th><th>Nível</th><th>Status</th><th>Criado</th></tr>
    </thead>
    <tbody>
      <?php foreach ($usuarios as $u): ?>
      <?php
        $nivelBadge  = in_array(strtolower($u['nivel']),['admin','administrador']) ? 'uninassau' : 'secondary';
        $statusBadge = strtolower($u['status']) === 'ativo' ? 'success' : 'danger';
      ?>
      <tr>
        <td class="fw-semibold"><?php echo htmlspecialchars($u['nome']); ?></td>
        <td class="text-muted"><?php echo htmlspecialchars($u['email']); ?></td>
        <td><span class="badge bg-<?php echo $nivelBadge; ?>"><?php echo ucfirst(htmlspecialchars($u['nivel'])); ?></span></td>
        <td><span class="badge bg-<?php echo $statusBadge; ?>"><?php echo htmlspecialchars($u['status']); ?></span></td>
        <td class="text-nowrap"><?php echo htmlspecialchars(format_date_br($u['criado'] ?? '')); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>