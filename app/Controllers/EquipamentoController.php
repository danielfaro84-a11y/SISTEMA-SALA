<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Equipamento.php';
require_once BASE_PATH . '/app/Models/Sala.php';

class EquipamentoController extends Controller {
    public function listar(): void {
        $this->requireAuth();

        $pagina = (int)($_GET['pagina'] ?? 1);
        $limite = 10; // equipamentos por página
        $offset = ($pagina - 1) * $limite;

        $model = new Equipamento();
        $salaModel = new Sala();

        $total = $model->total();
        $equipamentos = $model->listarPaginado($limite, $offset);

        $totalPaginas = ceil($total / $limite);

        $this->render('equipamentos/listar', [
            'equipamentos_list' => $equipamentos,
            'salas_list' => $salaModel->listarTodas(),
            'pagina_atual' => $pagina,
            'total_paginas' => $totalPaginas,
            'total_equipamentos' => $total
        ]);
    }

    public function cadastroForm(): void {
        $this->requireAdmin();
        $model = new Sala();
        $this->render('equipamentos/cadastro', ['salas' => $model->listarTodas()]);
    }

    /**
     * API: Busca detalhes de um equipamento específico.
     */
    public function apiDetalhes($id): void {
        $this->requireAuth();
        $this->requirePermission(AccessControl::PERM_VER_EQUIPAMENTOS);

        if (!is_numeric($id)) {
            $this->json(['status' => 'error', 'msg' => 'ID inválido'], 400);
            return;
        }

        $model = new Equipamento();
        $equipamento = $model->encontrarPorId($id);

        if (!$equipamento) {
            $this->json(['status' => 'error', 'msg' => 'Equipamento não encontrado'], 404);
            return;
        }

        // Verificar se o usuário pode editar este equipamento
        if (!AccessControl::canEditEquipment(strtolower(trim($_SESSION['nivel'] ?? '')), $equipamento)) {
            $this->json(['status' => 'error', 'msg' => 'Acesso negado'], 403);
            return;
        }

        $this->json(['status' => 'ok', 'equipamento' => $equipamento]);
    }

    /**
     * API: Atualiza um equipamento específico.
     */
    public function apiAtualizar($id): void {
        $this->requireAuth();
        $this->requirePermission(AccessControl::PERM_EDITAR_EQUIPAMENTOS);

        if (!is_numeric($id)) {
            $this->json(['status' => 'error', 'msg' => 'ID inválido'], 400);
            return;
        }

        $model = new Equipamento();
        $equipamento = $model->encontrarPorId($id);

        if (!$equipamento) {
            $this->json(['status' => 'error', 'msg' => 'Equipamento não encontrado'], 404);
            return;
        }

        // Verificar se o usuário pode editar este equipamento
        if (!AccessControl::canEditEquipment(strtolower(trim($_SESSION['nivel'] ?? '')), $equipamento)) {
            $this->json(['status' => 'error', 'msg' => 'Acesso negado'], 403);
            return;
        }

        // Validar dados
        $dados = $this->validateEquipamentoData($_POST);

        if (isset($dados['error'])) {
            $this->json(['status' => 'error', 'msg' => $dados['error']], 400);
            return;
        }

        // Atualizar equipamento
        $data = $dados['data'];
        if ($model->atualizar(
            $id,
            $data['nome'],
            $data['tipo'],
            $data['sala_id'] ?? 0,
            $data['status'],
            $data['marca'],
            $data['modelo'],
            $data['numero_serie'],
            $data['numero_patrimonio'],
            $data['polegadas'],
            $data['voltagem'],
            $data['btus']
        )) {
            $this->json(['status' => 'ok', 'msg' => 'Equipamento atualizado com sucesso']);
        } else {
            $this->json(['status' => 'error', 'msg' => 'Erro ao atualizar equipamento'], 500);
        }
    }

    /**
     * Valida dados do equipamento.
     */
    private function validateEquipamentoData(array $data): array {
        $required = ['nome', 'tipo', 'status'];
        foreach ($required as $field) {
            if (empty(trim($data[$field] ?? ''))) {
                return ['error' => "Campo {$field} é obrigatório"];
            }
        }

        $tiposValidos = ['TV', 'Ar Condicionado', 'Projetor', 'Computador'];
        if (!in_array($data['tipo'], $tiposValidos)) {
            return ['error' => 'Tipo de equipamento inválido'];
        }

        $statusValidos = ['Funcionando', 'Em Manutenção', 'Com Defeito', 'Inativo'];
        if (!in_array($data['status'], $statusValidos)) {
            return ['error' => 'Status inválido'];
        }

        // Sanitizar dados
        $dadosLimpos = [
            'nome' => trim($data['nome']),
            'tipo' => $data['tipo'],
            'status' => $data['status'],
            'marca' => trim($data['marca'] ?? ''),
            'modelo' => trim($data['modelo'] ?? ''),
            'numero_serie' => trim($data['numero_serie'] ?? ''),
            'numero_patrimonio' => trim($data['numero_patrimonio'] ?? ''),
            'polegadas' => !empty($data['polegadas']) ? (int)$data['polegadas'] : null,
            'voltagem' => trim($data['voltagem'] ?? ''),
            'btus' => !empty($data['btus']) ? (int)$data['btus'] : null,
            'sala_id' => !empty($data['sala_id']) ? (int)$data['sala_id'] : null
        ];

        return ['data' => $dadosLimpos];
    }
}
