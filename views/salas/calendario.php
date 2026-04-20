<?php /* View: calendário – dados fornecidos pelo SalaController */ ?>

<!-- FullCalendar CSS e JS otimizados -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/@fullcalendar/bootstrap5@6.1.10/index.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/bootstrap5@6.1.10/index.global.min.js"></script>

<style>
/* Estilos ajustados para a paleta institucional */
#calendar {
  background: #ffffff;
  border: 1px solid rgba(31, 52, 100, 0.12);
  border-radius: 12px;
  box-shadow: 0 12px 28px rgba(31, 52, 100, 0.12);
  font-family: 'Montserrat', Arial, sans-serif;
}

.fc {
  font-family: 'Montserrat', Arial, sans-serif;
}

.fc-header-toolbar {
  background: linear-gradient(90deg, rgba(31, 52, 100, 0.05), rgba(255, 213, 0, 0.14));
  border-bottom: 1px solid rgba(31, 52, 100, 0.12);
    padding: 12px 16px;
    margin-bottom: 0 !important;
}

.fc-toolbar-title {
    font-size: 1.5rem;
  font-weight: 700;
  color: var(--brand-blue);
}

.fc-button {
  background: #ffffff !important;
  border: 1px solid rgba(31, 52, 100, 0.16) !important;
  color: var(--brand-blue) !important;
  border-radius: 8px !important;
  font-weight: 700 !important;
    padding: 6px 12px !important;
    transition: all 0.2s ease !important;
}

.fc-button:hover {
  background: rgba(255, 213, 0, 0.16) !important;
  border-color: var(--brand-yellow) !important;
}

.fc-button-active {
  background: var(--brand-blue) !important;
  border-color: var(--brand-blue) !important;
  color: white !important;
}

.fc-daygrid-day {
  border-right: 1px solid rgba(31, 52, 100, 0.08);
}

.fc-daygrid-day:last-child {
    border-right: none;
}

.fc-col-header-cell {
  background: linear-gradient(90deg, rgba(70, 113, 225, 0.95), rgba(57, 102, 187, 0.95));
  border-bottom: 1px solid rgba(31, 52, 100, 0.18);
    font-weight: 600;
  color: #ffffff;
    padding: 8px 4px;
}

.fc-day-today {
  background: rgba(75, 139, 245, 0.14) !important;
}

.reserva-confirmada {
    border-radius: 6px !important;
    border: 2px solid #3a76d1 !important;
    box-shadow: 0 12px 24px rgba(57, 102, 187, 0.18) !important;
    background-clip: padding-box !important;
}

.reserva-confirmada.reserva-manutencao {
    border-color: rgba(255, 160, 0, 0.95) !important;
    background-color: rgba(255, 193, 7, 0.92) !important;
    color: #1f2a3d !important;
    box-shadow: 0 12px 24px rgba(255, 160, 0, 0.24) !important;
}

.reserva-manutencao {
    border-color: rgba(255, 160, 0, 0.95) !important;
}

.fc-event.disponibilidade-manutencao {
    border: 1px dashed rgba(255, 193, 7, 0.7) !important;
}

.disponibilidade-livre {
    opacity: 0.35;
    border-radius: 4px;
}
.disponibilidade-manutencao {
    opacity: 0.35;
    border-style: dashed !important;
    border-color: rgba(255, 193, 7, 0.7) !important;
}

.fc-event {
    border-radius: 6px;
    font-size: 0.86rem;
    padding: 4px 6px;
}

.fc-event-main {
    font-weight: 600;
}

/* Tooltips melhorados */
.fc-event:hover {
    transform: scale(1.02);
  box-shadow: 0 10px 22px rgba(31, 52, 100, 0.16);
}

/* Responsividade */
@media (max-width: 768px) {
    .fc-header-toolbar {
        flex-direction: column;
        gap: 8px;
    }

    .fc-toolbar-title {
        font-size: 1.25rem;
    }
}

/* Animações suaves */
.fc-view-harness {
    transition: all 0.3s ease;
}

/* Estilo para o seletor de visualização */
#viewSelect {
  border: 1px solid rgba(31, 52, 100, 0.16);
  border-radius: 8px;
    padding: 4px 8px;
    background: white;
    font-size: 0.875rem;
  color: var(--brand-blue);
}

/* Botões de navegação melhorados */
.btn-nav {
  background: #ffffff;
  border: 1px solid rgba(31, 52, 100, 0.16);
  color: var(--brand-blue);
    padding: 6px 12px;
  border-radius: 8px;
  font-weight: 700;
    transition: all 0.2s ease;
}

