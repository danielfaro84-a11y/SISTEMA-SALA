
document.addEventListener("DOMContentLoaded", function(){

    // Inicializa proteções CSRF no cliente: injeta token em forms e fetch.
    initCsrfProtection();

    if(window.jQuery && $.fn.DataTable){
        $(".datatable").DataTable({
            pageLength: 10,
            stateSave: true,
            responsive: true,
            language: {
                url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"
            }
        });
    }

    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });

        initRoomEndNotifications();

});

function getCsrfToken(){
    if(window.APP_CONFIG && window.APP_CONFIG.csrfToken){
        return window.APP_CONFIG.csrfToken;
    }
    return '';
}

function ensureCsrfInForms(){
    var token = getCsrfToken();
    if(!token){
        return;
    }

    document.querySelectorAll('form').forEach(function(form){
        // Evita inputs duplicados quando o formulário já possui _csrf.
        var existing = form.querySelector('input[name="_csrf"]');
        if(existing){
            existing.value = token;
            return;
        }

        var hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = '_csrf';
        hidden.value = token;
        form.appendChild(hidden);
    });
}

function isStateChangingMethod(method){
    var m = String(method || 'GET').toUpperCase();
    return m === 'POST' || m === 'PUT' || m === 'PATCH' || m === 'DELETE';
}

function initCsrfFetchInterceptor(){
    var originalFetch = window.fetch;
    if(typeof originalFetch !== 'function'){
        return;
    }

    window.fetch = function(input, init){
        var requestInit = init ? Object.assign({}, init) : {};
        var method = requestInit.method || 'GET';
        if(!isStateChangingMethod(method)){
            return originalFetch(input, requestInit);
        }

        var token = getCsrfToken();
        if(!token){
            return originalFetch(input, requestInit);
        }

        // Envia token em header para toda requisição mutável (API/form-urlencoded/FormData).
        var headers = new Headers(requestInit.headers || {});
        if(!headers.has('X-CSRF-Token')){
            headers.set('X-CSRF-Token', token);
        }
        requestInit.headers = headers;

        return originalFetch(input, requestInit);
    };
}

function initCsrfProtection(){
    ensureCsrfInForms();
    initCsrfFetchInterceptor();
}

function ajaxPost(url,data,success,reload=true){
    fetch(url,{ 
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:new URLSearchParams(data)
    })
    .then(r=>r.json())
    .then(res=>{
        if(res.status==="ok"){
            Swal.fire("Sucesso",res.msg,"success").then(()=>{
                if(reload){
                    location.reload();
                } else if(success){
                    success(res);
                }
            });
        }else{
            Swal.fire("Erro",res.msg,"error");
            if(success) success(res);
        }
    });
}

function initRoomEndNotifications(){
    if(!window.APP_CONFIG || !window.APP_CONFIG.roomEndNotificationsEnabled){
        return;
    }

    requestBrowserNotificationPermission();
    checkRoomEndNotifications();
    window.setInterval(checkRoomEndNotifications, 60000);
}

function requestBrowserNotificationPermission(){
    if(!('Notification' in window)){
        return;
    }

    var permissionRequested = localStorage.getItem('room-end-notification-permission-requested');
    if(Notification.permission === 'default' && !permissionRequested){
        localStorage.setItem('room-end-notification-permission-requested', '1');
        Notification.requestPermission().catch(function(){
            return null;
        });
    }
}

function checkRoomEndNotifications(){
    fetch(window.APP_CONFIG.baseUrl + 'api/notificacoes/fim-reserva', {
        method: 'GET',
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(function(response){
        if(!response.ok){
            throw new Error('Falha ao consultar notificações');
        }
        return response.json();
    })
    .then(function(payload){
        if(payload.status !== 'ok' || !Array.isArray(payload.data)){
            return;
        }

        payload.data.forEach(function(item){
            var storageKey = buildRoomReminderStorageKey(item);
            if(localStorage.getItem(storageKey)){
                return;
            }

            showRoomReminder(item);
            localStorage.setItem(storageKey, new Date().toISOString());
        });
    })
    .catch(function(){
        return null;
    });
}

function buildRoomReminderStorageKey(item){
    return [
        'room-reminder',
        window.APP_CONFIG.currentUserId || 0,
        item.id,
        item.tipo,
        item.data_fim
    ].join(':');
}

function showRoomReminder(item){
    showRoomReminderToast(item);
    showBrowserRoomReminder(item);
}

function ensureRoomReminderToastContainer(){
    var existing = document.getElementById('roomReminderToastContainer');
    if(existing){
        return existing;
    }

    var container = document.createElement('div');
    container.id = 'roomReminderToastContainer';
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '11000';
    document.body.appendChild(container);
    return container;
}

function showRoomReminderToast(item){
    if(!window.bootstrap || !bootstrap.Toast){
        Swal.fire(item.titulo, item.mensagem, item.severity === 'warning' ? 'warning' : 'info');
        return;
    }

    var container = ensureRoomReminderToastContainer();
    var toastId = 'room-reminder-' + item.id + '-' + item.tipo + '-' + Date.now();
    var bgClass = item.severity === 'warning' ? 'bg-warning text-dark' : 'bg-info text-white';
    var wrapper = document.createElement('div');

    wrapper.innerHTML = '' +
      '<div id="' + toastId + '" class="toast ' + bgClass + ' border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="10000">' +
      '  <div class="d-flex">' +
      '    <div class="toast-body">' +
      '      <strong class="d-block mb-1">' + escapeHtml(item.titulo) + '</strong>' +
      '      <span>' + escapeHtml(item.mensagem) + '</span>' +
      '    </div>' +
      '    <button type="button" class="btn-close ' + (item.severity === 'warning' ? '' : 'btn-close-white') + ' me-2 m-auto" data-bs-dismiss="toast" aria-label="Fechar"></button>' +
      '  </div>' +
      '</div>';

    container.appendChild(wrapper.firstChild);
    var toastEl = document.getElementById(toastId);
    var toast = new bootstrap.Toast(toastEl);
    toast.show();
    toastEl.addEventListener('hidden.bs.toast', function(){
        toastEl.remove();
    });
}

function showBrowserRoomReminder(item){
    if(!('Notification' in window) || Notification.permission !== 'granted'){
        return;
    }

    if(document.visibilityState === 'visible'){
        return;
    }

    var notification = new Notification(item.titulo, {
        body: item.mensagem,
        tag: 'room-reminder-' + item.id + '-' + item.tipo,
        renotify: false
    });

    window.setTimeout(function(){
        notification.close();
    }, 10000);
}

function escapeHtml(value){
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
