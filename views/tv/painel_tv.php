<?php /* View: painel de TV – dados fornecidos pelo TvController */ ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0"> Equipamentos em Funcionamento</h3>
  <span class="badge bg-danger fs-6">Quantidade total: <?php echo intval($totalTvs); ?></span>
</div>

<div class="table-responsive">
  <table class="table table-bordered table-striped align-middle">
    <thead>
      <tr>
        <th>Marca</th>
        <th>Status</th>
        <th>Quantidade</th>
        <th>Acoes</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($tvs as $s): ?>
        <tr>
          <td><?php echo htmlspecialchars($s['marca'] ?? $s['nome']); ?></td>
          <td><?php echo htmlspecialchars($s['status']); ?></td>
          <td><?php echo intval($totalTvs); ?></td>
          <td>
            <button
              type="button"
              class="btn btn-sm btn-outline-primary btn-detalhes-equipamento"
              data-bs-toggle="modal"
              data-bs-target="#modalDetalhesEquipamento"
              data-nome="<?php echo htmlspecialchars($s['nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-tipo="<?php echo htmlspecialchars($s['tipo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-sala="<?php echo htmlspecialchars($s['nome_sala'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-status="<?php echo htmlspecialchars($s['status'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-marca="<?php echo htmlspecialchars($s['marca'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-modelo="<?php echo htmlspecialchars($s['modelo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-serie="<?php echo htmlspecialchars($s['numero_serie'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-patrimonio="<?php echo htmlspecialchars($s['numero_patrimonio'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-polegadas="<?php echo htmlspecialchars((string)($s['polegadas'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
              data-voltagem="<?php echo htmlspecialchars($s['voltagem'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-btus="<?php echo htmlspecialchars((string)($s['btus'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
            >
              Detalhes
            </button>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php foreach ($ares as $s): ?>
        <tr>
          <td><?php echo htmlspecialchars($s['marca'] ?? $s['nome']); ?></td>
          <td><?php echo htmlspecialchars($s['status']); ?></td>
          <td><?php echo intval($totalAres); ?></td>
          <td>
            <button
              type="button"
              class="btn btn-sm btn-outline-primary btn-detalhes-equipamento"
              data-bs-toggle="modal"
              data-bs-target="#modalDetalhesEquipamento"
              data-nome="<?php echo htmlspecialchars($s['nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-tipo="<?php echo htmlspecialchars($s['tipo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-sala="<?php echo htmlspecialchars($s['nome_sala'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-status="<?php echo htmlspecialchars($s['status'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-marca="<?php echo htmlspecialchars($s['marca'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-modelo="<?php echo htmlspecialchars($s['modelo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-serie="<?php echo htmlspecialchars($s['numero_serie'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-patrimonio="<?php echo htmlspecialchars($s['numero_patrimonio'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-polegadas="<?php echo htmlspecialchars((string)($s['polegadas'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
              data-voltagem="<?php echo htmlspecialchars($s['voltagem'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
              data-btus="<?php echo htmlspecialchars((string)($s['btus'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
            >
              Detalhes
            </button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="modal fade" id="modalDetalhesEquipamento" tabindex="-1" aria-labelledby="modalDetalhesEquipamentoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalDetalhesEquipamentoLabel">Detalhes do Equipamento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <ul class="list-group list-group-flush">
          <li class="list-group-item d-flex justify-content-between"><strong>Tipo</strong><span id="detTipo">Nao informado</span></li>
          <li class="list-group-item d-flex justify-content-between"><strong>Equipamento</strong><span id="detNome">Nao informado</span></li>
          <li class="list-group-item d-flex justify-content-between"><strong>Sala</strong><span id="detSala">Nao informado</span></li>
          <li class="list-group-item d-flex justify-content-between"><strong>Status</strong><span id="detStatus">Nao informado</span></li>
          <li class="list-group-item d-flex justify-content-between"><strong>Marca</strong><span id="detMarca">Nao informado</span></li>
          <li class="list-group-item d-flex justify-content-between"><strong>Modelo</strong><span id="detModelo">Nao informado</span></li>
          <li class="list-group-item d-flex justify-content-between"><strong>Numero de Serie</strong><span id="detSerie">Nao informado</span></li>
          <li class="list-group-item d-flex justify-content-between"><strong>Numero de Patrimonio</strong><span id="detPatrimonio">Nao informado</span></li>
          <li class="list-group-item d-flex justify-content-between"><strong>Polegadas</strong><span id="detPolegadas">Nao informado</span></li>
          <li class="list-group-item d-flex justify-content-between"><strong>Voltagem</strong><span id="detVoltagem">Nao informado</span></li>
          <li class="list-group-item d-flex justify-content-between"><strong>Capacidade BTUs</strong><span id="detBtus">Nao informado</span></li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const fallback = 'Nao informado';
  const textOrFallback = (value, suffix = '') => {
    if (value === null || value === undefined || String(value).trim() === '') {
      return fallback;
    }
    return suffix ? String(value).trim() + suffix : String(value).trim();
  };

  document.querySelectorAll('.btn-detalhes-equipamento').forEach(function(button) {
    button.addEventListener('click', function() {
      document.getElementById('detNome').textContent = textOrFallback(this.dataset.nome);
      document.getElementById('detTipo').textContent = textOrFallback(this.dataset.tipo);
      document.getElementById('detSala').textContent = textOrFallback(this.dataset.sala);
      document.getElementById('detStatus').textContent = textOrFallback(this.dataset.status);
      document.getElementById('detMarca').textContent = textOrFallback(this.dataset.marca);
      document.getElementById('detModelo').textContent = textOrFallback(this.dataset.modelo);
      document.getElementById('detSerie').textContent = textOrFallback(this.dataset.serie);
      document.getElementById('detPatrimonio').textContent = textOrFallback(this.dataset.patrimonio);
      document.getElementById('detPolegadas').textContent = textOrFallback(this.dataset.polegadas, '"');
      document.getElementById('detVoltagem').textContent = textOrFallback(this.dataset.voltagem);
      document.getElementById('detBtus').textContent = textOrFallback(this.dataset.btus);
    });
  });
});
</script>