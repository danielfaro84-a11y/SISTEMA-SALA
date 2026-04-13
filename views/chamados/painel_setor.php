<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0"><?php echo htmlspecialchars($titulo ?? 'Painel de Chamados'); ?></h3>
  <a class="btn btn-primary btn-sm" href="<?php echo BASE_URL; ?>chamados/abrir">Abrir Chamado</a>
</div>

<div class="table-responsive">
  <table class="table table-hover align-middle datatable">
    <thead>
      <tr>
        <th>Categoria</th>
        <th>Setor</th>
        <th>Sala Solicitada</th>
        <th>Equipamento</th>
        <th>Solicitante</th>
        <th>Status</th>
        <th>Descrição</th>
        <th>Ação</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach (($chamados ?? []) as $c): ?>
      <?php
        $st = $c['status'] ?? '';
        $badge = match($st) {
          'Aberto' => 'danger',
          'Em Andamento', 'Em andamento' => 'warning',
          'Resolvido' => 'success',
          default => 'secondary'
        };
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
          data-data="<?php echo htmlspecialchars((string) format_date_br($c['data_abertura'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
          data-hora="<?php echo htmlspecialchars((string) format_time_br($c['data_abertura'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
          style="cursor:pointer;">
        <td><?php echo htmlspecialchars($c['categoria'] ?? 'Não informado'); ?></td>
        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($c['setor_responsavel'] ?? '-'); ?></span></td>
        <td><?php echo htmlspecialchars($c['nome_sala'] ?? 'Não informado'); ?></td>
        <td><?php echo htmlspecialchars($c['equipamento'] ?? 'Não se aplica'); ?></td>
        <td><?php echo htmlspecialchars($c['usuario'] ?? '-'); ?></td>
        <td><span class="badge bg-<?php echo $badge; ?>"><?php echo htmlspecialchars($st); ?></span></td>
        <td class="text-muted" style="max-width:320px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?php echo htmlspecialchars($c['descricao'] ?? ''); ?></td>
        <td style="min-width:220px;">
          <div class="d-flex gap-2 js-no-modal">
            <button class="btn btn-sm btn-outline-secondary js-ver-descricao" data-id="<?php echo (int) $c['id']; ?>">Ver descrição</button>
            <select class="form-select form-select-sm js-status" data-id="<?php echo (int) $c['id']; ?>">
              <option value="Pendente" <?php echo (($st === 'Pendente') ? 'selected' : ''); ?>>Pendente</option>
              <option value="Em Andamento" <?php echo (($st === 'Em Andamento' || $st === 'Em andamento') ? 'selected' : ''); ?>>Em Andamento</option>
              <option value="Resolvido" <?php echo (($st === 'Resolvido') ? 'selected' : ''); ?>>Resolvido</option>
            </select>
            <button class="btn btn-sm btn-primary js-atualizar" data-id="<?php echo (int) $c['id']; ?>">Salvar</button>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="modal fade" id="chamadoSetorDetalheModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detalhes do Chamado #<span id="smIdHeader">-</span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3 mb-4 pb-3 border-bottom">
          <div class="col-md-3"><div class="small text-muted">ID</div><strong id="smId">-</strong></div>
          <div class="col-md-3"><div class="small text-muted">Categoria</div><strong id="smCategoria">-</strong></div>
          <div class="col-md-3"><div class="small text-muted">Setor</div><strong id="smSetor">-</strong></div>
          <div class="col-md-3"><div class="small text-muted">Status</div><div id="smStatus" class="mt-1">-</div></div>
          <div class="col-md-6"><div class="small text-muted">Sala</div><strong id="smSala">-</strong></div>
          <div class="col-md-6"><div class="small text-muted">Equipamento</div><strong id="smEquipamento">-</strong></div>
          <div class="col-md-6"><div class="small text-muted">Solicitante</div><strong id="smUsuario">-</strong></div>
          <div class="col-md-6"><div class="small text-muted">Data/Hora</div><strong id="smDataHora">-</strong></div>
        </div>

        <div class="mb-4">
          <h6 class="mb-2">Descrição do Problema</h6>
          <div id="smDescricao" class="alert alert-info" style="white-space:pre-wrap;word-break:break-word;min-height:80px;"></div>
        </div>

        <div class="mt-4 pt-3 border-top">
          <button type="button" class="btn btn-sm btn-outline-primary" id="btnHistoricoSetorChamado">
            <i class="bi bi-clock-history"></i> Ver histórico e atualizações
          </button>
          <div id="historicoSetorChamadoWrapper" class="mt-3" style="display:none;">
            <h6 class="mb-3">Timeline de Atualizações</h6>
            <div id="historicoSetorChamadoConteudo"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
  var chamadoAtualId = 0;
  var modal = null;

  function escapeHtml(value){
    return String(value || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function getOrCreateModal(){
    if(!modal){
      var modalEl = document.getElementById('chamadoSetorDetalheModal');
      if(modalEl && window.bootstrap && window.bootstrap.Modal){
        modal = new window.bootstrap.Modal(modalEl);
      }
    }
    return modal;
  }

  function openModalFallback(){
    var modalEl = document.getElementById('chamadoSetorDetalheModal');
    if(!modalEl){ return; }

    modalEl.style.display = 'block';
    modalEl.classList.add('show');
    modalEl.removeAttribute('aria-hidden');
    modalEl.setAttribute('aria-modal', 'true');
    document.body.classList.add('modal-open');

    if(!document.getElementById('chamadoSetorBackdrop')){
      var backdrop = document.createElement('div');
      backdrop.id = 'chamadoSetorBackdrop';
      backdrop.className = 'modal-backdrop fade show';
      backdrop.addEventListener('click', closeModalFallback);
      document.body.appendChild(backdrop);
    }
  }

  function closeModalFallback(){
    var modalEl = document.getElementById('chamadoSetorDetalheModal');
    if(modalEl){
      modalEl.style.display = 'none';
      modalEl.classList.remove('show');
      modalEl.setAttribute('aria-hidden', 'true');
      modalEl.removeAttribute('aria-modal');
    }

    document.body.classList.remove('modal-open');
    var backdrop = document.getElementById('chamadoSetorBackdrop');
    if(backdrop){
      backdrop.remove();
    }
  }

  function fill(id, value){
    var el = document.getElementById(id);
    if(el){ el.textContent = value || '-'; }
  }

  function fillStatus(value){
    var statusEl = document.getElementById('smStatus');
    if(!statusEl) return;
    
    var badgeClass = 'secondary';
    if(value === 'Aberto') badgeClass = 'danger';
    else if(value === 'Em Andamento' || value === 'Em andamento') badgeClass = 'warning';
    else if(value === 'Resolvido') badgeClass = 'success';
    
    statusEl.innerHTML = '<span class="badge bg-' + badgeClass + '">' + escapeHtml(value) + '</span>';
  }

  function renderHistorico(items){
    var target = document.getElementById('historicoSetorChamadoConteudo');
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

  function abrirDetalhesDoRow(row){
    chamadoAtualId = parseInt(row.dataset.id || '0', 10);
    fill('smIdHeader', row.dataset.id);
    fill('smId', row.dataset.id);
    fill('smCategoria', row.dataset.categoria);
    fill('smSetor', row.dataset.setor);
    fill('smSala', row.dataset.sala);
    fill('smEquipamento', row.dataset.equipamento);
    fill('smUsuario', row.dataset.usuario);
    fillStatus(row.dataset.status);
    fill('smDataHora', (row.dataset.data || '-') + ' ' + (row.dataset.hora || ''));
    fill('smDescricao', row.dataset.descricao);

    var wrap = document.getElementById('historicoSetorChamadoWrapper');
    if(wrap){ wrap.style.display = 'none'; }
    renderHistorico([]);

    var m = getOrCreateModal();
    if(m){
      m.show();
    } else {
      openModalFallback();
    }
  }

  // Delegação de eventos para continuar funcionando após re-render do DataTables.
  document.addEventListener('click', function(e){
    var row = e.target.closest('.js-chamado-row');
    if(!row){
      return;
    }

    if(e.target.closest('.js-no-modal')){
      return;
    }

    abrirDetalhesDoRow(row);
  });

  document.addEventListener('click', function(e){
    var btnVer = e.target.closest('.js-ver-descricao');
    if(!btnVer){
      return;
    }

    var row = btnVer.closest('.js-chamado-row');
    if(!row){
      return;
    }

    abrirDetalhesDoRow(row);
  });

  document.querySelectorAll('#chamadoSetorDetalheModal .btn-close').forEach(function(btn){
    btn.addEventListener('click', function(){
      if(!window.bootstrap || !window.bootstrap.Modal){
        closeModalFallback();
      }
    });
  });

  document.getElementById('btnHistoricoSetorChamado').addEventListener('click', function(){
    if(!chamadoAtualId){ return; }

    var wrap = document.getElementById('historicoSetorChamadoWrapper');
    var target = document.getElementById('historicoSetorChamadoConteudo');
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

  function byId(id){
    return document.querySelector('.js-status[data-id="' + id + '"]');
  }

  document.addEventListener('click', function(e){
    var btn = e.target.closest('.js-atualizar');
    if(!btn){
      return;
    }

    var id = btn.getAttribute('data-id');
    var statusEl = byId(id);
    if(!statusEl){ return; }

    var status = statusEl.value;
    var comentario = prompt('Comentário da atualização (opcional):', '');
    if(comentario === null){ return; }

    fetch('<?php echo BASE_URL; ?>api/chamados', {
      method: 'POST',
      credentials: 'same-origin',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'acao=atualizar&id=' + encodeURIComponent(id) + '&status=' + encodeURIComponent(status) + '&comentario=' + encodeURIComponent(comentario) + '&_csrf=' + encodeURIComponent('<?php echo csrf_token(); ?>')
    })
    .then(function(r){ return r.json(); })
    .then(function(res){
      if(res.status === 'ok'){
        Swal.fire('Sucesso', res.msg, 'success').then(function(){ location.reload(); });
      } else {
        Swal.fire('Erro', res.msg || 'Falha ao atualizar chamado', 'error');
      }
    })
    .catch(function(){
      Swal.fire('Erro', 'Falha de comunicação com o servidor.', 'error');
    });
  });
})();
</script>