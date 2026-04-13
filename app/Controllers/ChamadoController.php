<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Chamado.php';
require_once BASE_PATH . '/app/Models/ChamadoCategoria.php';
require_once BASE_PATH . '/app/Models/Equipamento.php';
require_once BASE_PATH . '/app/Models/Sala.php';

/**
 * Controlador de páginas HTML do módulo de chamados.
 */
class ChamadoController extends Controller {
    /**
     * Lista chamados conforme escopo do perfil do usuário logado.
     */
    public function listar(): void {
        // Lista geral é exclusiva para administração.
        $this->requireAdmin();

        $nivel = strtolower(trim($_SESSION['nivel'] ?? 'usuario'));
        $usuarioId = intval($_SESSION['id'] ?? 0);
        $model = new Chamado();

        // Regras de escopo por perfil para evitar exposição indevida de chamados.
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

    /**
     * Exibe formulário de abertura de chamado com dados auxiliares.
     */
    public function abrirForm(): void {
        $this->requireAuth();

        $equip = new Equipamento();
        $categoriaModel = new ChamadoCategoria();
        $salaModel = new Sala();
        $this->render('chamados/abrir', [
            'equipamentos' => $equip->listarDisponiveis(),
            'salas' => $salaModel->listarTodas(),
            'categoriasPorSetor' => $categoriaModel->listarAtivasPorSetor(),
        ]);
    }

    /**
     * Exibe painel de chamados do setor NTI.
     */
    public function painelNti(): void {
        $this->requireRole(['admin', 'administrador', 'nti']);
        $model = new Chamado();
        // Painel setorial sempre mostra apenas chamados do próprio setor.
        // Admin continua com visão completa pela rota geral de chamados.
        $chamados = $model->listarPorSetor('NTI');

        $this->render('chamados/painel_setor', [
            'titulo' => 'Painel NTI',
            'setor' => 'NTI',
            'chamados' => $chamados,
        ]);
    }

    /**
     * Exibe painel de chamados do setor de Apoio.
     */
    public function painelApoio(): void {
        $this->requireRole(['admin', 'administrador', 'apoio', 'recepcao', 'recepção']);
        $model = new Chamado();
        // Painel setorial sempre mostra apenas chamados do próprio setor.
        // Admin continua com visão completa pela rota geral de chamados.
        $chamados = $model->listarPorSetor('Apoio');

        $this->render('chamados/painel_setor', [
            'titulo' => 'Painel de Apoio',
            'setor' => 'Apoio',
            'chamados' => $chamados,
        ]);
    }

    /**
     * Exibe painel de chamados do setor de manutenção.
     */
    public function painelManutencao(): void {
        $this->requireRole(['admin', 'administrador', 'manutencao', 'manutenção']);
        $model = new Chamado();
        // Painel setorial sempre mostra apenas chamados do próprio setor.
        // Admin continua com visão completa pela rota geral de chamados.
        $chamados = $model->listarAbertosPorSetor('Manutenção');

        $this->render('chamados/painel_setor', [
            'titulo' => 'Painel de Manutenção',
            'setor' => 'Manutenção',
            'chamados' => $chamados,
        ]);
    }
}