.btn-nav:hover {
  background: rgba(255, 213, 0, 0.18);
  border-color: var(--brand-yellow);
}

.calendar-legend-swatch {
  width: 20px;
  height: 20px;
  border-radius: 3px;
}

.calendar-legend-swatch.reservado {
  background-color: #4b8bf5;
}

.calendar-legend-swatch.disponivel {
  background-color: #39b47a;
  opacity: 0.45;
}

.calendar-legend-swatch.manutencao {
  background-color: #ffc107;
  opacity: 0.45;
  border: 1px dashed rgba(44, 62, 80, 0.2);
}
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white border-bottom-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0 text-primary">
                            <i class="fas fa-calendar-alt me-2"></i>Calendário de Reservas
                        </h3>
                        <div class="d-flex gap-2">
                            <button class="btn btn-nav btn-sm" onclick="calendar.prev()">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button class="btn btn-nav btn-sm" onclick="calendar.today()">Hoje</button>
                            <button class="btn btn-nav btn-sm" onclick="calendar.next()">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                            <button class="btn btn-nav btn-sm" id="btnRefreshCalendar" type="button" title="Atualizar calendário">
                                <i class="fas fa-sync-alt"></i> Atualizar
                            </button>
                            <select class="form-select form-select-sm" id="viewSelect" onchange="calendar.changeView(this.value)">
                                <option value="dayGridMonth">📅 Mês</option>
                                <option value="timeGridWeek" selected>📊 Semana</option>
                                <option value="timeGridDay">📆 Dia</option>
                                <option value="listWeek">📋 Lista</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div id="calendar" style="min-height: 700px;"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Legendas e Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Status das Reservas</h6>
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center">
                                  <div class="calendar-legend-swatch reservado me-2"></div>
                                    <span>Reservado - Reserva confirmada</span>
                                </div>
                                <div class="d-flex align-items-center">
                                  <div class="calendar-legend-swatch disponivel me-2"></div>
                                    <span>Disponível - Horário livre</span>
                                </div>
                                <div class="d-flex align-items-center">
                                  <div class="calendar-legend-swatch manutencao me-2"></div>
                                    <span>Manutenção - Sala em manutenção (fundo amarelo)</span>
                                </div>
                                <div class="d-flex align-items-center">
                                  <div class="calendar-legend-swatch manutencao me-2"></div>
                                    <span>AC/TV - Problema técnico em ar-condicionado ou TV</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6>Dicas de Uso</h6>
                            <ul class="list-unstyled small">
                                <li><i class="fas fa-mouse-pointer text-primary me-1"></i> Clique em horários verdes para reservar</li>
                                <li><i class="fas fa-arrows-alt text-info me-1"></i> Arraste reservas para alterar horário</li>
                                <li><i class="fas fa-expand-arrows-alt text-warning me-1"></i> Redimensione reservas clicando nas bordas</li>
                                <li><i class="fas fa-info-circle text-secondary me-1"></i> Passe o mouse sobre eventos para detalhes</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-building me-2"></i>Salas Disponíveis
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <?php foreach($salas_arr as $sala): ?>
                            <div class="col-6">
                                <a href="<?php echo BASE_URL; ?>views/salas/detalhes.php?sala_id=<?php echo $sala['id']; ?>"
                                   class="btn btn-outline-primary btn-sm w-100 text-start">
                                    <i class="fas fa-door-open me-1"></i>
                                    <?php echo htmlspecialchars($sala['nome_sala']); ?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <hr>
                    <h6>Próximas Reservas</h6>
                    <ul id="upcomingReservations" class="list-group list-group-flush small" style="max-height: 260px; overflow-y: auto;">
                        <li class="list-group-item">Carregando...</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 11000;"></div>

<!-- Modal de edição/exclusão de reserva -->
<div class="modal fade" id="reservaModal" tabindex="-1" aria-labelledby="reservaModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="reservaModalTitle">Editar Reserva</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Sala</label>
          <p id="reservaModalSala" class="fw-bold"></p>
        </div>
        <div class="mb-3">
          <label class="form-label">Usuário</label>
          <p id="reservaModalUsuario" class="fw-bold"></p>
        </div>
        <div class="mb-3">
          <label class="form-label">Status</label>
          <p id="reservaModalStatus" class="fw-bold"></p>
        </div>
        <div class="mb-3">
          <label for="reservaModalInicio" class="form-label">Início</label>
          <input type="datetime-local" class="form-control" id="reservaModalInicio">
        </div>
        <div class="mb-3">
          <label for="reservaModalFim" class="form-label">Fim</label>
          <input type="datetime-local" class="form-control" id="reservaModalFim">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="btnExcluirReserva" class="btn btn-danger">Excluir</button>
        <button type="button" id="btnSalvarReserva" class="btn btn-primary">Salvar</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

