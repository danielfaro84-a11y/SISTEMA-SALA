<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Salas</h3>
  <?php $nivel = strtolower(trim($_SESSION['nivel'] ?? '')); ?>
  <?php $canCreateSala = in_array($nivel, ['admin', 'administrador', 'reitoria', 'apoio']); ?>
  <?php if ($canCreateSala): ?>
  <a class="btn btn-primary btn-sm" href="<?php echo BASE_URL; ?>salas/cadastro">Nova Sala</a>
  <?php endif; ?>
</div>

<div class="table-responsive">
  <table class="table table-hover align-middle datatable">
    <thead>
      <tr>
        <th>Nome da Sala</th>
        <th>Capacidade</th>
        <th>Bloco</th>
        <th>Status</th>
        <th>Ar Condicionado</th>
        <th>Manutenção</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($salas_list as $s): ?>
      <?php
        $statusBadge = match($s['status'] ?? '') {
          'Disponivel','Disponível' => ['success','Disponível'],
          'Reservado','Reservada'   => ['warning','Reservada'],
          'Manutencao','Manutenção' => ['danger','Manutenção'],
          default => ['secondary', htmlspecialchars($s['status'] ?? '')]
        };
        $acBadge = (strtolower(trim($s['ac_status'] ?? 'funcionando')) === 'manutencao')
          ? ['danger','AC com defeito'] : ['success','Funcionando'];
        $manutencaoDescricao = trim((string) ($s['manutencao'] ?? ''));
        $emManutencao = $manutencaoDescricao !== '';

        if ($emManutencao) {
            if (stripos($manutencaoDescricao, 'ar-condicionado') !== false) {
                $manutencaoLabel = 'AC com defeito';
            } elseif (stripos($manutencaoDescricao, 'tv') !== false) {
                $manutencaoLabel = 'TV com defeito';
            } else {
                $manutencaoLabel = 'Em Manutenção';
            }
        }
      ?>
      <tr>
        <td class="fw-semibold"><?php echo htmlspecialchars($s['nome_sala']); ?></td>
        <td><?php echo intval($s['capacidade']); ?> pessoas</td>
        <td><?php echo htmlspecialchars($s['bloco']); ?></td>
        <td><span class="badge bg-<?php echo $statusBadge[0]; ?>"><?php echo $statusBadge[1]; ?></span></td>
        <td><span class="badge bg-<?php echo $acBadge[0]; ?>"><?php echo $acBadge[1]; ?></span></td>
        <td>
          <?php if($emManutencao): ?>
            <span class="badge bg-danger" title="<?php echo htmlspecialchars($manutencaoDescricao); ?>"><?php echo htmlspecialchars($manutencaoLabel); ?></span>
          <?php else: ?>
            <span class="badge bg-success">OK</span>
          <?php endif; ?>
        </td>
        <td>
          <a class="btn btn-uninassau btn-sm" href="<?php echo BASE_URL; ?>salas/detalhes?sala_id=<?php echo $s['id']; ?>">Detalhes</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
