<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Equipamento.php';
require_once BASE_PATH . '/app/Models/InventarioVerificacao.php';

/**
 * API do módulo de inventário.
 *
 * GET  api/inventario?patrimonio=XXX  → busca equipamento pelo patrimônio
 * POST api/inventario  acao=registrar → salva verificação
 * GET  api/inventario?acao=resumo     → resumo do dia (admin)
 */
class InventarioApiController extends Controller {

    public function handle(): void {
        header('Content-Type: application/json; charset=utf-8');

        if (!isset($_SESSION['usuario'])) {
            $this->json(['status' => 'erro', 'msg' => 'Não autenticado'], 401);
        }

        if (!$this->hasRole(['admin', 'administrador', 'nti'])) {
            $this->json(['status' => 'erro', 'msg' => 'Acesso negado'], 403);
        }

        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        // ── GET: buscar equipamento por patrimônio ─────────────────────────────
        if ($method === 'GET') {
            $patrimonio = trim($_GET['patrimonio'] ?? '');
            $acao       = trim($_GET['acao'] ?? '');

            if ($acao === 'resumo') {
                $model  = new InventarioVerificacao();
                $resumo = $model->resumoHoje();
                $this->json(['status' => 'ok', 'data' => $resumo]);
            }

            if ($patrimonio === '') {
                $this->json(['status' => 'erro', 'msg' => 'Informe o número de patrimônio'], 400);
            }

            $equip = (new Equipamento())->buscarPorPatrimonio($patrimonio);
            if (!$equip) {
                $this->json(['status' => 'nao_encontrado', 'msg' => 'Nenhum equipamento encontrado com este patrimônio'], 404);
            }

            // Retorna apenas os campos necessários para a tela
            $this->json([
                'status' => 'ok',
                'data'   => [
                    'id'                => (int) $equip['id'],
                    'nome'              => $equip['nome'],
                    'tipo'              => $equip['tipo'],
                    'marca'             => $equip['marca'] ?? '',
                    'modelo'            => $equip['modelo'] ?? '',
                    'numero_serie'      => $equip['numero_serie'] ?? '',
                    'numero_patrimonio' => $equip['numero_patrimonio'] ?? '',
                    'sala_id'           => (int) ($equip['sala_id'] ?? 0),
                    'nome_sala'         => $equip['nome_sala'] ?? 'Sem sala',
                    'status_cadastrado' => $equip['status'] ?? '',
                ],
            ]);
        }

        // ── POST: registrar verificação ────────────────────────────────────────
        if ($method === 'POST') {
            $acao = trim($_POST['acao'] ?? '');

            if ($acao !== 'registrar') {
                $this->json(['status' => 'erro', 'msg' => 'Ação desconhecida'], 400);
            }

            $equipamento_id   = (int) ($_POST['equipamento_id'] ?? 0);
            $local_confirmado = ($_POST['local_confirmado'] ?? '1') === '1';
            $local_atual      = trim($_POST['local_atual'] ?? '');
            $status_verificado = trim($_POST['status_verificado'] ?? '');
            $observacao       = trim($_POST['observacao'] ?? '');
            $usuario_id       = (int) ($_SESSION['id'] ?? 0);

            if ($equipamento_id <= 0) {
                $this->json(['status' => 'erro', 'msg' => 'Equipamento inválido'], 400);
            }

            $statusValidos = ['Funcionando', 'Com Defeito', 'Em Manutenção'];
            if (!in_array($status_verificado, $statusValidos, true)) {
                $this->json(['status' => 'erro', 'msg' => 'Status verificado inválido'], 400);
            }

            if (!$local_confirmado && $local_atual === '') {
                $this->json(['status' => 'erro', 'msg' => 'Informe o local atual do equipamento'], 400);
            }

            $model = new InventarioVerificacao();
            $ok    = $model->registrar(
                $equipamento_id,
                $usuario_id,
                $local_confirmado,
                $status_verificado,
                $local_atual,
                $observacao
            );

            if ($ok) {
                $this->json(['status' => 'ok', 'msg' => 'Verificação registrada com sucesso']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao registrar verificação'], 500);
        }

        $this->json(['status' => 'erro', 'msg' => 'Método não suportado'], 405);
    }
}
