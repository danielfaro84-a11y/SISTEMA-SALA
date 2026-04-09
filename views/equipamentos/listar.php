<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Equipamentos</h3>
  <?php $isAdmin = in_array(strtolower(trim($_SESSION['nivel'] ?? '')), ['admin', 'administrador'], true); ?>
  <?php if ($isAdmin): ?>
  <a class="btn btn-primary btn-sm" href="<?php echo BASE_URL; ?>equipamentos/cadastro">Novo Equipamento</a>
  <?php endif; ?>
</div>

<div class="table-responsive">
  <table class="table table-hover align-middle datatable">
    <thead>
      <tr>
        <th>Nome</th>
        <th>Tipo</th>
        <th>Sala</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($equipamentos_list as $e): ?>
      <?php
        $s = $e['status'] ?? '';
        $badgeClass = match(true) {
          str_contains($s,'Funcionando')   => 'success',
          str_contains($s,'Manutenção')    => 'warning',
          str_contains($s,'Defeito')       => 'danger',
          default                          => 'secondary'
        };
      ?>
      <tr>
        <td class="fw-semibold"><?php echo htmlspecialchars($e['nome']); ?></td>
        <td><span class="badge rounded-pill bg-uninassau-light text-uninassau"><?php echo htmlspecialchars($e['tipo']); ?></span></td>
        <td><?php echo htmlspecialchars($e['nome_sala'] ?? '—'); ?></td>
        <td><span class="badge bg-<?php echo $badgeClass; ?>"><?php echo htmlspecialchars($s); ?></span></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