<script>
var calendar;
var currentReservaEvent = null;
var reservaModal = null;
var notificationMode = 'toast'; // 'toast' or 'swal'

function initReservaModal(){
  if(!reservaModal && window.bootstrap && document.getElementById('reservaModal')){
    reservaModal = new bootstrap.Modal(document.getElementById('reservaModal'), {
      backdrop: 'static',
      keyboard: false
    });
  }
}

function showToast(message, type = 'success'){
  if(!document.getElementById('toastContainer')) return;

  var toastId = `toast-${Date.now()}`;
  var bgClass = type === 'success' ? 'bg-success' : type === 'error' ? 'bg-danger' : 'bg-info';

  var toastHtml = `
    <div id="${toastId}" class="toast align-items-center text-white ${bgClass} border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="3500">
      <div class="d-flex">
        <div class="toast-body">${message}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fechar"></button>
      </div>
    </div>
  `;

  document.getElementById('toastContainer').insertAdjacentHTML('beforeend', toastHtml);
  var toastEl = document.getElementById(toastId);
  var toast = new bootstrap.Toast(toastEl);
  toast.show();

  toastEl.addEventListener('hidden.bs.toast', function(){
    toastEl.remove();
  });
}

function notify(type, title, text){
  if(notificationMode === 'toast'){
    showToast(`${title}: ${text}`, type === 'error' ? 'error' : 'success');
    return;
  }
  Swal.fire({
    icon: type === 'error' ? 'error' : 'success',
    title: title,
    text: text,
    timer: 2500,
    showConfirmButton: type !== 'error'
  });
}

