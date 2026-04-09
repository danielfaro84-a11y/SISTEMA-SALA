<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Painel de Manutenção</h3>
</div>

<div class="table-responsive">
  <table class="table table-hover align-middle datatable">
    <thead>
      <tr>
        <th>Equipamento</th>
        <th>Status</th>
        <th>Descrição</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($chamados as $c): ?>
      <?php
        $st = $c['status'] ?? '';
        $badge = match($st) {
          'Aberto'      => 'danger',
          'Em Andamento','Em andamento' => 'warning',
          'Resolvido'   => 'success',
          default       => 'secondary'
        };
      ?>
      <tr>
        <td class="fw-semibold"><?php echo htmlspecialchars($c['equipamento']); ?></td>
        <td><span class="badge bg-<?php echo $badge; ?>"><?php echo htmlspecialchars($st); ?></span></td>
        <td class="text-muted"><?php echo htmlspecialchars($c['descricao']); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
