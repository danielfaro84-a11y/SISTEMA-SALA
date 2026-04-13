<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/core/AuditLogger.php';
require_once BASE_PATH . '/app/Models/ChamadoCategoria.php';

/**
 * Gestão administrativa de categorias de chamados.
 */
class ChamadoCategoriaController extends Controller {
    /**
     * Exibe listagem e formulário de cadastro de categorias.
     */
    public function index(): void {
        $this->requireAdmin();
        $model = new ChamadoCategoria();

        $this->render('chamados/categorias', [
            'categorias' => $model->listarTodas(),
            'setores' => ['NTI', 'Apoio', 'Manutenção'],
        ]);
    }

    /**
     * Cadastra nova categoria de chamado para o setor informado.
     */
    public function criar(): void {
        $this->requireAdmin();

        $categoria = trim((string) ($_POST['categoria'] ?? ''));
        $setor = trim((string) ($_POST['setor_responsavel'] ?? ''));
        $setoresPermitidos = ['NTI', 'Apoio', 'Manutenção'];

        if ($categoria === '' || !in_array($setor, $setoresPermitidos, true)) {
            $this->redirect('chamados/categorias?erro=invalid');
        }

        $model = new ChamadoCategoria();
        if ($model->criar($categoria, $setor)) {
            $usuarioId = intval($_SESSION['id'] ?? 0);
            AuditLogger::log('categoria.criar', [
                'usuario_id' => $usuarioId,
                'categoria' => $categoria,
                'setor' => $setor,
            ]);
            $this->redirect('chamados/categorias?ok=created');
        }

        $this->redirect('chamados/categorias?erro=duplicate');
    }

    /**
     * Ativa/desativa categoria cadastrada.
     */
    public function atualizarStatus(): void {
        $this->requireAdmin();

        $id = intval($_POST['id'] ?? 0);
        $ativo = intval($_POST['ativo'] ?? 0) === 1 ? 1 : 0;
        if ($id <= 0) {
            $this->redirect('chamados/categorias?erro=invalid');
        }

        $model = new ChamadoCategoria();
        $categoria = $model->encontrarPorId($id);
        if (!$categoria) {
            $this->redirect('chamados/categorias?erro=notfound');
        }

        if ($model->atualizarStatus($id, $ativo)) {
            $usuarioId = intval($_SESSION['id'] ?? 0);
            $statusNome = $ativo === 1 ? 'ativada' : 'desativada';
            AuditLogger::log('categoria.status', [
                'usuario_id' => $usuarioId,
                'categoria_id' => $id,
                'categoria' => $categoria['categoria'],
                'status' => $statusNome,
            ]);
            $this->redirect('chamados/categorias?ok=status');
        }

        $this->redirect('chamados/categorias?erro=update');
    }

    /**
     * Atualiza nome e setor de categoria existente.
     */
    public function editar(): void {
        $this->requireAdmin();

        $id = intval($_POST['id'] ?? 0);
        $categoria = trim((string) ($_POST['categoria'] ?? ''));
        $setor = trim((string) ($_POST['setor_responsavel'] ?? ''));
        $setoresPermitidos = ['NTI', 'Apoio', 'Manutenção'];

        if ($id <= 0 || $categoria === '' || !in_array($setor, $setoresPermitidos, true)) {
            $this->redirect('chamados/categorias?erro=invalid');
        }

        $model = new ChamadoCategoria();
        $original = $model->encontrarPorId($id);
        if (!$original) {
            $this->redirect('chamados/categorias?erro=notfound');
        }

        if ($model->atualizar($id, $categoria, $setor)) {
            $usuarioId = intval($_SESSION['id'] ?? 0);
            AuditLogger::log('categoria.editar', [
                'usuario_id' => $usuarioId,
                'categoria_id' => $id,
                'categoria_anterior' => $original['categoria'],
                'categoria_nova' => $categoria,
                'setor_anterior' => $original['setor_responsavel'],
                'setor_novo' => $setor,
            ]);
            $this->redirect('chamados/categorias?ok=edited');
        }

        $this->redirect('chamados/categorias?erro=update');
    }

    /**
     * Remove categoria após confirmação.
     */
    public function deletar(): void {
        $this->requireAdmin();

        $id = intval($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect('chamados/categorias?erro=invalid');
        }

        $model = new ChamadoCategoria();
        $categoria = $model->encontrarPorId($id);
        if (!$categoria) {
            $this->redirect('chamados/categorias?erro=notfound');
        }

        if ($model->deletar($id)) {
            $usuarioId = intval($_SESSION['id'] ?? 0);
            AuditLogger::log('categoria.deletar', [
                'usuario_id' => $usuarioId,
                'categoria_id' => $id,
                'categoria' => $categoria['categoria'],
                'setor' => $categoria['setor_responsavel'],
            ]);
            $this->redirect('chamados/categorias?ok=deleted');
        }

        $this->redirect('chamados/categorias?erro=delete');
    }
}
