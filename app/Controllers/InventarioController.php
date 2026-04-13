<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/InventarioVerificacao.php';

/**
 * Controlador da tela de bate-inventário.
 */
class InventarioController extends Controller {

    /**
     * Exibe a tela principal de inventário.
     * Acessível por: admin, nti.
     */
    public function index(): void {
        $this->requireAuth();

        $nivel = strtolower(trim($_SESSION['nivel'] ?? ''));
        $permitidos = ['admin', 'administrador', 'nti'];
        if (!in_array($nivel, $permitidos, true)) {
            http_response_code(403);
            echo '<div class="container py-5"><div class="alert alert-danger">Acesso negado.</div></div>';
            exit;
        }

        $model       = new InventarioVerificacao();
        $verificacoes = $model->listarHoje(0);
        $resumo      = $model->resumoHoje();

        $this->render('equipamentos/inventario', [
            'verificacoes' => $verificacoes,
            'resumo'       => $resumo,
        ]);
    }
}
