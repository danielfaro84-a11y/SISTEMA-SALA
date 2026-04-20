<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Sala.php';

class SalaApiController extends Controller {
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

        $this->validateCsrf();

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

            if (!$nome || !$capacidade) {
                $this->json(['status' => 'erro', 'msg' => 'Nome e capacidade são obrigatórios']);
            }

            if ($model->criar($nome, $capacidade, $bloco, $status, $ac_status, $manutencao)) {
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

            if (!$id || !$nome) {
                $this->json(['status' => 'erro', 'msg' => 'ID e nome são obrigatórios']);
            }

            if ($model->atualizar($id, $nome, $capacidade, $bloco, $status, $ac_status, $manutencao)) {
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
                $this->json(['status' => 'ok', 'msg' => 'Sala removida']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao remover sala']);
        }

        $this->json(['status' => 'erro', 'msg' => 'Ação inválida']);
    }
}
