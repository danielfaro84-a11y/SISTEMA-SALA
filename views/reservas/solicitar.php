<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">Solicitação de Reserva de Sala</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <form action="<?php echo BASE_URL; ?>reservas/solicitar" method="POST">
                    <div class="mb-3">
                        <label for="sala_id" class="form-label">Sala</label>
                        <select class="form-select" id="sala_id" name="sala_id" required>
                            <option value="">Selecione uma sala</option>
                            <?php foreach ($salas_arr as $sala): ?>
                                <option value="<?php echo $sala['id']; ?>"><?php echo htmlspecialchars($sala['nome_sala']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Data e Hora de Início</label>
                        <div class="row g-2">
                            <div class="col-7">
                                <input type="date" class="form-control" id="inicio_data" name="inicio_data" placeholder="dd/mm/aaaa" required>
                            </div>
                            <div class="col-5">
                                <input type="time" class="form-control" id="inicio_hora" name="inicio_hora" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Data e Hora de Fim</label>
                        <div class="row g-2">
                            <div class="col-7">
                                <input type="date" class="form-control" id="fim_data" name="fim_data" placeholder="dd/mm/aaaa" required>
                            </div>
                            <div class="col-5">
                                <input type="time" class="form-control" id="fim_hora" name="fim_hora" required>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Solicitar Reserva</button>
                    <a href="<?php echo BASE_URL; ?>salas/calendario" class="btn btn-secondary">Voltar ao Calendário</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    const inicioData = document.getElementById('inicio_data').value;
    const inicioHora = document.getElementById('inicio_hora').value;
    const fimData    = document.getElementById('fim_data').value;
    const fimHora    = document.getElementById('fim_hora').value;
    if (!inicioData || !inicioHora || !fimData || !fimHora) return;
    const inicio = new Date(inicioData + 'T' + inicioHora);
    const fim    = new Date(fimData    + 'T' + fimHora);
    if (inicio >= fim) {
        e.preventDefault();
        mostrarAlerta('A data e hora de início deve ser anterior à de fim.', 'warning');
    }
});
</script>