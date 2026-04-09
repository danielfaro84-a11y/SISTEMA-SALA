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

<div class="modal fade" id="chamadoDetalheModal" tabindex="-1" aria-hidden="true">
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
          <div class="col-12">
            <button type="button" class="btn btn-outline-primary btn-sm" id="btnHistoricoChamado">Ver histórico completo</button>
            <div id="historicoChamadoWrapper" class="mt-3" style="display:none;">
              <h6 class="mb-2">Timeline de Atualizações</h6>
              <div id="historicoChamadoConteudo"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
  var modalEl = document.getElementById('chamadoDetalheModal');
  if(!modalEl || !window.bootstrap){ return; }
  var modal = new bootstrap.Modal(modalEl);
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

  document.querySelectorAll('.js-chamado-row').forEach(function(row){
    row.addEventListener('click', function(){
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
      modal.show();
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
})();
</script>
