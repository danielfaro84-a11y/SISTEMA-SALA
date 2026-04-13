<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/AuditEvent.php';

/**
 * Controlador da tela administrativa de auditoria.
 */
class AuditoriaController extends Controller {
    /**
     * Exibe os eventos de auditoria com filtros por evento/usuário.
     */
    public function index(): void {
        $this->requireAdmin();

        $eventFilter = trim((string) ($_GET['evento'] ?? ''));
        $userFilter = trim((string) ($_GET['usuario'] ?? ''));
        $limit = (int) ($_GET['limite'] ?? 200);

        $model = new AuditEvent();
        $eventos = $model->listarRecentes($eventFilter, $userFilter, $limit);

        $this->render('auditoria/index', [
            'eventos' => $eventos,
            'filtro_evento' => $eventFilter,
            'filtro_usuario' => $userFilter,
            'filtro_limite' => $limit,
        ]);
    }
}