document.addEventListener('DOMContentLoaded', function(){
  initReservaModal();
  window.addEventListener('load', initReservaModal);
  var calendarEl = document.getElementById('calendar');
  calendar = new FullCalendar.Calendar(calendarEl, {
    themeSystem: 'bootstrap5',
    initialView: 'timeGridWeek',
    headerToolbar: false,
    locale: 'pt-br',
    timeZone: 'America/Sao_Paulo',
    slotMinTime: '08:00:00',
    slotMaxTime: '18:00:00',
    slotDuration: '00:30:00',
    slotLabelInterval: '01:00:00',
    height: 'auto',
    contentHeight: 650,
    aspectRatio: 1.8,
    expandRows: true,
    stickyHeaderDates: true,
    nowIndicator: true,
    dayMaxEvents: true,
    moreLinkClick: 'popover',

    events: function(fetchInfo, successCallback, failureCallback) {
      var cacheKey = fetchInfo.startStr + '_' + fetchInfo.endStr;
      if (window.calendarCache && window.calendarCache[cacheKey]) {
        successCallback(window.calendarCache[cacheKey]);
        return;
      }

      fetch('<?php echo BASE_URL; ?>api/reservas?start=' + encodeURIComponent(fetchInfo.startStr.split('T')[0]) + '&end=' + encodeURIComponent(fetchInfo.endStr.split('T')[0]))
        .then(response => response.json())
        .then(data => {
          if (!window.calendarCache) window.calendarCache = {};
          window.calendarCache[cacheKey] = data;
          successCallback(data);
        })
        .catch(error => {
          console.error('Erro ao carregar eventos:', error);
          failureCallback(error);
        });
    },

    editable: true,
    eventDurationEditable: true,
    dragRevertDuration: 300,
    eventResizableFromStart: true,

    selectConstraint: {
      startTime: '08:00',
      endTime: '18:00',
      daysOfWeek: [1, 2, 3, 4, 5]
    },
    businessHours: {
      daysOfWeek: [1, 2, 3, 4, 5],
      startTime: '08:00',
      endTime: '18:00'
    },

    selectable: true,
    selectMirror: true,
    unselectAuto: true,

    eventClick: function(info){
      if(info.event.extendedProps.tipo === 'disponibilidade'){
        return;
      }

      currentReservaEvent = info.event;
      const inicio = info.event.start.toISOString().slice(0,-1);
      const fim = info.event.end.toISOString().slice(0,-1);

      document.getElementById('reservaModalTitle').textContent = 'Editar ou Excluir Reserva';
      document.getElementById('reservaModalSala').textContent = info.event.extendedProps.sala;
      document.getElementById('reservaModalUsuario').textContent = info.event.extendedProps.usuario;
      document.getElementById('reservaModalStatus').textContent = info.event.extendedProps.status;
      document.getElementById('reservaModalInicio').value = inicio;
      document.getElementById('reservaModalFim').value = fim;
      initReservaModal();
      reservaModal && reservaModal.show();
    },

    eventDrop: function(info){ atualizarReserva(info); },
    eventResize: function(info){ atualizarReserva(info); },

    select: function(info){
      if (info.start < new Date() || info.end < new Date()) {
        notify('error', 'Erro', 'Não é possível reservar horários passados');
        return;
      }

      const sala_id = prompt('ID da sala para reserva (ou deixe em branco para cancelar):');
      if(!sala_id || isNaN(sala_id)) return;

      criarReserva(info, sala_id);
    },

    eventDisplay: 'block',
    displayEventTime: true,
    eventTimeFormat: {
      hour: '2-digit',
      minute: '2-digit',
      meridiem: false
    },

    eventDidMount: function(info) {
      if (info.event.extendedProps.tipo === 'reserva') {
        info.el.style.cursor = 'pointer';

        if (info.event.classNames && info.event.classNames.includes('reserva-manutencao')) {
          info.el.style.border = '2px solid rgba(255, 160, 0, 0.95)';
          info.el.style.boxShadow = '0 3px 10px rgba(255, 160, 0, 0.28)';
        } else {
          info.el.style.border = '2px solid #3a76d1';
          info.el.style.boxShadow = '0 3px 10px rgba(57, 102, 187, 0.18)';
        }

        const start = info.event.start ? new Date(info.event.start).toLocaleString('pt-BR', {
          day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit'
        }) : '';
        const end = info.event.end ? new Date(info.event.end).toLocaleString('pt-BR', {
          day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit'
        }) : '';

        info.el.title = `${info.event.extendedProps.sala} - ${info.event.extendedProps.usuario}\n${start} - ${end}`;
      } else if (info.event.extendedProps.tipo === 'disponibilidade') {
        const start = info.event.start ? new Date(info.event.start).toLocaleString('pt-BR', {
          day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit'
        }) : '';
        const end = info.event.end ? new Date(info.event.end).toLocaleString('pt-BR', {
          day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit'
        }) : '';

        info.el.title = `${info.event.extendedProps.sala} - ${info.event.extendedProps.status}\n${start} - ${end}`;
      }
    },

    loading: function(isLoading) {
      if (isLoading) {
        calendarEl.style.opacity = '0.6';
      } else {
        calendarEl.style.opacity = '1';
        setTimeout(() => {
          if (window.calendarCache) {
            window.calendarCache = {};
          }
        }, 300000);
      }
    }
  });

  calendar.render();
  loadUpcomingReservations();

  document.getElementById('btnRefreshCalendar').addEventListener('click', function() {
    calendar.refetchEvents();
    loadUpcomingReservations();
    showToast('Calendário atualizado', 'success');
  });

  // Comportamento de atualização automática desativado por padrão para evitar loop constante na dashboard.
  // Caso deseje habilitar, descomente o bloco abaixo e ajuste o intervalo.
  
  setInterval(() => {
    calendar.refetchEvents();
    loadUpcomingReservations();
  }, 120000);
  
});

document.getElementById('btnSalvarReserva').addEventListener('click', function(){
  if(!currentReservaEvent) return;

  const novoInicio = document.getElementById('reservaModalInicio').value;
  const novoFim = document.getElementById('reservaModalFim').value;

  if(!novoInicio || !novoFim){
    notify('error', 'Erro', 'Preencha as datas de início e fim.');
    return;
  }

  if(new Date(novoInicio) >= new Date(novoFim)){
    notify('error', 'Erro', 'Data de fim deve ser maior que início.');
    return;
  }

  fetch('<?php echo BASE_URL; ?>api/reservas', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `acao=editar&id=${currentReservaEvent.id}&sala_id=${currentReservaEvent.extendedProps.sala_id}&inicio=${encodeURIComponent(novoInicio)}&fim=${encodeURIComponent(novoFim)}`
  })
  .then(r => r.json())
  .then(res => {
    if(res.status === 'ok'){
      notify('success', 'Sucesso', res.msg);
      reservaModal && reservaModal.hide();
      calendar.refetchEvents();
      loadUpcomingReservations();
      window.calendarCache = {};
    } else {
      notify('error', 'Erro', res.msg);
    }
  });
});

