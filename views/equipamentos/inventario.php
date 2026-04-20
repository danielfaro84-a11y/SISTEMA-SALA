<?php
$resumo = $resumo ?? ['total' => 0, 'ok' => 0, 'local_errado' => 0, 'com_problema' => 0];
$verificacoes = $verificacoes ?? [];
?>

<!-- ── Cards de resumo do dia ──────────────────────────────────────────────── -->
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Bate Inventário</h3>
  <span class="text-muted small">Verificações de hoje: <strong><?php echo (int)$resumo['total']; ?></strong></span>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="card text-center border-0 shadow-sm h-100">
      <div class="card-body py-3">
        <div class="fs-2 fw-bold text-primary"><?php echo (int)$resumo['total']; ?></div>
        <div class="small text-muted mt-1">Verificados hoje</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card text-center border-0 shadow-sm h-100">
      <div class="card-body py-3">
        <div class="fs-2 fw-bold text-success"><?php echo (int)$resumo['ok']; ?></div>
        <div class="small text-muted mt-1">OK (local + funcionando)</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card text-center border-0 shadow-sm h-100">
      <div class="card-body py-3">
        <div class="fs-2 fw-bold text-warning"><?php echo (int)$resumo['local_errado']; ?></div>
        <div class="small text-muted mt-1">Local divergente</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card text-center border-0 shadow-sm h-100">
      <div class="card-body py-3">
        <div class="fs-2 fw-bold text-danger"><?php echo (int)$resumo['com_problema']; ?></div>
        <div class="small text-muted mt-1">Com problema</div>
      </div>
    </div>
  </div>
</div>

<!-- ── Painel de leitura ───────────────────────────────────────────────────── -->
<div class="row g-4">

  <!-- Coluna esquerda: entrada de patrimônio -->
  <div class="col-lg-5">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-header bg-uninassau text-white fw-semibold">
        <i class="bi bi-upc-scan me-2"></i>Ler Patrimônio
      </div>
      <div class="card-body">
        <p class="text-muted small mb-3">Posicione o cursor no campo abaixo e escaneie o código de barras, ou digite o número de patrimônio manualmente.</p>
        <div class="input-group input-group-lg mb-3">
          <input type="text"
                 id="inputPatrimonio"
                 class="form-control fw-bold"
                 placeholder="Escaneie ou digite o patrimônio…"
                 autocomplete="off"
                 autofocus>
          <button class="btn btn-primary" id="btnBuscarPatrimonio" type="button">
            Buscar
          </button>
        </div>
        <div id="erroPatrimonio" class="alert alert-danger d-none py-2"></div>
      </div>
    </div>
  </div>

  <!-- Coluna direita: card de confirmação (oculto até buscar) -->
  <div class="col-lg-7">
    <div id="cardConfirmacao" class="card shadow-sm border-0 d-none">
      <div class="card-header bg-primary text-white fw-semibold d-flex justify-content-between align-items-center">
        <span><i class="bi bi-patch-check me-2"></i>Confirmar Verificação</span>
        <span class="badge bg-white text-primary fs-6" id="cfPatrimonio"></span>
      </div>
      <div class="card-body">

        <!-- Dados cadastrais do equipamento -->
        <div class="row g-2 mb-3">
          <div class="col-sm-6">
            <div class="text-muted small">Equipamento</div>
            <div class="fw-semibold" id="cfNome">—</div>
          </div>
          <div class="col-sm-6">
            <div class="text-muted small">Tipo</div>
            <div id="cfTipo">—</div>
          </div>
          <div class="col-sm-6">
            <div class="text-muted small">Marca / Modelo</div>
            <div id="cfMarcaModelo">—</div>
          </div>
          <div class="col-sm-6">
            <div class="text-muted small">Nº Série</div>
            <div id="cfSerie">—</div>
          </div>
        </div>

        <hr>

        <!-- Local cadastrado destacado -->
        <div class="alert alert-info py-2 mb-3 d-flex align-items-center gap-2">
          <i class="bi bi-geo-alt-fill fs-5 text-info"></i>
          <div>
            <div class="text-muted small">Local cadastrado</div>
            <div class="fw-bold fs-6" id="cfSala">—</div>
          </div>
        </div>

        <!-- Formulário de verificação -->
        <form id="formVerificacao">
          <input type="hidden" id="cfEquipamentoId" name="equipamento_id" value="">

          <!-- 1. Está no local? -->
          <div class="mb-3">
            <label class="form-label fw-semibold">O equipamento está no local cadastrado?</label>
            <div class="d-flex gap-3">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="local_confirmado" id="localSim" value="1" checked>
                <label class="form-check-label text-success fw-semibold" for="localSim">✔ Sim, está aqui</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="local_confirmado" id="localNao" value="0">
                <label class="form-check-label text-danger fw-semibold" for="localNao">✘ Não, está em outro local</label>
              </div>
            </div>
          </div>

          <!-- Campo de local alternativo (aparece só quando Não) -->
          <div id="grupoLocalAtual" class="mb-3 d-none">
            <label class="form-label">Qual o local atual do equipamento?</label>
            <input type="text" class="form-control" id="localAtual" name="local_atual" placeholder="Ex.: Sala 203-B" maxlength="200">
          </div>

          <!-- 2. Status verificado -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Status do equipamento</label>
            <select class="form-select" id="statusVerificado" name="status_verificado" required>
              <option value="Funcionando" selected>✔ Funcionando</option>
              <option value="Com Defeito">✘ Com Defeito</option>
              <option value="Em Manutenção">🔧 Em Manutenção</option>
            </select>
          </div>

          <!-- 3. Observação -->
          <div class="mb-4">
            <label class="form-label">Observação <span class="text-muted">(opcional)</span></label>
            <textarea class="form-control" id="observacao" name="observacao" rows="2" maxlength="500"
                      placeholder="Danos visíveis, informações adicionais…"></textarea>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success flex-grow-1" id="btnSalvar">
              <span id="btnSalvarSpinner" class="spinner-border spinner-border-sm d-none me-2" role="status"></span>
              Confirmar Verificação
            </button>
            <button type="button" class="btn btn-outline-secondary" id="btnCancelarVerificacao">Cancelar</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Placeholder enquanto nenhum equipamento está carregado -->
    <div id="placeholderConfirmacao" class="card border-dashed shadow-sm border-0">
      <div class="card-body text-center text-muted py-5">
        <div class="fs-1 mb-3">📷</div>
        <p class="mb-0">Escaneie ou digite um número de patrimônio para exibir os dados do equipamento aqui.</p>
      </div>
    </div>
  </div>
