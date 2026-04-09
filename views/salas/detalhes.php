<div class="d-flex justify-content-between align-items-center mb-4">
  <h3><i class="bi bi-door-open me-2"></i>Detalhes da Sala: <?php echo htmlspecialchars($sala['nome_sala']); ?></h3>
  <a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>salas">
    <i class="bi bi-arrow-left me-1"></i>Voltar a Lista
  </a>
</div>

<!-- Informacoes da Sala -->
<div class="card mb-4 shadow-sm">
  <div class="card-header fw-bold">
    <i class="bi bi-info-circle me-2"></i>Informacoes da Sala
  </div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-4">
        <span class="text-muted small d-block">Nome</span>
        <strong><?php echo htmlspecialchars($sala['nome_sala']); ?></strong>
      </div>
      <div class="col-md-4">
        <span class="text-muted small d-block">Capacidade</span>
        <strong><?php echo intval($sala['capacidade']); ?> pessoas</strong>
      </div>
      <div class="col-md-4">
        <span class="text-muted small d-block">Bloco</span>
        <strong><?php echo htmlspecialchars($sala['bloco']); ?></strong>
      </div>
      <div class="col-md-4">
        <span class="text-muted small d-block">Status</span>
        <?php
          $sc = match($sala['status']) {
            'Disponivel' => 'success',
            'Ocupada'    => 'danger',
            'Manutencao' => 'warning',
            default      => 'secondary',
          };
        ?>
        <span class="badge bg-<?php echo $sc; ?>"><?php echo htmlspecialchars($sala['status']); ?></span>
      </div>
      <div class="col-md-4">
        <span class="text-muted small d-block">Ar-condicionado</span>
        <?php $ac = $sala['ac_status'] ?? 'Funcionando'; ?>
        <span class="badge bg-<?php echo $ac === 'Funcionando' ? 'success' : 'danger'; ?>"><?php echo htmlspecialchars($ac); ?></span>
      </div>
      <div class="col-md-4">
        <span class="text-muted small d-block">Manutencao</span>
        <span class="badge bg-<?php echo empty($sala['manutencao']) ? 'success' : 'warning'; ?>">
          <?php echo htmlspecialchars(empty($sala['manutencao']) ? 'Nenhuma' : $sala['manutencao']); ?>
        </span>
      </div>
    </div>
  </div>
</div>

<!-- Equipamentos da Sala -->
<div class="card mb-4 shadow-sm">
  <div class="card-header fw-bold">
    <i class="bi bi-display me-2"></i>Equipamentos da Sala
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>Nome do Equipamento</th>
            <th>Tipo</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($equipamentos)): ?>
            <tr>
              <td colspan="3" class="text-center text-muted py-4">
                <i class="bi bi-inbox me-2"></i>Nenhum equipamento cadastrado nesta sala
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($equipamentos as $eq): ?>
              <tr>
                <td><?php echo htmlspecialchars($eq['nome']); ?></td>
                <td><?php echo htmlspecialchars($eq['tipo']); ?></td>
                <td>
                  <span class="badge bg-<?php echo $eq['status'] === 'Funcionando' ? 'success' : 'danger'; ?>">
                    <?php echo htmlspecialchars($eq['status']); ?>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="mt-2">
  <a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>salas">
    <i class="bi bi-arrow-left me-1"></i>Voltar
  </a>
</div>