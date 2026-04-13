<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Categorias de Chamado</h3>
  <a class="btn btn-outline-secondary btn-sm" href="<?php echo BASE_URL; ?>chamados">Voltar para chamados</a>
</div>

<?php if (isset($_GET['ok']) && $_GET['ok'] === 'created'): ?>
  <div class="alert alert-success">Categoria cadastrada com sucesso.</div>
<?php elseif (isset($_GET['ok']) && $_GET['ok'] === 'status'): ?>
  <div class="alert alert-success">Status da categoria atualizado.</div>
<?php elseif (isset($_GET['ok']) && $_GET['ok'] === 'edited'): ?>
  <div class="alert alert-success">Categoria atualizada com sucesso.</div>
<?php elseif (isset($_GET['ok']) && $_GET['ok'] === 'deleted'): ?>
  <div class="alert alert-success">Categoria removeida com sucesso.</div>
<?php elseif (isset($_GET['erro']) && $_GET['erro'] === 'duplicate'): ?>
  <div class="alert alert-danger">Não foi possível cadastrar. Essa categoria já existe.</div>
<?php elseif (isset($_GET['erro']) && $_GET['erro'] === 'invalid'): ?>
  <div class="alert alert-warning">Dados inválidos para operação.</div>
<?php elseif (isset($_GET['erro']) && $_GET['erro'] === 'update'): ?>
  <div class="alert alert-danger">Não foi possível atualizar a categoria.</div>
<?php elseif (isset($_GET['erro']) && $_GET['erro'] === 'delete'): ?>
  <div class="alert alert-danger">Não foi possível remover a categoria.</div>
<?php elseif (isset($_GET['erro']) && $_GET['erro'] === 'notfound'): ?>
  <div class="alert alert-warning">Categoria não encontrada.</div>
<?php endif; ?>

<div class="card mb-4">
  <div class="card-header">Nova Categoria</div>
  <div class="card-body">
    <form method="post" action="<?php echo BASE_URL; ?>chamados/categorias/criar" class="row g-3">
      <?php csrf_input(); ?>
      <div class="col-md-7">
        <label class="form-label">Nome da Categoria</label>
        <input type="text" name="categoria" class="form-control" maxlength="120" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Setor Responsável</label>
        <select name="setor_responsavel" class="form-select" required>
          <option value="">Selecione</option>
          <?php foreach (($setores ?? []) as $setor): ?>
            <option value="<?php echo htmlspecialchars($setor); ?>"><?php echo htmlspecialchars($setor); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
      </div>
    </form>
  </div>
</div>

<div class="table-responsive">
  <table class="table table-hover align-middle datatable">
    <thead>
      <tr>
        <th>Categoria</th>
        <th>Setor Responsável</th>
        <th>Status</th>
        <th class="text-end">Ação</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach (($categorias ?? []) as $item): ?>
      <?php $ativo = intval($item['ativo'] ?? 0) === 1; ?>
      <tr>
        <td><?php echo htmlspecialchars($item['categoria'] ?? ''); ?></td>
        <td><?php echo htmlspecialchars($item['setor_responsavel'] ?? ''); ?></td>
        <td>
          <?php if ($ativo): ?>
            <span class="badge bg-success">Ativa</span>
          <?php else: ?>
            <span class="badge bg-secondary">Inativa</span>
          <?php endif; ?>
        </td>
        <td class="text-end">
          <button type="button" class="btn btn-sm btn-outline-warning"
                  data-bs-toggle="modal" data-bs-target="#editModal"
                  data-id="<?php echo (int) ($item['id'] ?? 0); ?>"
                  data-categoria="<?php echo htmlspecialchars($item['categoria'] ?? '', ENT_QUOTES); ?>"
                  data-setor="<?php echo htmlspecialchars($item['setor_responsavel'] ?? '', ENT_QUOTES); ?>">
            Editar
          </button>
          <form method="post" action="<?php echo BASE_URL; ?>chamados/categorias/status" class="d-inline">
            <?php csrf_input(); ?>
            <input type="hidden" name="id" value="<?php echo (int) ($item['id'] ?? 0); ?>">
            <input type="hidden" name="ativo" value="<?php echo $ativo ? '0' : '1'; ?>">
            <button type="submit" class="btn btn-sm <?php echo $ativo ? 'btn-outline-danger' : 'btn-outline-success'; ?>">
              <?php echo $ativo ? 'Desativar' : 'Ativar'; ?>
            </button>
          </form>
          <form method="post" action="<?php echo BASE_URL; ?>chamados/categorias/deletar" class="d-inline"
                onsubmit="return confirm('Tem certeza que deseja remover esta categoria? Esta ação é irreversível.');">
            <?php csrf_input(); ?>
            <input type="hidden" name="id" value="<?php echo (int) ($item['id'] ?? 0); ?>">
            <button type="submit" class="btn btn-sm btn-outline-danger">Deletar</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- Modal de Edição -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Categoria</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <form method="post" action="<?php echo BASE_URL; ?>chamados/categorias/editar">
        <?php csrf_input(); ?>
        <div class="modal-body">
          <input type="hidden" name="id" id="editId">
          <div class="mb-3">
            <label class="form-label">Nome da Categoria</label>
            <input type="text" name="categoria" id="editCategoria" class="form-control" maxlength="120" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Setor Responsável</label>
            <select name="setor_responsavel" id="editSetor" class="form-select" required>
              <option value="">Selecione</option>
              <?php foreach (($setores ?? []) as $setor): ?>
                <option value="<?php echo htmlspecialchars($setor); ?>"><?php echo htmlspecialchars($setor); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Salvar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var editModal = document.getElementById('editModal');
  editModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var id = button.getAttribute('data-id');
    var categoria = button.getAttribute('data-categoria');
    var setor = button.getAttribute('data-setor');
    
    document.getElementById('editId').value = id;
    document.getElementById('editCategoria').value = categoria;
    document.getElementById('editSetor').value = setor;
  });
});
</script>
