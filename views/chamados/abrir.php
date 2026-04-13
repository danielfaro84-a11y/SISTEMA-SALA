<div class="d-flex justify-content-between align-items-center mb-4">
  <h3>Abrir Chamado</h3>
  <a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>chamados">Voltar</a>
</div>

<?php
  $nivelUsuarioTela = strtolower(trim($_SESSION['nivel'] ?? 'usuario'));
  $setorDoPerfilTela = null;
  if ($nivelUsuarioTela === 'nti') {
    $setorDoPerfilTela = 'NTI';
  } elseif (in_array($nivelUsuarioTela, ['apoio', 'recepcao', 'recepção'], true)) {
    $setorDoPerfilTela = 'Apoio';
  } elseif (in_array($nivelUsuarioTela, ['manutencao', 'manutenção'], true)) {
    $setorDoPerfilTela = 'Manutenção';
  }
?>

<?php if ($setorDoPerfilTela !== null): ?>
  <div class="alert alert-warning" role="alert">
    Regra do sistema: seu perfil está vinculado ao setor <strong><?php echo htmlspecialchars($setorDoPerfilTela); ?></strong> e não pode abrir chamado para esse mesmo setor.
  </div>
<?php endif; ?>

<form id="formChamado" method="post" action="<?php echo BASE_URL; ?>api/chamados">
  <?php csrf_input(); ?>
  <input type="hidden" name="acao" value="criar">
  <div class="row g-3">
    <div class="col-md-6">
      <label>Sala solicitada</label>
      <select name="sala_id" required class="form-control">
        <option value="">Selecione a sala</option>
        <?php foreach (($salas ?? []) as $s): ?>
          <option value="<?php echo (int) $s['id']; ?>"><?php echo htmlspecialchars($s['nome_sala']); ?></option>
        <?php endforeach; ?>
      </select>
      <small class="text-muted">Informe em qual sala o atendimento será realizado.</small>
    </div>
    <div class="col-md-6">
      <label>Categoria do Chamado</label>
      <select name="categoria" required class="form-control" id="categoriaChamado">
        <option value="">Selecione uma categoria</option>
        <?php foreach ($categoriasPorSetor as $setor => $categorias): ?>
          <optgroup label="<?php echo htmlspecialchars($setor); ?>">
            <?php foreach ($categorias as $categoria): ?>
              <option value="<?php echo htmlspecialchars($categoria); ?>" data-setor="<?php echo htmlspecialchars($setor); ?>"><?php echo htmlspecialchars($categoria); ?></option>
            <?php endforeach; ?>
          </optgroup>
        <?php endforeach; ?>
      </select>
      <small class="text-muted">O setor responsável será definido automaticamente.</small>
    </div>
    <div class="col-md-4">
      <label>Setor Responsável</label>
      <input id="setorResponsavelPreview" class="form-control" value="Aguardando categoria" readonly>
    </div>
    <div class="col-md-4">
      <label>Equipamento (opcional)</label>
      <select name="equipamento_id" class="form-control">
        <option value="0">Não se aplica</option>
        <?php foreach ($equipamentos as $e): ?>
          <option value="<?php echo $e['id']; ?>"><?php echo htmlspecialchars($e['nome']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4"><label>Descrição</label><textarea name="descricao" required class="form-control" rows="3" placeholder="Descreva o problema com detalhes"></textarea></div>
  </div>
  <div class="mt-3"><button class="btn btn-primary" type="submit">Enviar Chamado</button></div>
</form>

<script>
(function(){
  var categoriaSelect = document.getElementById('categoriaChamado');
  var setorPreview = document.getElementById('setorResponsavelPreview');
  var form = document.getElementById('formChamado');
  var nivelUsuario = '<?php echo strtolower(trim($_SESSION['nivel'] ?? 'usuario')); ?>';

  function setorDoPerfil(nivel){
    if(nivel === 'nti') return 'NTI';
    if(nivel === 'apoio' || nivel === 'recepcao' || nivel === 'recepção') return 'Apoio';
    if(nivel === 'manutencao' || nivel === 'manutenção') return 'Manutenção';
    return '';
  }

  var setorUsuario = setorDoPerfil(nivelUsuario);

  if(setorUsuario){
    Array.prototype.forEach.call(categoriaSelect.options, function(opt){
      var setorOpt = (opt.getAttribute('data-setor') || '').toLowerCase();
      if(setorOpt && setorOpt === setorUsuario.toLowerCase()){
        opt.disabled = true;
      }
    });
  }

  categoriaSelect.addEventListener('change', function(){
    var selected = categoriaSelect.options[categoriaSelect.selectedIndex];
    var setor = selected ? selected.getAttribute('data-setor') : '';
    setorPreview.value = setor || 'Aguardando categoria';
  });

  form.addEventListener('submit', function(e){
    e.preventDefault();

    var selected = categoriaSelect.options[categoriaSelect.selectedIndex];
    var setorSelecionado = selected ? (selected.getAttribute('data-setor') || '') : '';
    if(setorUsuario && setorSelecionado && setorSelecionado.toLowerCase() === setorUsuario.toLowerCase()){
      Swal.fire('Atenção', 'Você não pode abrir chamado para o seu próprio setor.', 'warning');
      return;
    }

    fetch(form.action, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
      .then(function(r){ return r.json(); })
      .then(function(data){
        if(data.status === 'ok'){
          Swal.fire('Sucesso', 'Chamado aberto e encaminhado para o setor responsável.', 'success')
            .then(function(){ window.location.href = '<?php echo BASE_URL; ?>chamados'; });
        } else {
          Swal.fire('Erro', data.msg || 'Erro ao abrir chamado.', 'error');
        }
      })
      .catch(function(){
        Swal.fire('Erro', 'Falha de comunicação com o servidor.', 'error');
      });
  });
})();
</script>