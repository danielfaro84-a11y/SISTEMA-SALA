<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/core/InputValidator.php';
require_once BASE_PATH . '/core/AuditLogger.php';
require_once BASE_PATH . '/app/Models/Sala.php';

/**
 * API do módulo de salas com consulta geral e CRUD administrativo.
 */
class SalaApiController extends Controller {
    /**
     * Entry-point do endpoint /api/salas.
     */
    public function handle(): void {
        header('Content-Type: application/json; charset=utf-8');

        if (!isset($_SESSION['usuario'])) {
            $this->json(['status' => 'erro', 'msg' => 'Não autenticado'], 401);
        }

        $isAdmin = $this->isAdmin();
        $model   = new Sala();

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $this->json(['status' => 'ok', 'data' => $model->listarTodas()]);
        }

        $acao = $_POST['acao'] ?? null;

        if (!$isAdmin) {
            $this->json(['status' => 'erro', 'msg' => 'Ação permitida apenas para administrador'], 403);
        }

        if ($acao === 'criar') {
            $nome       = trim($_POST['nome'] ?? '');
            $capacidade = intval($_POST['capacidade'] ?? 0);
            $bloco      = trim($_POST['bloco'] ?? '');
            $status     = trim($_POST['status'] ?? 'Disponivel');
            $ac_status  = trim($_POST['ac_status'] ?? 'OK');
            $manutencao = trim($_POST['manutencao'] ?? '');

            $requiredError = InputValidator::required($_POST, ['nome', 'capacidade']);
            if ($requiredError) {
                $this->json(['status' => 'erro', 'msg' => $requiredError]);
            }

            if ($model->criar($nome, $capacidade, $bloco, $status, $ac_status, $manutencao)) {
                AuditLogger::log('sala.criar', ['nome' => $nome, 'capacidade' => $capacidade, 'status' => $status]);
                $this->json(['status' => 'ok', 'msg' => 'Sala criada com sucesso']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao criar sala']);
        }

        if ($acao === 'editar') {
            $id         = intval($_POST['id'] ?? 0);
            $nome       = trim($_POST['nome'] ?? '');
            $capacidade = intval($_POST['capacidade'] ?? 0);
            $bloco      = trim($_POST['bloco'] ?? '');
            $status     = trim($_POST['status'] ?? 'Disponivel');
            $ac_status  = trim($_POST['ac_status'] ?? 'OK');
            $manutencao = trim($_POST['manutencao'] ?? '');

            if (!$id) {
                $this->json(['status' => 'erro', 'msg' => 'ID obrigatório']);
            }
            $requiredError = InputValidator::required($_POST, ['nome']);
            if ($requiredError) {
                $this->json(['status' => 'erro', 'msg' => $requiredError]);
            }

            if ($model->atualizar($id, $nome, $capacidade, $bloco, $status, $ac_status, $manutencao)) {
                AuditLogger::log('sala.editar', ['id' => $id, 'nome' => $nome, 'status' => $status]);
                $this->json(['status' => 'ok', 'msg' => 'Sala atualizada']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao atualizar sala']);
        }

        if ($acao === 'deletar') {
            $id = intval($_POST['id'] ?? 0);
            if (!$id) {
                $this->json(['status' => 'erro', 'msg' => 'ID obrigatório']);
            }
            if ($model->deletar($id)) {
                AuditLogger::log('sala.deletar', ['id' => $id]);
                $this->json(['status' => 'ok', 'msg' => 'Sala removida']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao remover sala']);
        }

        $this->json(['status' => 'erro', 'msg' => 'Ação inválida']);
    }
}
