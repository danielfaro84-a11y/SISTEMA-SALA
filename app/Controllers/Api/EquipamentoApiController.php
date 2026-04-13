<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/core/InputValidator.php';
require_once BASE_PATH . '/core/AuditLogger.php';
require_once BASE_PATH . '/app/Models/Equipamento.php';

/**
 * API do módulo de equipamentos (consulta e CRUD administrativo).
 */
class EquipamentoApiController extends Controller {
    /**
     * Processa operações do endpoint /api/equipamentos.
     */
    public function handle(): void {
        header('Content-Type: application/json; charset=utf-8');

        if (!isset($_SESSION['usuario'])) {
            $this->json(['status' => 'erro', 'msg' => 'Não autenticado'], 401);
        }

        $isAdmin = $this->isAdmin();
        $model   = new Equipamento();

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $this->json(['status' => 'ok', 'data' => $model->listarTodos()]);
        }

        if (!$isAdmin) {
            $this->json(['status' => 'erro', 'msg' => 'Ação permitida apenas para administrador'], 403);
        }

        $acao = $_POST['acao'] ?? null;

        if ($acao === 'criar') {
            $nome    = trim($_POST['nome'] ?? '');
            $tipo    = trim($_POST['tipo'] ?? '');
            $sala_id = intval($_POST['sala_id'] ?? 0);
            $status  = trim($_POST['status'] ?? 'Disponivel');
            $marca   = trim($_POST['marca'] ?? '');
            $modelo  = trim($_POST['modelo'] ?? '');
            $numero_serie = trim($_POST['numero_serie'] ?? '');
            $numero_patrimonio = trim($_POST['numero_patrimonio'] ?? '');
            $polegadasInput = trim($_POST['polegadas'] ?? '');
            $polegadas = $polegadasInput === '' ? null : intval($polegadasInput);
            $voltagem = trim($_POST['voltagem'] ?? '');
            $btusInput = trim($_POST['btus'] ?? '');
            $btus = $btusInput === '' ? null : intval($btusInput);

            $requiredError = InputValidator::required($_POST, ['nome', 'tipo']);
            if ($requiredError) {
                $this->json(['status' => 'erro', 'msg' => $requiredError]);
            }

            if ($polegadas !== null && $polegadas <= 0) {
                $this->json(['status' => 'erro', 'msg' => 'Polegadas deve ser maior que zero']);
            }

            if ($btus !== null && $btus <= 0) {
                $this->json(['status' => 'erro', 'msg' => 'BTUs deve ser maior que zero']);
            }

            if ($model->criar($nome, $tipo, $sala_id, $status, $marca, $modelo, $numero_serie, $numero_patrimonio, $polegadas, $voltagem, $btus)) {
                AuditLogger::log('equipamento.criar', ['nome' => $nome, 'tipo' => $tipo, 'status' => $status]);
                $this->json(['status' => 'ok', 'msg' => 'Equipamento criado']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao criar equipamento']);
        }

        if ($acao === 'editar') {
            $id      = intval($_POST['id'] ?? 0);
            $nome    = trim($_POST['nome'] ?? '');
            $tipo    = trim($_POST['tipo'] ?? '');
            $sala_id = intval($_POST['sala_id'] ?? 0);
            $status  = trim($_POST['status'] ?? 'Disponivel');
            $marca   = trim($_POST['marca'] ?? '');
            $modelo  = trim($_POST['modelo'] ?? '');
            $numero_serie = trim($_POST['numero_serie'] ?? '');
            $numero_patrimonio = trim($_POST['numero_patrimonio'] ?? '');
            $polegadasInput = trim($_POST['polegadas'] ?? '');
            $polegadas = $polegadasInput === '' ? null : intval($polegadasInput);
            $voltagem = trim($_POST['voltagem'] ?? '');
            $btusInput = trim($_POST['btus'] ?? '');
            $btus = $btusInput === '' ? null : intval($btusInput);

            if (!$id) {
                $this->json(['status' => 'erro', 'msg' => 'ID obrigatório']);
            }
            $requiredError = InputValidator::required($_POST, ['nome', 'tipo']);
            if ($requiredError) {
                $this->json(['status' => 'erro', 'msg' => $requiredError]);
            }

            if ($polegadas !== null && $polegadas <= 0) {
                $this->json(['status' => 'erro', 'msg' => 'Polegadas deve ser maior que zero']);
            }

            if ($btus !== null && $btus <= 0) {
                $this->json(['status' => 'erro', 'msg' => 'BTUs deve ser maior que zero']);
            }

            if ($model->atualizar($id, $nome, $tipo, $sala_id, $status, $marca, $modelo, $numero_serie, $numero_patrimonio, $polegadas, $voltagem, $btus)) {
                AuditLogger::log('equipamento.editar', ['id' => $id, 'nome' => $nome, 'tipo' => $tipo, 'status' => $status]);
                $this->json(['status' => 'ok', 'msg' => 'Equipamento atualizado']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao atualizar equipamento']);
        }

        if ($acao === 'deletar') {
            $id = intval($_POST['id'] ?? 0);
            if (!$id) {
                $this->json(['status' => 'erro', 'msg' => 'ID obrigatório']);
            }
            if ($model->deletar($id)) {
                AuditLogger::log('equipamento.deletar', ['id' => $id]);
                $this->json(['status' => 'ok', 'msg' => 'Equipamento removido']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao remover equipamento']);
        }

        $this->json(['status' => 'erro', 'msg' => 'Ação inválida']);
    }
}
