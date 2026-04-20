<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Chamados</h3>
  <a class="btn btn-primary btn-sm" href="<?php echo BASE_URL; ?>chamados/abrir">Abrir Chamado</a>
</div>

<div class="table-responsive">
  <table class="table table-hover align-middle datatable">
    <thead>
      <tr>
        <th>Categoria</th>
        <th>Setor Responsável</th>
        <th>Sala Solicitada</th>
        <th>Equipamento</th>
        <th>Usuário</th>
        <th>Status</th>
        <th>Descrição</th>
        <th>Data</th>
        <th>Hora</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($chamados as $c): ?>
      <?php
        $stBadge = match($c['status'] ?? '') {
          'Aberto'     => 'danger',
          'Em Andamento','Em andamento' => 'warning',
          'Resolvido'  => 'success',
          default      => 'secondary'
        };
        $setorBadge = match($c['setor_responsavel'] ?? '') {
          'NTI' => 'primary',
          'Apoio' => 'warning',
          'Manutenção' => 'danger',
          default => 'secondary'
        };
        $dtAbertura = $c['data_abertura'] ?? '';
      ?>
      <tr class="js-chamado-row"
          data-id="<?php echo (int) ($c['id'] ?? 0); ?>"
          data-categoria="<?php echo htmlspecialchars((string) ($c['categoria'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
          data-setor="<?php echo htmlspecialchars((string) ($c['setor_responsavel'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
          data-sala="<?php echo htmlspecialchars((string) ($c['nome_sala'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
          data-equipamento="<?php echo htmlspecialchars((string) ($c['equipamento'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
          data-usuario="<?php echo htmlspecialchars((string) ($c['usuario'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
          data-status="<?php echo htmlspecialchars((string) ($c['status'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
          data-descricao="<?php echo htmlspecialchars((string) ($c['descricao'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
          data-data="<?php echo htmlspecialchars((string) format_date_br($dtAbertura), ENT_QUOTES, 'UTF-8'); ?>"
          data-hora="<?php echo htmlspecialchars((string) format_time_br($dtAbertura), ENT_QUOTES, 'UTF-8'); ?>"
          style="cursor:pointer;">
        <td class="fw-semibold"><?php echo htmlspecialchars($c['categoria'] ?? 'Não informado'); ?></td>
        <td><span class="badge bg-<?php echo $setorBadge; ?>"><?php echo htmlspecialchars($c['setor_responsavel'] ?? 'Não definido'); ?></span></td>
        <td><?php echo htmlspecialchars($c['nome_sala'] ?? 'Não informado'); ?></td>
        <td class="fw-semibold"><?php echo htmlspecialchars($c['equipamento'] ?? 'Não se aplica'); ?></td>
        <td><?php echo htmlspecialchars($c['usuario']); ?></td>
        <td><span class="badge bg-<?php echo $stBadge; ?>"><?php echo htmlspecialchars($c['status']); ?></span></td>
        <td class="text-muted" style="max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?php echo htmlspecialchars($c['descricao']); ?></td>
        <td class="text-nowrap"><?php echo htmlspecialchars(format_date_br($dtAbertura)); ?></td>
        <td class="text-nowrap text-muted"><?php echo htmlspecialchars(format_time_br($dtAbertura)); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="modal fade" id="chamadoDetalheModal" tabindex="-1" aria-hidden="true" style="display: none;">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detalhes do Chamado</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-4"><strong>ID</strong><div id="mId">-</div></div>
          <div class="col-md-4"><strong>Categoria</strong><div id="mCategoria">-</div></div>
          <div class="col-md-4"><strong>Setor Responsável</strong><div id="mSetor">-</div></div>
          <div class="col-md-6"><strong>Sala Solicitada</strong><div id="mSala">-</div></div>
          <div class="col-md-6"><strong>Equipamento</strong><div id="mEquipamento">-</div></div>
          <div class="col-md-4"><strong>Solicitante</strong><div id="mUsuario">-</div></div>
          <div class="col-md-4"><strong>Status</strong><div id="mStatus">-</div></div>
          <div class="col-md-4"><strong>Data/Hora</strong><div id="mDataHora">-</div></div>
          <div class="col-12"><strong>Descrição</strong><div id="mDescricao" class="text-muted" style="white-space:pre-wrap;"></div></div>
          
          <!-- Controle de Status no Modal -->
          <div class="col-12 mt-3 pt-3 border-top">
            <label for="modalStatusSelect" class="form-label fw-semibold">Alterar Status</label>
            <div class="input-group">
              <select class="form-select" id="modalStatusSelect">
                <option value="Aberto">Aberto</option>
                <option value="Em Andamento">Em Andamento</option>
                <option value="Resolvido">Resolvido</option>
              </select>
              <button type="button" class="btn btn-primary" id="modalSalvarStatus">Salvar</button>
            </div>
          </div>
          
          <div class="col-12">
            <button type="button" class="btn btn-outline-primary btn-sm" id="btnHistoricoChamado">Ver histórico completo</button>
            <div id="historicoChamadoWrapper" class="mt-3" style="display:none;">
              <h6 class="mb-2">Timeline de Atualizações</h6>
              <div id="historicoChamadoConteudo"></div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer" id="modalActions">
        <!-- Ações serão inseridas dinamicamente aqui -->
      </div>
    </div>
  </div>