</div>

<!-- ── Histórico do dia ────────────────────────────────────────────────────── -->
<div class="card shadow-sm border-0 mt-4">
  <div class="card-header bg-light fw-semibold d-flex justify-content-between align-items-center">
    <span>Verificações de Hoje</span>
    <button class="btn btn-sm btn-outline-secondary" id="btnAtualizarHistorico">↻ Atualizar</button>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 datatable" id="tabelaHistorico">
        <thead class="table-light">
          <tr>
            <th>Patrimônio</th>
            <th>Equipamento</th>
            <th>Tipo</th>
            <th>Local Cadastrado</th>
            <th>Local OK?</th>
            <th>Status Verificado</th>
            <th>Verificador</th>
            <th>Hora</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($verificacoes as $v): ?>
          <?php
            $localOk = (bool)(int)$v['local_confirmado'];
            $statusV = $v['status_verificado'] ?? '';
            $badgeStatus = match(true) {
              $statusV === 'Funcionando'    => 'success',
              $statusV === 'Com Defeito'    => 'danger',
              default                       => 'warning',
            };
            $hora = date('H:i', strtotime($v['verificado_em'] ?? 'now'));
          ?>
          <tr>
            <td class="fw-semibold"><?php echo htmlspecialchars($v['numero_patrimonio'] ?? '—'); ?></td>
            <td><?php echo htmlspecialchars($v['equip_nome'] ?? '—'); ?></td>
            <td><span class="badge rounded-pill bg-uninassau-light text-uninassau"><?php echo htmlspecialchars($v['equip_tipo'] ?? '—'); ?></span></td>
            <td><?php echo htmlspecialchars($v['nome_sala'] ?? '—'); ?></td>
            <td>
              <?php if ($localOk): ?>
                <span class="badge bg-success">Sim</span>
              <?php else: ?>
                <span class="badge bg-warning text-dark" title="<?php echo htmlspecialchars($v['local_atual'] ?? ''); ?>">
                  Não &nbsp;<small><?php echo htmlspecialchars($v['local_atual'] ?? ''); ?></small>
                </span>
              <?php endif; ?>
            </td>
            <td><span class="badge bg-<?php echo $badgeStatus; ?>"><?php echo htmlspecialchars($statusV); ?></span></td>
            <td><?php echo htmlspecialchars($v['verificador'] ?? '—'); ?></td>
            <td><?php echo htmlspecialchars($hora); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
