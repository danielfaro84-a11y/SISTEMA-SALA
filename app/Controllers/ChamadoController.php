<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Chamado.php';
require_once BASE_PATH . '/app/Models/Equipamento.php';
require_once BASE_PATH . '/app/Models/Sala.php';

class ChamadoController extends Controller {
    public function listar(): void {
        $this->requireAuth();

        $nivel = strtolower(trim($_SESSION['nivel'] ?? 'usuario'));
        $usuarioId = intval($_SESSION['id'] ?? 0);
        $model = new Chamado();

        if ($this->isAdmin()) {
            $chamados = $model->listarTodos();
        } elseif (in_array($nivel, ['manutencao', 'manutenção'], true)) {
            $chamados = $model->listarPorSetor('Manutenção');
        } elseif (in_array($nivel, ['recepcao', 'recepção', 'apoio'], true)) {
            $chamados = $model->listarPorSetor('Apoio');
        } elseif ($nivel === 'nti') {
            $chamados = $model->listarPorSetor('NTI');
        } else {
            $chamados = $model->listarPorUsuario($usuarioId);
        }

        $this->render('chamados/listar', ['chamados' => $chamados]);
    }

    public function abrirForm(): void {
        $this->requireAuth();
        $equip = new Equipamento();
        $salaModel = new Sala();
        $this->render('chamados/abrir', [
            'equipamentos' => $equip->listarDisponiveis(),
            'salas' => $salaModel->listarTodas(),
            'categoriasPorSetor' => Chamado::categoriasPorSetor(),
        ]);
    }

    public function painelNti(): void {
        $this->requireRole(['admin', 'administrador', 'nti']);
        $model = new Chamado();
        $chamados = $this->isAdmin() ? $model->listarTodos() : $model->listarPorSetor('NTI');

        $this->render('chamados/painel_setor', [
            'titulo' => 'Painel NTI',
            'setor' => 'NTI',
            'chamados' => $chamados,
        ]);
    }

    public function painelApoio(): void {
        $this->requireRole(['admin', 'administrador', 'apoio', 'recepcao', 'recepção']);
        $model = new Chamado();
        $chamados = $this->isAdmin() ? $model->listarTodos() : $model->listarPorSetor('Apoio');

        $this->render('chamados/painel_setor', [
            'titulo' => 'Painel de Apoio',
            'setor' => 'Apoio',
            'chamados' => $chamados,
        ]);
    }
}