</div>

<script>
(function(){
  // Não abre o modal automaticamente - apenas quando o usuário clicar em uma linha
  var modalEl = document.getElementById('chamadoDetalheModal');
  if(!modalEl){ 
    console.error('Modal element not found'); 
    return; 
  }
  
  var modal = null;
  if(window.bootstrap && window.bootstrap.Modal){
    modal = new bootstrap.Modal(modalEl);
  } else {
    // Fallback manual: não exibe modal automaticamente!
    modalEl.style.display = 'none';
    modalEl.classList.remove('show');
    modalEl.setAttribute('aria-hidden', 'true');
    modalEl.removeAttribute('aria-modal');
  }
  
  var chamadoAtualId = 0;

  function escapeHtml(value){
    return String(value || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function fill(id, value){
    var el = document.getElementById(id);
    if(el){ el.textContent = value || '-'; }
  }

  function renderHistorico(items){
    var target = document.getElementById('historicoChamadoConteudo');
    if(!target){ return; }

    if(!Array.isArray(items) || items.length === 0){
      target.innerHTML = '<div class="alert alert-info py-2 mb-0">Nenhum histórico registrado.</div>';
      return;
    }

    var html = '<div class="list-group">';
    items.forEach(function(item){
      var autor = item.usuario_nome || item.autor_nome || 'Sistema';
      var data = item.criado_em || '';
      html += '' +
        '<div class="list-group-item">' +
        '  <div class="d-flex justify-content-between align-items-start gap-2">' +
        '    <div>' +
        '      <div class="fw-semibold">' + escapeHtml(item.acao || 'Atualização') + '</div>' +
        '      <div class="small text-muted">Por ' + escapeHtml(autor) + '</div>' +
        '      <div class="mt-1" style="white-space:pre-wrap;">' + escapeHtml(item.detalhes || '') + '</div>' +
        '    </div>' +
        '    <span class="small text-muted text-nowrap">' + escapeHtml(data) + '</span>' +
        '  </div>' +
        '</div>';
    });
    html += '</div>';
    target.innerHTML = html;
  }

  function renderChamadoActions(data) {
    var actionsContainer = document.getElementById('modalActions');
    if (!actionsContainer) return;

    var status = data.status || '';
    var setor = data.setor || '';
    var userLevel = '<?php echo strtolower(trim($_SESSION['nivel'] ?? 'usuario')); ?>';

    var actions = [];

    // Botão padrão de fechar
    actions.push('<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>');

    // Ações baseadas no nível de acesso e status
    if (userLevel === 'admin' || userLevel === 'reitoria' || userLevel === 'nti') {
      if (status === 'Aberto') {
        actions.push('<button type="button" class="btn btn-warning" onclick="atualizarStatusChamado(' + data.id + ', \'Em Andamento\')">Iniciar Atendimento</button>');
      }

      if (status === 'Em Andamento' || status === 'Em andamento') {
        actions.push('<button type="button" class="btn btn-success" onclick="atualizarStatusChamado(' + data.id + ', \'Resolvido\')">Marcar como Resolvido</button>');
        actions.push('<button type="button" class="btn btn-info" onclick="adicionarComentarioChamado(' + data.id + ')">Adicionar Comentário</button>');
      }
    }

    if (userLevel === 'apoio' && (setor === 'Apoio' || userLevel === 'admin' || userLevel === 'reitoria')) {
      if (status === 'Aberto') {
        actions.push('<button type="button" class="btn btn-warning" onclick="atualizarStatusChamado(' + data.id + ', \'Em Andamento\')">Assumir Chamado</button>');
      }

      if (status === 'Em Andamento' || status === 'Em andamento') {
        actions.push('<button type="button" class="btn btn-success" onclick="atualizarStatusChamado(' + data.id + ', \'Resolvido\')">Finalizar Chamado</button>');
      }
    }

    if (userLevel === 'manutencao' && (setor === 'Manutenção' || userLevel === 'admin' || userLevel === 'reitoria')) {
      if (status === 'Aberto') {
        actions.push('<button type="button" class="btn btn-warning" onclick="atualizarStatusChamado(' + data.id + ', \'Em Andamento\')">Iniciar Manutenção</button>');
      }

      if (status === 'Em Andamento' || status === 'Em andamento') {
        actions.push('<button type="button" class="btn btn-success" onclick="atualizarStatusChamado(' + data.id + ', \'Resolvido\')">Concluir Manutenção</button>');
      }
    }

    actionsContainer.innerHTML = actions.join(' ');
  }

  // Proteção extra: só abre modal por clique do usuário
  document.querySelectorAll('.js-chamado-row').forEach(function(row){
    row.addEventListener('click', function(e){
      if (!e.isTrusted) return; // só permite eventos de clique reais do usuário
      chamadoAtualId = parseInt(row.dataset.id || '0', 10);
      fill('mId', row.dataset.id);
      fill('mCategoria', row.dataset.categoria);
      fill('mSetor', row.dataset.setor);
      fill('mSala', row.dataset.sala);
      fill('mEquipamento', row.dataset.equipamento);
      fill('mUsuario', row.dataset.usuario);
      fill('mStatus', row.dataset.status);
      fill('mDataHora', (row.dataset.data || '-') + ' ' + (row.dataset.hora || ''));
      fill('mDescricao', row.dataset.descricao);
      var wrap = document.getElementById('historicoChamadoWrapper');
      if(wrap){ wrap.style.display = 'none'; }
      renderHistorico([]);

      // Atualizar select de status no modal
      var statusSelect = document.getElementById('modalStatusSelect');
      if (statusSelect) {
        statusSelect.value = row.dataset.status || 'Aberto';
      }

      // Renderizar ações baseado no nível de acesso
      renderChamadoActions(row.dataset);

      if(modal && modal.show){
        modal.show();
      } else {
        // Fallback manual
        modalEl.style.display = 'block';
        modalEl.classList.add('show');
        modalEl.setAttribute('aria-modal', 'true');
        modalEl.removeAttribute('aria-hidden');
        document.body.classList.add('modal-open');
        if(!document.getElementById('modalBackdrop')){
          var backdrop = document.createElement('div');
          backdrop.id = 'modalBackdrop';
          backdrop.className = 'modal-backdrop fade show';
          document.body.appendChild(backdrop);
        }
      }
    });
  });

  // Evento para salvar status via select no modal
  document.getElementById('modalSalvarStatus').addEventListener('click', function() {
    var novoStatus = document.getElementById('modalStatusSelect').value;
    if (!chamadoAtualId) {
      mostrarAlerta('Nenhum chamado selecionado.', 'warning');
      return;
    }
    window.atualizarStatusChamado(chamadoAtualId, novoStatus);
  });

  // Fechar modal ao clicar no botão close ou backdrop
  document.querySelectorAll('#chamadoDetalheModal .btn-close').forEach(function(btn){
    btn.addEventListener('click', function(){
      if(modal && modal.hide){
        modal.hide();
      } else {
        modalEl.style.display = 'none';
        modalEl.classList.remove('show');
        modalEl.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
        var backdrop = document.getElementById('modalBackdrop');
        if(backdrop) backdrop.remove();
      }
    });
  });

  document.getElementById('btnHistoricoChamado').addEventListener('click', function(){
    if(!chamadoAtualId){ return; }

    var wrap = document.getElementById('historicoChamadoWrapper');
    var target = document.getElementById('historicoChamadoConteudo');
    if(wrap){ wrap.style.display = 'block'; }
    if(target){ target.innerHTML = '<div class="text-muted small">Carregando histórico...</div>'; }

    fetch('<?php echo BASE_URL; ?>api/chamados?acao=historico&id=' + encodeURIComponent(chamadoAtualId), {
      credentials: 'same-origin'
    })
    .then(function(r){ return r.json(); })
    .then(function(res){
      if(res.status === 'ok' && res.data){
        renderHistorico(res.data.historico || []);
      } else {
        if(target){ target.innerHTML = '<div class="alert alert-danger py-2 mb-0">Não foi possível carregar o histórico.</div>'; }
      }
    })
    .catch(function(){
      if(target){ target.innerHTML = '<div class="alert alert-danger py-2 mb-0">Falha na comunicação com o servidor.</div>'; }
    });
  });

  // Funções para ações dos chamados
  window.atualizarStatusChamado = function(chamadoId, novoStatus) {
    if (!confirm('Tem certeza que deseja alterar o status do chamado para "' + novoStatus + '"?')) {
      return;
    }

    fetch('<?php echo BASE_URL; ?>api/chamados/' + chamadoId + '/status', {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        status: novoStatus,
        _csrf: getCsrfToken()
      }),
      credentials: 'same-origin'
    })
    .then(function(r){ return r.json(); })
    .then(function(res){
      if(res.status === 'ok'){
        mostrarAlerta('Status do chamado atualizado com sucesso!', 'success');
        
        // Fechar modal
        if(modal && modal.hide){
          modal.hide();
        } else {
          modalEl.style.display = 'none';
          modalEl.classList.remove('show');
          document.body.classList.remove('modal-open');
          var backdrop = document.getElementById('modalBackdrop');
          if(backdrop) backdrop.remove();
        }
        
        setTimeout(function(){ location.reload(); }, 1500);
      } else {
        mostrarAlerta('Erro ao atualizar status: ' + (res.msg || 'Erro desconhecido'), 'danger');
      }
    })
    .catch(function(){
      mostrarAlerta('Falha na comunicação com o servidor.', 'danger');
    });
  };

  window.adicionarComentarioChamado = function(chamadoId) {
    var comentario = prompt('Digite seu comentário:');
    if (!comentario || !comentario.trim()) {
      return;
    }

    fetch('<?php echo BASE_URL; ?>api/chamados/' + chamadoId + '/comentario', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        comentario: comentario.trim(),
        _csrf: getCsrfToken()
      }),
      credentials: 'same-origin'
    })
    .then(function(r){ return r.json(); })
    .then(function(res){
      if(res.status === 'ok'){
        mostrarAlerta('Comentário adicionado com sucesso!', 'success');
        // Recarregar histórico se estiver visível
        var btn = document.getElementById('btnHistoricoChamado');
        if (btn && document.getElementById('historicoChamadoWrapper').style.display !== 'none') {
          btn.click();
        }
      } else {
        mostrarAlerta('Erro ao adicionar comentário: ' + (res.msg || 'Erro desconhecido'), 'danger');
      }
    })
    .catch(function(){
      mostrarAlerta('Falha na comunicação com o servidor.', 'danger');
    });
  };
})();
</script>
