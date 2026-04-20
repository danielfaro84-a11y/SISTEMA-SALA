<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Usuario.php';

class UsuarioApiController extends Controller {
    public function handle(): void {
        header('Content-Type: application/json; charset=utf-8');

        if (!isset($_SESSION['usuario'])) {
            $this->json(['status' => 'erro', 'msg' => 'Não autenticado'], 401);
        }
        if (!$this->isAdmin()) {
            $this->json(['status' => 'erro', 'msg' => 'Acesso negado'], 403);
        }

        $model = new Usuario();

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $this->json(['status' => 'ok', 'data' => $model->listarTodos()]);
        }

        $this->validateCsrf();

        $acao = $_POST['acao'] ?? null;

        if ($acao === 'criar') {
            $nome   = trim($_POST['nome']   ?? '');
            $email  = trim($_POST['email']  ?? '');
            $senha  = trim($_POST['senha']  ?? '');
            $nivel  = trim($_POST['nivel']  ?? 'usuario');
            $status = trim($_POST['status'] ?? 'Ativo');

            if (!$nome || !$email || !$senha) {
                $this->json(['status' => 'erro', 'msg' => 'Nome, email e senha são obrigatórios']);
            }

            if ($model->criar($nome, $email, $senha, $nivel, $status)) {
                $this->json(['status' => 'ok', 'msg' => 'Usuário criado']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao criar usuário']);
        }

        if ($acao === 'editar') {
            $id     = intval($_POST['id']     ?? 0);
            $nome   = trim($_POST['nome']     ?? '');
            $email  = trim($_POST['email']    ?? '');
            $senha  = trim($_POST['senha']    ?? '');
            $nivel  = trim($_POST['nivel']    ?? 'usuario');
            $status = trim($_POST['status']   ?? 'Ativo');

            if (!$id || !$nome || !$email) {
                $this->json(['status' => 'erro', 'msg' => 'ID, nome e email são obrigatórios']);
            }

            if ($model->atualizar($id, $nome, $email, $nivel, $status, $senha)) {
                $this->json(['status' => 'ok', 'msg' => 'Usuário atualizado']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao atualizar usuário']);
        }

        if ($acao === 'deletar') {
            $id = intval($_POST['id'] ?? 0);
            if (!$id) {
                $this->json(['status' => 'erro', 'msg' => 'ID obrigatório']);
            }
            if ($model->deletar($id)) {
                $this->json(['status' => 'ok', 'msg' => 'Usuário removido']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao remover usuário']);
        }

        $this->json(['status' => 'erro', 'msg' => 'Ação inválida']);
    }
}
