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

<?php if (!empty($estatisticasMensais)): ?>
<div class="card shadow-sm mt-4">
  <div class="card-body">
    <h5 class="card-title">Reservas por Mês (Últimos 6 Meses)</h5>
    <canvas id="chartReservas" width="400" height="200"></canvas>
  </div>
</div>
<script>
  const ctx = document.getElementById('chartReservas').getContext('2d');
  const data = <?php echo json_encode($estatisticasMensais); ?>;
  const labels = data.map(item => item.mes);
  const values = data.map(item => parseInt(item.total));

  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{
        label: 'Reservas',
        data: values,
        backgroundColor: 'rgba(54, 162, 235, 0.5)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: { beginAtZero: true }
      }
    }
  });
</script>
<?php endif; ?>

<?php if (!empty($reservasPorSala)): ?>
<div class="card shadow-sm mt-4">
  <div class="card-body">
    <h5 class="card-title">Reservas por Sala</h5>
    <canvas id="chartReservasPorSala" width="400" height="200"></canvas>
  </div>
</div>
<script>
  const ctxSala = document.getElementById('chartReservasPorSala').getContext('2d');
  const dataSala = <?php echo json_encode($reservasPorSala); ?>;
  const labelsSala = dataSala.map(item => item.nome_sala);
  const valuesSala = dataSala.map(item => parseInt(item.total));

  new Chart(ctxSala, {
    type: 'bar',
    data: {
      labels: labelsSala,
      datasets: [{
        label: 'Reservas',
        data: valuesSala,
        backgroundColor: 'rgba(75, 192, 192, 0.5)',
        borderColor: 'rgba(75, 192, 192, 1)',
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: { beginAtZero: true }
      },
      plugins: {
        legend: {
          display: false
        }
      }
    }
  });
</script>
<?php endif; ?>
