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
        <h5 class="modal-title">Detalhes do Chamado</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-4"><strong>ID</strong><div id="smId">-</div></div>
          <div class="col-md-4"><strong>Categoria</strong><div id="smCategoria">-</div></div>
          <div class="col-md-4"><strong>Setor Responsável</strong><div id="smSetor">-</div></div>
          <div class="col-md-6"><strong>Sala Solicitada</strong><div id="smSala">-</div></div>
          <div class="col-md-6"><strong>Equipamento</strong><div id="smEquipamento">-</div></div>
          <div class="col-md-4"><strong>Solicitante</strong><div id="smUsuario">-</div></div>
          <div class="col-md-4"><strong>Status</strong><div id="smStatus">-</div></div>
          <div class="col-md-4"><strong>Data/Hora</strong><div id="smDataHora">-</div></div>
          <div class="col-12"><strong>Descrição</strong><div id="smDescricao" class="text-muted" style="white-space:pre-wrap;"></div></div>
          <div class="col-12">
            <button type="button" class="btn btn-outline-primary btn-sm" id="btnHistoricoSetorChamado">Ver histórico completo</button>
            <div id="historicoSetorChamadoWrapper" class="mt-3" style="display:none;">
              <h6 class="mb-2">Timeline de Atualizações</h6>
              <div id="historicoSetorChamadoConteudo"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
  var modalEl = document.getElementById('chamadoSetorDetalheModal');
  var modal = (modalEl && window.bootstrap) ? new bootstrap.Modal(modalEl) : null;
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

  document.querySelectorAll('.js-chamado-row').forEach(function(row){
    row.addEventListener('click', function(e){
      if(e.target.closest('.js-no-modal')){
        return;
      }
      chamadoAtualId = parseInt(row.dataset.id || '0', 10);
      fill('smId', row.dataset.id);
      fill('smCategoria', row.dataset.categoria);
      fill('smSetor', row.dataset.setor);
      fill('smSala', row.dataset.sala);
      fill('smEquipamento', row.dataset.equipamento);
      fill('smUsuario', row.dataset.usuario);
      fill('smStatus', row.dataset.status);
      fill('smDataHora', (row.dataset.data || '-') + ' ' + (row.dataset.hora || ''));
      fill('smDescricao', row.dataset.descricao);
      var wrap = document.getElementById('historicoSetorChamadoWrapper');
      if(wrap){ wrap.style.display = 'none'; }
      renderHistorico([]);
      modal && modal.show();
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

  document.querySelectorAll('.js-atualizar').forEach(function(btn){
    btn.addEventListener('click', function(){
      var id = this.getAttribute('data-id');
      var statusEl = byId(id);
      if(!statusEl){ return; }

      var status = statusEl.value;
      var comentario = prompt('Comentário da atualização (opcional):', '');
      if(comentario === null){ return; }

      fetch('<?php echo BASE_URL; ?>api/chamados', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'acao=atualizar&id=' + encodeURIComponent(id) + '&status=' + encodeURIComponent(status) + '&comentario=' + encodeURIComponent(comentario)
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
  });
})();
</script>