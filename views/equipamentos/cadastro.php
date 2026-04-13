<div class="d-flex justify-content-between align-items-center mb-4">
  <h3>Cadastro de Equipamento</h3>
  <a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>equipamentos">Voltar à Lista</a>
</div>

<form id="formEquipamento" method="post" action="<?php echo BASE_URL; ?>api/equipamentos">
  <?php csrf_input(); ?>
  <input type="hidden" name="acao" value="criar">
  <div class="row g-3">
    <div class="col-md-4"><label>Nome</label><input name="nome" required class="form-control"></div>
    <div class="col-md-4"><label>Tipo</label><input name="tipo" required class="form-control"></div>
    <div class="col-md-4"><label>Marca</label><input name="marca" class="form-control" placeholder="Ex.: Samsung"></div>
    <div class="col-md-4"><label>Modelo</label><input name="modelo" class="form-control" placeholder="Ex.: QN50Q60"></div>
    <div class="col-md-4"><label>Numero de Serie</label><input name="numero_serie" class="form-control" placeholder="Ex.: SN123456"></div>
    <div class="col-md-4"><label>Numero de Patrimonio</label><input name="numero_patrimonio" class="form-control" placeholder="Ex.: PAT-2026-001"></div>
    <div class="col-md-4"><label>Polegadas</label><input name="polegadas" type="number" min="1" step="1" class="form-control" placeholder="Ex.: 55"></div>
    <div class="col-md-4"><label>Voltagem</label><input name="voltagem" class="form-control" placeholder="Ex.: 220V"></div>
    <div class="col-md-4"><label>Capacidade (BTUs)</label><input name="btus" type="number" min="1" step="1" class="form-control" placeholder="Ex.: 18000"></div>
    <div class="col-md-4">
      <label>Sala</label>
      <select name="sala_id" class="form-control">
        <option value="0">Sem sala</option>
        <?php foreach ($salas as $s): ?>
          <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['nome_sala']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4"><label>Status</label><select name="status" class="form-control"><option>Disponivel</option><option>Indisponível</option></select></div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary" type="submit">Salvar</button>
    <a class="btn btn-secondary" href="<?php echo BASE_URL; ?>equipamentos">Cancelar</a>
  </div>
</form>