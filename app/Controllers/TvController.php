<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Equipamento.php';

/**
 * Controlador do painel público com status de TVs e climatização.
 */
class TvController extends Controller {
    /**
     * Renderiza painel sem autenticação para exibição contínua em tela.
     */
    public function painel(): void {
        $this->requireAuth();
        $model = new Equipamento();
        $this->render('tv/painel_tv', [
            'tvs'       => $model->listarFuncionandoPorTipo('TV'),
            'totalTvs'  => $model->contarFuncionandoPorTipo('TV'),
            'ares'      => $model->listarFuncionandoPorTipo('Climatizador'),
            'totalAres' => $model->contarFuncionandoPorTipo('Climatizador'),
        ]);
    }
}
