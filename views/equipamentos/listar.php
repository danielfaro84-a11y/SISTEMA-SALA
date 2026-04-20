<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Equipamentos</h3>
  <?php if (AccessControl::hasPermission(strtolower(trim($_SESSION['nivel'] ?? '')), AccessControl::PERM_CRIAR_EQUIPAMENTOS)): ?>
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
        <th>Ações</th>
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
        $canEdit = AccessControl::canEditEquipment(strtolower(trim($_SESSION['nivel'] ?? '')), $e);
      ?>
      <tr>
        <td class="fw-semibold"><?php echo htmlspecialchars($e['nome']); ?></td>
        <td><span class="badge rounded-pill bg-uninassau-light text-uninassau"><?php echo htmlspecialchars($e['tipo']); ?></span></td>
        <td><?php echo htmlspecialchars($e['nome_sala'] ?? '—'); ?></td>
        <td><span class="badge bg-<?php echo $badgeClass; ?>"><?php echo htmlspecialchars($s); ?></span></td>
        <td>
          <?php if ($canEdit): ?>
          <button class="btn btn-sm btn-outline-primary" onclick="abrirModalDetalhes(<?php echo $e['id']; ?>)">
            <i class="fas fa-eye"></i> Detalhes
          </button>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php if (($total_paginas ?? 0) > 1): ?>
<nav aria-label="Navegação de páginas">
  <ul class="pagination justify-content-center">
    <?php
    $pagina_atual = $pagina_atual ?? 1;
    $total_paginas = $total_paginas ?? 1;
    $base_url = BASE_URL . 'equipamentos?pagina=';

    // Anterior
    if ($pagina_atual > 1): ?>
      <li class="page-item">
        <a class="page-link" href="<?php echo $base_url . ($pagina_atual - 1); ?>" aria-label="Anterior">
          <span aria-hidden="true">&laquo;</span>
        </a>
      </li>
    <?php endif; ?>

    <?php
    // Páginas
    $inicio = max(1, $pagina_atual - 2);
    $fim = min($total_paginas, $pagina_atual + 2);

    if ($inicio > 1): ?>
      <li class="page-item">
        <a class="page-link" href="<?php echo $base_url; ?>1">1</a>
      </li>
      <?php if ($inicio > 2): ?>
        <li class="page-item disabled"><span class="page-link">...</span></li>
      <?php endif; ?>
    <?php endif; ?>

    <?php for ($i = $inicio; $i <= $fim; $i++): ?>
      <li class="page-item <?php echo $i === $pagina_atual ? 'active' : ''; ?>">
        <a class="page-link" href="<?php echo $base_url . $i; ?>"><?php echo $i; ?></a>
      </li>
    <?php endfor; ?>

    <?php if ($fim < $total_paginas): ?>
      <?php if ($fim < $total_paginas - 1): ?>
        <li class="page-item disabled"><span class="page-link">...</span></li>
      <?php endif; ?>
      <li class="page-item">
        <a class="page-link" href="<?php echo $base_url . $total_paginas; ?>"><?php echo $total_paginas; ?></a>
      </li>
    <?php endif; ?>

    // Próximo
    <?php if ($pagina_atual < $total_paginas): ?>
      <li class="page-item">
        <a class="page-link" href="<?php echo $base_url . ($pagina_atual + 1); ?>" aria-label="Próximo">
          <span aria-hidden="true">&raquo;</span>
        </a>
      </li>
    <?php endif; ?>
  </ul>
</nav>

<div class="text-center text-muted mt-2">
  Mostrando <?php echo count($equipamentos_list); ?> de <?php echo $total_equipamentos ?? 0; ?> equipamentos
</div>
<?php endif; ?>

