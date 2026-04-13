<div class="d-flex justify-content-between align-items-center mb-4">
  <h3 class="mb-0">Auditoria do Sistema</h3>
  <span class="badge bg-dark">Somente administradores</span>
</div>

<div class="card mb-4">
  <div class="card-body">
    <form method="GET" action="<?php echo BASE_URL; ?>auditoria" class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Filtro por evento</label>
        <input name="evento" class="form-control" value="<?php echo htmlspecialchars($filtro_evento ?? ''); ?>" placeholder="Ex.: login.success">
      </div>
      <div class="col-md-4">
        <label class="form-label">Filtro por usuário</label>
        <input name="usuario" class="form-control" value="<?php echo htmlspecialchars($filtro_usuario ?? ''); ?>" placeholder="Nome do usuário">
      </div>
      <div class="col-md-2">
        <label class="form-label">Limite</label>
        <select name="limite" class="form-select">
          <?php foreach ([100, 200, 500, 1000] as $opt): ?>
            <option value="<?php echo $opt; ?>" <?php echo ((int) ($filtro_limite ?? 200) === $opt) ? 'selected' : ''; ?>><?php echo $opt; ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">Filtrar</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped table-bordered datatable align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Evento</th>
            <th>Usuário</th>
            <th>IP</th>
            <th>Contexto</th>
            <th>Data/Hora</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (($eventos ?? []) as $ev): ?>
            <tr>
              <td><?php echo (int) $ev['id']; ?></td>
              <td><span class="badge bg-secondary"><?php echo htmlspecialchars((string) $ev['event']); ?></span></td>
              <td>
                <?php echo htmlspecialchars((string) ($ev['user_name'] ?? '')); ?>
                <?php if (!empty($ev['user_id'])): ?>
                  <small class="text-muted d-block">ID: <?php echo (int) $ev['user_id']; ?></small>
                <?php endif; ?>
              </td>
              <td><?php echo htmlspecialchars((string) ($ev['ip'] ?? '')); ?></td>
              <td style="max-width: 420px; word-break: break-word;">
                <?php
                  $raw = (string) ($ev['context_json'] ?? '');
                  $ctx = json_decode($raw, true);
                  if (is_array($ctx)) {
                    echo htmlspecialchars(json_encode($ctx, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                  } else {
                    echo htmlspecialchars($raw);
                  }
                ?>
              </td>
              <td><?php echo htmlspecialchars((string) ($ev['created_at'] ?? '')); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
