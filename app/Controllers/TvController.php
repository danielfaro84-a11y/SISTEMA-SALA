<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Equipamento.php';

class TvController extends Controller {
    public function painel(): void {
        // Painel TV é público (sem requireAuth)
        $model = new Equipamento();
        $this->render('tv/painel_tv', [
            'tvs'       => $model->listarFuncionandoPorTipo('TV'),
            'totalTvs'  => $model->contarFuncionandoPorTipo('TV'),
            'ares'      => $model->listarFuncionandoPorTipo('Climatizador'),
            'totalAres' => $model->contarFuncionandoPorTipo('Climatizador'),
        ]);
    }
}
