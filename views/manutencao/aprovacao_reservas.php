<?php /* View: aprovação de reservas – dados fornecidos pelo ManutencaoController */ ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Aprovação de Reservas</h2>
        <span class="badge bg-warning fs-6">Pendentes: <?php echo count($pendentes_arr); ?></span>
    </div>

    <?php if(empty($pendentes_arr)): ?>
        <div class="alert alert-info">
            <h5>Nenhuma solicitação pendente</h5>
            <p>Não há solicitações de reserva aguardando aprovação no momento.</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach($pendentes_arr as $reserva): ?>
                <div class="col-md-6 mb-4" data-reserva-id="<?php echo intval($reserva['id']); ?>">
                    <div class="card" id="cardReserva_<?php echo intval($reserva['id']); ?>">
                        <div class="card-header">
                            <h5 class="card-title mb-0"><?php echo htmlspecialchars($reserva['nome_sala']); ?></h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6">
                                    <p><strong>Solicitante:</strong><br><?php echo htmlspecialchars($reserva['usuario_nome']); ?></p>
                                    <div class="mb-2">
                                        <strong>Início:</strong><br>
                                        <span class="text-primary"><?php echo htmlspecialchars(format_date_br($reserva['data_inicio'] ?? '')); ?></span>
                                        <span class="badge bg-secondary ms-1"><?php echo htmlspecialchars(format_time_br($reserva['data_inicio'] ?? '')); ?></span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Fim:</strong><br>
                                        <span class="text-primary"><?php echo htmlspecialchars(format_date_br($reserva['data_fim'] ?? '')); ?></span>
                                        <span class="badge bg-secondary ms-1"><?php echo htmlspecialchars(format_time_br($reserva['data_fim'] ?? '')); ?></span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <strong>Status da Sala:</strong><br>
                                        <?php if($reserva['disponivel']): ?>
                                            <span class="badge bg-success">Disponível</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Indisponível</span>
                                            <br><small class="text-muted">Motivo: <?php echo htmlspecialchars($reserva['motivo']); ?></small>
                                        <?php endif; ?>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <?php if($reserva['disponivel']): ?>
                                            <button class="btn btn-success btn-sm" onclick="aprovarReserva(<?php echo $reserva['id']; ?>)">
                                                <i class="fas fa-check"></i> Aprovar
                                            </button>
                                        <?php endif; ?>
                                        <button class="btn btn-danger btn-sm" onclick="rejeitarReserva(<?php echo $reserva['id']; ?>)">
                                            <i class="fas fa-times"></i> Rejeitar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-muted">
                            Solicitado em: <?php echo htmlspecialchars(format_datetime_br($reserva['created_at'] ?? '')); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function removeReservaCard(id){
    const card = document.getElementById('cardReserva_' + id);
    if(card){
        const wrapper = card.closest('[data-reserva-id]');
        if(wrapper){ wrapper.remove(); }
    }
    const badge = document.querySelector('.badge.bg-warning.fs-6');
    if(badge){
        const current = parseInt(badge.textContent.replace(/[\D]/g, '')) || 0;
        badge.textContent = 'Pendentes: ' + Math.max(0, current -1);
    }
}

function aprovarReserva(id) {
    if(confirm('Tem certeza que deseja aprovar esta reserva?')) {
        fetch('<?php echo BASE_URL; ?>api/aprovacao', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'acao=aprovar&id=' + id + '&_csrf=' + encodeURIComponent('<?php echo csrf_token(); ?>')
        })
        .then(r => r.json())
        .then(res => {
            if(res.status === 'ok') {
                Swal.fire('Sucesso', res.msg, 'success').then(() => {
                    removeReservaCard(id);
                });
            } else {
                Swal.fire('Erro', res.msg, 'error');
            }
        });
    }
}

function rejeitarReserva(id) {
    const motivo = prompt('Motivo da rejeição (opcional):');
    if(motivo !== null) {
        fetch('<?php echo BASE_URL; ?>api/aprovacao', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'acao=rejeitar&id=' + id + '&motivo=' + encodeURIComponent(motivo || '') + '&_csrf=' + encodeURIComponent('<?php echo csrf_token(); ?>')
        })
        .then(r => r.json())
        .then(res => {
            if(res.status === 'ok') {
                Swal.fire('Sucesso', res.msg, 'success').then(() => {
                    removeReservaCard(id);
                });
            } else {
                Swal.fire('Erro', res.msg, 'error');
            }
        });
    }
}
</script>

