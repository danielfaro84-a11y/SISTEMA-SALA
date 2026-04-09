<div class="row g-3 mb-4">
  <div class="col-md-2">
    <div class="card border-primary shadow-sm h-100">
      <div class="card-body">
        <h6 class="card-title">Salas</h6>
        <p class="display-6 mb-0"><?php echo intval($totalSalas); ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="card border-success shadow-sm h-100">
      <div class="card-body">
        <h6 class="card-title">Equipamentos</h6>
        <p class="display-6 mb-0"><?php echo intval($totalEquip); ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="card border-danger shadow-sm h-100">
      <div class="card-body">
        <h6 class="card-title">Chamados Abertos</h6>
        <p class="display-6 mb-0"><?php echo intval($chamadosAbertos); ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="card border-info shadow-sm h-100">
      <div class="card-body">
        <h6 class="card-title">Reservas Totais</h6>
        <p class="display-6 mb-0"><?php echo intval($totalReservas); ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="card border-warning shadow-sm h-100">
      <div class="card-body">
        <h6 class="card-title">Pendentes</h6>
        <p class="display-6 mb-0"><?php echo intval($pendentes); ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="card border-secondary shadow-sm h-100">
      <div class="card-body">
        <h6 class="card-title">Canceladas</h6>
        <p class="display-6 mb-0"><?php echo intval($canceladas); ?></p>
      </div>
    </div>
  </div>
</div>

<?php if (!empty($topSalas)): ?>
<div class="card shadow-sm">
  <div class="card-body">
    <h5 class="card-title">Top 5 Salas Mais Reservadas</h5>
    <table class="table table-striped">
      <thead><tr><th>Sala</th><th>Reservas</th></tr></thead>
      <tbody>
        <?php foreach ($topSalas as $ts): ?>
          <tr>
            <td><?php echo htmlspecialchars($ts['nome_sala']); ?></td>
            <td><?php echo intval($ts['total']); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>