document.getElementById('btnExcluirReserva').addEventListener('click', function(){
  if(!currentReservaEvent) return;
  if(!confirm('Deseja realmente excluir esta reserva?')) return;

  fetch('<?php echo BASE_URL; ?>api/reservas', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `acao=deletar&id=${currentReservaEvent.id}`
  })
  .then(r => r.json())
  .then(res => {
    if(res.status === 'ok'){
      notify('success', 'Sucesso', res.msg);
      reservaModal && reservaModal.hide();
      calendar.refetchEvents();
      loadUpcomingReservations();
      window.calendarCache = {};
    } else {
      notify('error', 'Erro', res.msg);
    }
  });
});

function atualizarReserva(info){
  if(info.event.extendedProps.tipo !== 'reserva') return;

  const inicio = info.event.start.toISOString().slice(0,-1);
  const fim = info.event.end.toISOString().slice(0,-1);
  const sala_id = info.event.extendedProps.sala_id;

  const button = info.el;
  const originalText = button.textContent;
  button.textContent = 'Atualizando...';
  button.style.opacity = '0.6';

  fetch('<?php echo BASE_URL; ?>api/reservas', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `acao=editar&id=${info.event.id}&sala_id=${sala_id}&inicio=${encodeURIComponent(inicio)}&fim=${encodeURIComponent(fim)}`
  })
  .then(r => r.json())
  .then(res => {
    button.textContent = originalText;
    button.style.opacity = '1';

    if(res.status !== 'ok'){
      notify('error', 'Erro', res.msg);
      info.revert();
    } else {
      notify('success', 'Sucesso', res.msg);
      window.calendarCache = {};
      loadUpcomingReservations();
    }
  })
  .catch(() => {
    button.textContent = originalText;
    button.style.opacity = '1';
    info.revert();
  });
}

function openReservaDetail(eventData){
  currentReservaEvent = {
    id: eventData.id,
    extendedProps: eventData.extendedProps,
    start: new Date(eventData.start),
    end: new Date(eventData.end)
  };

  document.getElementById('reservaModalTitle').textContent = 'Editar ou Excluir Reserva';
  document.getElementById('reservaModalSala').textContent = eventData.extendedProps.sala;
  document.getElementById('reservaModalUsuario').textContent = eventData.extendedProps.usuario;
  document.getElementById('reservaModalStatus').textContent = eventData.extendedProps.status;
  document.getElementById('reservaModalInicio').value = eventData.start.toISOString().slice(0,-1);
  document.getElementById('reservaModalFim').value = eventData.end.toISOString().slice(0,-1);
  initReservaModal();
  reservaModal && reservaModal.show();
}

function loadUpcomingReservations(){
  const container = document.getElementById('upcomingReservations');
  if(!container) return;

  const today = new Date();
  const end = new Date();
  end.setDate(end.getDate() + 15);

  fetch('<?php echo BASE_URL; ?>api/reservas?start=' + today.toISOString().split('T')[0] + '&end=' + end.toISOString().split('T')[0])
    .then(r => r.json())
    .then(events => {
      container.innerHTML = '';
      if(!events.length){
        container.innerHTML = '<li class="list-group-item">Nenhuma reserva futura</li>';
        return;
      }
      events.sort((a,b) => new Date(a.start) - new Date(b.start));
      events.slice(0,10).forEach(ev => {
        const item = document.createElement('li');
        item.className = 'list-group-item d-flex justify-content-between align-items-start';
        item.innerHTML = `
          <div>
            <div class="fw-bold">${ev.title}</div>
            <small>${new Date(ev.start).toLocaleString('pt-BR')} - ${new Date(ev.end).toLocaleString('pt-BR')}</small>
          </div>
          <button class="btn btn-sm btn-primary">Abrir</button>
        `;
        item.querySelector('button').addEventListener('click', function(){ openReservaDetail(ev); });
        container.appendChild(item);
      });
    })
    .catch(() => {
      container.innerHTML = '<li class="list-group-item text-danger">Erro ao carregar reservas</li>';
    });
}

function criarReserva(info, sala_id){
  const inicio = info.start.toISOString().slice(0,-1);
  const fim = info.end.toISOString().slice(0,-1);

  fetch('<?php echo BASE_URL; ?>api/reservas', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `acao=criar&sala_id=${sala_id}&inicio=${encodeURIComponent(inicio)}&fim=${encodeURIComponent(fim)}`
  })
  .then(r => r.json())
  .then(res => {
    if(res.status === 'ok') {
      notify('success', 'Sucesso', res.msg);
      calendar.unselect();
      calendar.refetchEvents();
      loadUpcomingReservations();
      window.calendarCache = {};
    } else {
      notify('error', 'Erro', res.msg);
      calendar.unselect();
    }
  });
}
</script>