(function () {
  'use strict';

  function getBaseUrl()   { return (window.APP_CONFIG && window.APP_CONFIG.baseUrl)   || '/sistema_salas_v3_avancado/'; }
  function getCsrfToken() { return (window.APP_CONFIG && window.APP_CONFIG.csrfToken) || ''; }
  var equipAtualId = 0;

  // ── Elementos ──────────────────────────────────────────────────────────────
  var inputPatrimonio       = document.getElementById('inputPatrimonio');
  var btnBuscar             = document.getElementById('btnBuscarPatrimonio');
  var erroDiv               = document.getElementById('erroPatrimonio');
  var cardConf              = document.getElementById('cardConfirmacao');
  var placeholder           = document.getElementById('placeholderConfirmacao');
  var formVerif             = document.getElementById('formVerificacao');
  var localNaoRadio         = document.getElementById('localNao');
  var localSimRadio         = document.getElementById('localSim');
  var grupoLocalAtual       = document.getElementById('grupoLocalAtual');
  var btnCancelar           = document.getElementById('btnCancelarVerificacao');
  var btnSalvar             = document.getElementById('btnSalvar');
  var btnSalvarSpinner      = document.getElementById('btnSalvarSpinner');
  var btnAtualizar          = document.getElementById('btnAtualizarHistorico');

  function mostrarErro(msg) {
    erroDiv.textContent = msg;
    erroDiv.classList.remove('d-none');
  }

  function limparErro() {
    erroDiv.classList.add('d-none');
    erroDiv.textContent = '';
  }

  function set(id, val) {
    var el = document.getElementById(id);
    if (el) el.textContent = val || '—';
  }

  // ── Toggle campo "local atual" ─────────────────────────────────────────────
  function atualizarCampoLocal() {
    var nao = document.querySelector('input[name="local_confirmado"]:checked')?.value === '0';
    grupoLocalAtual.classList.toggle('d-none', !nao);
    document.getElementById('localAtual').required = nao;
  }
  localSimRadio.addEventListener('change', atualizarCampoLocal);
  localNaoRadio.addEventListener('change', atualizarCampoLocal);

  // ── Buscar patrimônio ──────────────────────────────────────────────────────
  function buscarPatrimonio() {
    var patrimonio = inputPatrimonio.value.trim();
    if (!patrimonio) {
      mostrarErro('Digite ou escaneie um número de patrimônio.');
      return;
    }
    limparErro();
    btnBuscar.disabled = true;
    btnBuscar.textContent = 'Buscando…';

    fetch(getBaseUrl() + 'api/inventario?patrimonio=' + encodeURIComponent(patrimonio))
      .then(function (r) { return r.json(); })
      .then(function (resp) {
        btnBuscar.disabled = false;
        btnBuscar.textContent = 'Buscar';

        if (resp.status !== 'ok') {
          mostrarErro(resp.msg || 'Equipamento não encontrado.');
          cardConf.classList.add('d-none');
          placeholder.classList.remove('d-none');
          equipAtualId = 0;
          return;
        }

        var d = resp.data;
        equipAtualId = d.id;

        // Preenche card
        set('cfPatrimonio',   d.numero_patrimonio || '—');
        set('cfNome',         d.nome);
        set('cfTipo',         d.tipo);
        set('cfMarcaModelo',  [d.marca, d.modelo].filter(Boolean).join(' / ') || '—');
        set('cfSerie',        d.numero_serie || '—');
        set('cfSala',         d.nome_sala || 'Sem sala vinculada');
        document.getElementById('cfEquipamentoId').value = d.id;

        // Reseta formulário
        formVerif.reset();
        atualizarCampoLocal();

        // Mostra card, oculta placeholder
        placeholder.classList.add('d-none');
        cardConf.classList.remove('d-none');

        // Foco no select de status para facilitar uso rápido
        document.getElementById('statusVerificado').focus();
      })
      .catch(function () {
        btnBuscar.disabled = false;
        btnBuscar.textContent = 'Buscar';
        mostrarErro('Erro de comunicação. Verifique a conexão.');
      });
  }

  // Busca ao pressionar Enter no campo
  inputPatrimonio.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      buscarPatrimonio();
    }
  });
  btnBuscar.addEventListener('click', buscarPatrimonio);

  // Foco automático ao carregar a página
  inputPatrimonio.focus();

  // ── Cancelar verificação ───────────────────────────────────────────────────
  btnCancelar.addEventListener('click', function () {
    cardConf.classList.add('d-none');
    placeholder.classList.remove('d-none');
    inputPatrimonio.value = '';
    limparErro();
    equipAtualId = 0;
    inputPatrimonio.focus();
  });

  // ── Salvar verificação ─────────────────────────────────────────────────────
  formVerif.addEventListener('submit', function (e) {
    e.preventDefault();

    if (equipAtualId <= 0) return;

    var localConf       = document.querySelector('input[name="local_confirmado"]:checked')?.value || '1';
    var localAtualVal   = document.getElementById('localAtual').value.trim();
    var statusVerif     = document.getElementById('statusVerificado').value;
    var obs             = document.getElementById('observacao').value.trim();

    if (localConf === '0' && !localAtualVal) {
      if (typeof Swal !== 'undefined') {
        Swal.fire({ icon: 'warning', title: 'Atenção', text: 'Informe o local atual do equipamento.', confirmButtonColor: '#e74c3c' });
      } else {
        mostrarAlerta('Informe o local atual do equipamento.', 'warning');
      }
      document.getElementById('localAtual').focus();
      return;
    }

    btnSalvar.disabled = true;
    btnSalvarSpinner.classList.remove('d-none');

    var body = new URLSearchParams({
      _csrf:             getCsrfToken(),
      acao:              'registrar',
      equipamento_id:    equipAtualId,
      local_confirmado:  localConf,
      local_atual:       localAtualVal,
      status_verificado: statusVerif,
      observacao:        obs,
    });

    fetch(getBaseUrl() + 'api/inventario', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: body.toString(),
    })
      .then(function (r) { return r.json(); })
      .then(function (resp) {
        btnSalvar.disabled = false;
        btnSalvarSpinner.classList.add('d-none');

        if (resp.status === 'ok') {
          if (typeof Swal !== 'undefined') {
            Swal.fire({
              icon: 'success',
              title: 'Verificação registrada!',
              text: 'Escaneie o próximo patrimônio.',
              timer: 2000,
              showConfirmButton: false,
            }).then(function () { proximaVerificacao(); });
          } else {
            mostrarAlerta('Verificação registrada!', 'success');
            proximaVerificacao();
          }
        } else {
          if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'error', title: 'Erro', text: resp.msg || 'Erro ao registrar.' });
          } else {
            mostrarAlerta(resp.msg || 'Erro ao registrar.', 'danger');
          }
        }
      })
      .catch(function () {
        btnSalvar.disabled = false;
        btnSalvarSpinner.classList.add('d-none');
        if (typeof Swal !== 'undefined') {
          Swal.fire({ icon: 'error', title: 'Erro', text: 'Falha de comunicação.' });
        } else {
          mostrarAlerta('Falha de comunicação.', 'danger');
        }
      });
  });

  function proximaVerificacao() {
    cardConf.classList.add('d-none');
    placeholder.classList.remove('d-none');
    inputPatrimonio.value = '';
    limparErro();
    equipAtualId = 0;
    inputPatrimonio.focus();
    // Recarrega lista de hoje (sem jQuery DataTables re-init)
    window.location.reload();
  }

  // ── Botão atualizar histórico ──────────────────────────────────────────────
  btnAtualizar.addEventListener('click', function () {
    window.location.reload();
  });

})();
</script>
