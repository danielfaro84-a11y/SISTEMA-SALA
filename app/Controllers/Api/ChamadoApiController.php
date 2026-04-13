<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/core/AuditLogger.php';
require_once BASE_PATH . '/app/Models/Chamado.php';
require_once BASE_PATH . '/app/Models/ChamadoCategoria.php';

/**
 * API REST-like para consulta, criação e atualização de chamados.
 */
class ChamadoApiController extends Controller {
    /**
     * Mapeia perfil do usuário para setor canônico de atendimento.
     */
    private function setorDoPerfil(string $nivel): ?string {
        if ($nivel === 'nti') {
            return 'NTI';
        }

        if (in_array($nivel, ['apoio', 'recepcao', 'recepção'], true)) {
            return 'Apoio';
        }

        if (in_array($nivel, ['manutencao', 'manutenção'], true)) {
            return 'Manutenção';
        }

        return null;
    }

    /**
     * Verifica autorização contextual para leitura de um chamado específico.
     */
    private function podeAcessarChamado(array $chamado, bool $isAdmin, string $nivel, int $usuarioId): bool {
        if ($isAdmin) {
            return true;
        }

        $setor = strtolower(trim((string) ($chamado['setor_responsavel'] ?? '')));
        $setorEhNti = $nivel === 'nti' && $setor === 'nti';
        $setorEhApoio = in_array($nivel, ['apoio', 'recepcao', 'recepção'], true) && $setor === 'apoio';
        $setorEhManutencao = in_array($nivel, ['manutencao', 'manutenção'], true) && in_array($setor, ['manutenção', 'manutencao'], true);
        $ehDono = intval($chamado['usuario_id'] ?? 0) === $usuarioId;

        return $setorEhNti || $setorEhApoio || $setorEhManutencao || $ehDono;
    }

    /**
     * Dispatcher único de ações GET/POST do módulo de chamados.
     */
    public function handle(): void {
        header('Content-Type: application/json; charset=utf-8');

        if (!isset($_SESSION['usuario'])) {
            $this->json(['status' => 'erro', 'msg' => 'Não autenticado'], 401);
        }

        $isAdmin    = $this->isAdmin();
        $usuario_id = intval($_SESSION['id']);
        $nivel      = strtolower(trim($_SESSION['nivel'] ?? 'usuario'));
        $model      = new Chamado();
        $categoriaModel = new ChamadoCategoria();

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            // GET atende listagem e histórico detalhado de chamado.
            $acaoGet = trim($_GET['acao'] ?? 'listar');
            if ($acaoGet === 'historico') {
                $id = intval($_GET['id'] ?? 0);
                if (!$id) {
                    $this->json(['status' => 'erro', 'msg' => 'ID obrigatório'], 400);
                }

                $chamado = $model->encontrarPorId($id);
                if (!$chamado) {
                    $this->json(['status' => 'erro', 'msg' => 'Chamado não encontrado'], 404);
                }

                if (!$this->podeAcessarChamado($chamado, $isAdmin, $nivel, $usuario_id)) {
                    $this->json(['status' => 'erro', 'msg' => 'Sem permissão para visualizar este chamado'], 403);
                }

                $historico = $model->listarHistorico($id);
                $this->json([
                    'status' => 'ok',
                    'data' => [
                        'chamado' => $chamado,
                        'historico' => $historico,
                    ],
                ]);
            }

            if ($isAdmin) {
                $chamados = $model->listarTodos();
            } elseif (in_array($nivel, ['manutencao', 'manutenção'], true)) {
                $chamados = $model->listarPorSetor('Manutenção');
            } elseif (in_array($nivel, ['recepcao', 'recepção', 'apoio'], true)) {
                $chamados = $model->listarPorSetor('Apoio');
            } elseif ($nivel === 'nti') {
                $chamados = $model->listarPorSetor('NTI');
            } else {
                $chamados = $model->listarPorUsuario($usuario_id);
            }
            $this->json(['status' => 'ok', 'data' => $chamados]);
        }

        $acao = $_POST['acao'] ?? 'criar';

        if ($acao === 'criar') {
            // Abertura sempre calcula setor responsável com base na categoria.
            $equipamento_id = intval($_POST['equipamento_id'] ?? 0);
            $sala_id        = intval($_POST['sala_id'] ?? 0);
            $categoria      = trim($_POST['categoria'] ?? '');
            $descricao      = trim($_POST['descricao'] ?? '');

            if (!$sala_id || !$categoria || !$descricao) {
                $this->json(['status' => 'erro', 'msg' => 'Sala, categoria e descrição são obrigatórias']);
            }

            $setorResponsavel = $categoriaModel->setorPorCategoria($categoria);
            $setorDoUsuario = $this->setorDoPerfil($nivel);

            // Regra de negócio: setor não pode abrir chamado para o próprio setor.
            if ($setorDoUsuario !== null && $setorDoUsuario === $setorResponsavel) {
                $this->json([
                    'status' => 'erro',
                    'msg' => 'Você não pode abrir chamado para o seu próprio setor.',
                ], 403);
            }

            $equipamentoRef = $equipamento_id > 0 ? $equipamento_id : 0;
            $autorAbertura = trim((string) ($_SESSION['usuario'] ?? 'Usuário'));

            if ($model->criar($equipamentoRef, $sala_id, $usuario_id, $categoria, $setorResponsavel, $descricao, $autorAbertura)) {
                AuditLogger::log('chamado.criar', ['usuario_id' => $usuario_id, 'sala_id' => $sala_id, 'categoria' => $categoria, 'setor' => $setorResponsavel]);
                $this->json(['status' => 'ok', 'msg' => 'Chamado aberto']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao abrir chamado']);
        }

        if ($acao === 'atualizar') {
            $id         = intval($_POST['id'] ?? 0);
            $status     = trim($_POST['status'] ?? '');
            $comentario = trim($_POST['comentario'] ?? '');

            if (!$id || !$status) {
                $this->json(['status' => 'erro', 'msg' => 'ID e status são obrigatórios']);
            }

            $chamado = $model->encontrarPorId($id);
            if (!$chamado) {
                $this->json(['status' => 'erro', 'msg' => 'Chamado não encontrado'], 404);
            }

            $setor = strtolower(trim((string) ($chamado['setor_responsavel'] ?? '')));
            $isSetorNti = $nivel === 'nti' && $setor === 'nti';
            $isSetorApoio = in_array($nivel, ['apoio', 'recepcao', 'recepção'], true) && $setor === 'apoio';
            $isSetorManutencao = in_array($nivel, ['manutencao', 'manutenção'], true) && in_array($setor, ['manutenção', 'manutencao'], true);

            if (!$isAdmin && !$isSetorNti && !$isSetorApoio && !$isSetorManutencao) {
                $this->json(['status' => 'erro', 'msg' => 'Você não pode atualizar chamados deste setor'], 403);
            }

            $autorAtualizacao = $isAdmin ? 'Admin' : ucfirst($nivel);

            if ($model->atualizar($id, $status, $comentario, $autorAtualizacao, $usuario_id)) {
                AuditLogger::log('chamado.atualizar', ['chamado_id' => $id, 'status' => $status, 'autor' => $autorAtualizacao]);
                $this->json(['status' => 'ok', 'msg' => 'Chamado atualizado']);
            }
            $this->json(['status' => 'erro', 'msg' => 'Erro ao atualizar chamado']);
        }

        $this->json(['status' => 'erro', 'msg' => 'Ação inválida']);
    }
}
