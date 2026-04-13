<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/core/InputValidator.php';
require_once BASE_PATH . '/core/AuditLogger.php';
require_once BASE_PATH . '/app/Models/Usuario.php';

/**
 * API administrativa para gestão de usuários do sistema.
 */
class UsuarioApiController extends Controller {
    /**
     * Processa listagem e ações de CRUD para usuários.
     */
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

        $acao = $_POST['acao'] ?? null;

        if ($acao === 'criar') {
            $nome   = trim($_POST['nome']   ?? '');
            $email  = trim($_POST['email']  ?? '');
            $senha  = trim($_POST['senha']  ?? '');
            $nivel  = trim($_POST['nivel']  ?? 'usuario');
            $status = trim($_POST['status'] ?? 'Ativo');

            $requiredError = InputValidator::required($_POST, ['nome', 'email', 'senha']);
            if ($requiredError) {
                $this->json(['status' => 'erro', 'msg' => $requiredError]);
            }

            if (!InputValidator::validEmail($email)) {
                $this->json(['status' => 'erro', 'msg' => 'E-mail inválido']);
            }

            $reason = null;
            if (!InputValidator::strongPassword($senha, $reason)) {
                $this->json(['status' => 'erro', 'msg' => $reason ?? 'Senha fora da política']);
            }

            if ($model->criar($nome, $email, $senha, $nivel, $status)) {
                AuditLogger::log('usuario.criar', ['target_email' => $email, 'nivel' => $nivel, 'status' => $status]);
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

            if (!$id) {
                $this->json(['status' => 'erro', 'msg' => 'ID obrigatório']);
            }
            $requiredError = InputValidator::required($_POST, ['nome', 'email']);
            if ($requiredError) {
                $this->json(['status' => 'erro', 'msg' => $requiredError]);
            }
            if (!InputValidator::validEmail($email)) {
                $this->json(['status' => 'erro', 'msg' => 'E-mail inválido']);
            }

            if ($senha !== '') {
                $reason = null;
                if (!InputValidator::strongPassword($senha, $reason)) {
                    $this->json(['status' => 'erro', 'msg' => $reason ?? 'Senha fora da política']);
                }
            }

            if ($model->atualizar($id, $nome, $email, $nivel, $status, $senha)) {
                AuditLogger::log('usuario.editar', ['target_id' => $id, 'target_email' => $email, 'nivel' => $nivel, 'status' => $status]);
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
                AuditLogger::log('usuario.deletar', ['target_id' => $id]);
                $this->json(['status' => 'ok', 'msg' => 'Usuário removido']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao remover usuário']);
        }

        $this->json(['status' => 'erro', 'msg' => 'Ação inválida']);
    }
}