<!-- Modal de Detalhes do Equipamento -->
<div class="modal fade" id="modalEquipamento" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detalhes do Equipamento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
        <form id="formEquipamento" method="POST" data-validate="true">
        <div class="modal-body">
          <input type="hidden" name="id" id="equipamento_id">
          <?php echo csrf_input(); ?>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="nome" class="form-label">Nome *</label>
                <input type="text" class="form-control" id="nome" name="nome" required maxlength="100" data-label="Nome">
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="tipo" class="form-label">Tipo *</label>
                <select class="form-select" id="tipo" name="tipo" required data-label="Tipo">
                  <option value="">Selecione...</option>
                  <option value="TV">TV</option>
                  <option value="Ar Condicionado">Ar Condicionado</option>
                  <option value="Projetor">Projetor</option>
                  <option value="Computador">Computador</option>
                </select>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="sala_id" class="form-label">Sala</label>
                <select class="form-select" id="sala_id" name="sala_id">
                  <option value="">Selecione uma sala...</option>
                  <?php foreach ($salas_list ?? [] as $sala): ?>
                  <option value="<?php echo $sala['id']; ?>"><?php echo htmlspecialchars($sala['nome_sala']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="status" class="form-label">Status *</label>
                <select class="form-select" id="status" name="status" required data-label="Status">
                  <option value="Funcionando">Funcionando</option>
                  <option value="Em Manutenção">Em Manutenção</option>
                  <option value="Com Defeito">Com Defeito</option>
                  <option value="Inativo">Inativo</option>
                </select>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="marca" class="form-label">Marca</label>
                <input type="text" class="form-control" id="marca" name="marca" maxlength="50">
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="modelo" class="form-label">Modelo</label>
                <input type="text" class="form-control" id="modelo" name="modelo" maxlength="50">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="numero_serie" class="form-label">Número de Série</label>
                <input type="text" class="form-control" id="numero_serie" name="numero_serie" maxlength="100">
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="numero_patrimonio" class="form-label">Número do Patrimônio</label>
                <input type="text" class="form-control" id="numero_patrimonio" name="numero_patrimonio" maxlength="50">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="mb-3">
                <label for="polegadas" class="form-label">Polegadas</label>
                <input type="number" class="form-control" id="polegadas" name="polegadas" min="1" max="100">
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label for="voltagem" class="form-label">Voltagem</label>
                <input type="text" class="form-control" id="voltagem" name="voltagem" maxlength="20">
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label for="btus" class="form-label">BTUs</label>
                <input type="number" class="form-control" id="btus" name="btus" min="1">
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Salvar Alterações</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function abrirModalDetalhes(equipamentoId) {
  fetch(`<?php echo BASE_URL; ?>api/equipamentos/${equipamentoId}`)
    .then(response => response.json())
    .then(data => {
      if (data.status === 'ok') {
        const equip = data.equipamento;

        // Preencher o formulário
        document.getElementById('equipamento_id').value = equip.id;
        document.getElementById('nome').value = equip.nome || '';
        document.getElementById('tipo').value = equip.tipo || '';
        document.getElementById('sala_id').value = equip.sala_id || '';
        document.getElementById('status').value = equip.status || '';
        document.getElementById('marca').value = equip.marca || '';
        document.getElementById('modelo').value = equip.modelo || '';
        document.getElementById('numero_serie').value = equip.numero_serie || '';
        document.getElementById('numero_patrimonio').value = equip.numero_patrimonio || '';
        document.getElementById('polegadas').value = equip.polegadas || '';
        document.getElementById('voltagem').value = equip.voltagem || '';
        document.getElementById('btus').value = equip.btus || '';

        // Alterar action do formulário
        document.getElementById('formEquipamento').action = `<?php echo BASE_URL; ?>api/equipamentos/${equipamentoId}`;

        // Mostrar modal
        new bootstrap.Modal(document.getElementById('modalEquipamento')).show();
      } else {
        mostrarAlerta('Erro ao carregar equipamento: ' + data.msg, 'danger');
      }
    })
    .catch(error => {
      console.error('Erro:', error);
      mostrarAlerta('Erro ao carregar equipamento', 'danger');
    });
}

document.getElementById('formEquipamento').addEventListener('submit', function(e) {
  e.preventDefault();

  const formData = new FormData(this);
  const equipamentoId = formData.get('id');

  fetch(this.action, {
    method: 'PUT',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.status === 'ok') {
      // Fechar modal
      bootstrap.Modal.getInstance(document.getElementById('modalEquipamento')).hide();

      // Mostrar mensagem de sucesso
      mostrarAlerta('Equipamento atualizado com sucesso!', 'success');

      // Recarregar página após um breve delay
      setTimeout(() => location.reload(), 1500);
    } else {
      mostrarAlerta('Erro ao atualizar equipamento: ' + data.msg, 'danger');
    }
  })
  .catch(error => {
    console.error('Erro:', error);
    mostrarAlerta('Erro ao atualizar equipamento', 'danger');
  });
});
</script>
