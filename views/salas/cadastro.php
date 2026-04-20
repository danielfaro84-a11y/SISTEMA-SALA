<div class="d-flex justify-content-between align-items-center mb-4">
  <h3>Cadastro de Sala</h3>
  <a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>salas">Voltar à Lista</a>
</div>

<form id="formSala" method="post" action="<?php echo BASE_URL; ?>api/salas">
  <input type="hidden" name="acao" value="criar">
  <div class="row g-3">
    <div class="col-md-4"><label>Nome da Sala</label><input name="nome" required class="form-control"></div>
    <div class="col-md-2"><label>Capacidade</label><input name="capacidade" type="number" required min="1" class="form-control"></div>
    <div class="col-md-3"><label>Bloco</label><input name="bloco" class="form-control"></div>
    <div class="col-md-3"><label>Status</label><select name="status" class="form-control"><option>Disponivel</option><option>Indisponível</option></select></div>
    <div class="col-md-3"><label>AC Status</label><input name="ac_status" class="form-control" value="OK"></div>
    <div class="col-md-9"><label>Manutenção</label><input name="manutencao" class="form-control" placeholder="Descrição ou vazio"></div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary" type="submit">Salvar</button>
    <a class="btn btn-secondary" href="<?php echo BASE_URL; ?>salas">Cancelar</a>
  </div>
</form>

<script>
document.getElementById('formSala').addEventListener('submit', function(e) {
  e.preventDefault();
  fetch(this.action, { method: 'POST', body: new FormData(this), credentials: 'same-origin' })
    .then(r => r.json())
    .then(data => {
      if (data.status === 'ok') {
        mostrarAlerta(data.msg || 'Sala criada com sucesso!', 'success');
        window.location.href = '<?php echo BASE_URL; ?>salas';
      } else {
        mostrarAlerta(data.msg || 'Erro ao criar sala.', 'danger');
      }
    });
});
</script>