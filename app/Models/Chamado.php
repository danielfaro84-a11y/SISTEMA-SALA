<?php
require_once BASE_PATH . '/core/Model.php';

/**
 * Modelo do domínio de chamados com regras de setor e histórico.
 */
class Chamado extends Model {
    /**
     * Mapa oficial de categorias agrupadas por setor responsável.
     */
    public static function categoriasPorSetor(): array {
        return [
            'NTI' => [
                'TV',
                'Ponto de Rede',
                'Cabo HDMI',
                'Troca de Teclado',
                'Troca de Mouse',
                'Datashow',
            ],
            'Apoio' => [
                'Ar-condicionado',
                'Abrir Sala',
            ],
            'Manutenção' => [
                'Tomada',
                'Lâmpada Queimada',
                'Piso Tátil Solto',
                'Problema em Porta',
                'Instalação de Suporte de TV',
                'Troca de Teto',
                'Infraestrutura',
            ],
        ];
    }

    /**
     * Resolve o setor responsável a partir da categoria selecionada.
     */
    public static function setorPorCategoria(string $categoria): string {
        $categoriaNorm = strtolower(trim($categoria));
        foreach (self::categoriasPorSetor() as $setor => $categorias) {
            foreach ($categorias as $cat) {
                if (strtolower($cat) === $categoriaNorm) {
                    return $setor;
                }
            }
        }

        return 'Manutenção';
    }

    /**
     * Lista todos os chamados com dados de relacionamento.
     */
    public function listarTodos(): array {
        $res = $this->db->query("
            SELECT c.*, e.nome equipamento, u.nome usuario, s.nome_sala
            FROM chamados c
            LEFT JOIN equipamentos e ON e.id = c.equipamento_id
            LEFT JOIN usuarios u ON u.id = c.usuario_id
            LEFT JOIN salas s ON s.id = c.sala_id
            ORDER BY c.data_abertura DESC
        ");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        return $rows;
    }

    /**
     * Lista chamados criados por um usuário específico.
     */
    public function listarPorUsuario(int $usuarioId): array {
        $stmt = $this->db->prepare(" 
            SELECT c.*, e.nome equipamento, u.nome usuario, s.nome_sala
            FROM chamados c
            LEFT JOIN equipamentos e ON e.id = c.equipamento_id
            LEFT JOIN usuarios u ON u.id = c.usuario_id
            LEFT JOIN salas s ON s.id = c.sala_id
            WHERE c.usuario_id = ?
            ORDER BY c.data_abertura DESC
        ");
        $stmt->bind_param('i', $usuarioId);
        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        if ($result instanceof mysqli_result) {
            while ($r = $result->fetch_assoc()) $rows[] = $r;
        }
        return $rows;
    }

    /**
     * Lista chamados por setor responsável.
     */
    public function listarPorSetor(string $setor): array {
        $stmt = $this->db->prepare(" 
            SELECT c.*, e.nome equipamento, u.nome usuario, s.nome_sala
            FROM chamados c
            LEFT JOIN equipamentos e ON e.id = c.equipamento_id
            LEFT JOIN usuarios u ON u.id = c.usuario_id
            LEFT JOIN salas s ON s.id = c.sala_id
            WHERE c.setor_responsavel = ?
            ORDER BY c.data_abertura DESC
        ");
        $stmt->bind_param('s', $setor);
        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        if ($result instanceof mysqli_result) {
            while ($r = $result->fetch_assoc()) $rows[] = $r;
        }
        return $rows;
    }

    /**
     * Lista chamados não resolvidos.
     */
    public function listarAbertos(): array {
        $res = $this->db->query("
            SELECT c.*, e.nome equipamento, u.nome usuario, s.nome_sala
            FROM chamados c
            LEFT JOIN equipamentos e ON e.id = c.equipamento_id
            LEFT JOIN usuarios u ON u.id = c.usuario_id
            LEFT JOIN salas s ON s.id = c.sala_id
            WHERE c.status != 'Resolvido'
            ORDER BY c.data_abertura DESC
        ");
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        return $rows;
    }

    /**
     * Lista chamados abertos filtrando por setor.
     */
    public function listarAbertosPorSetor(string $setor): array {
        $stmt = $this->db->prepare(" 
            SELECT c.*, e.nome equipamento, u.nome usuario, s.nome_sala
            FROM chamados c
            LEFT JOIN equipamentos e ON e.id = c.equipamento_id
            LEFT JOIN usuarios u ON u.id = c.usuario_id
            LEFT JOIN salas s ON s.id = c.sala_id
            WHERE c.status != 'Resolvido' AND c.setor_responsavel = ?
            ORDER BY c.data_abertura DESC
        ");
        $stmt->bind_param('s', $setor);
        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        if ($result instanceof mysqli_result) {
            while ($r = $result->fetch_assoc()) $rows[] = $r;
        }
        return $rows;
    }

    /**
     * Busca um chamado pelo ID com joins necessários para exibição.
     */
    public function encontrarPorId(int $id): ?array {
        $stmt = $this->db->prepare(" 
            SELECT c.*, e.nome equipamento, u.nome usuario, s.nome_sala
            FROM chamados c
            LEFT JOIN equipamentos e ON e.id = c.equipamento_id
            LEFT JOIN usuarios u ON u.id = c.usuario_id
            LEFT JOIN salas s ON s.id = c.sala_id
            WHERE c.id = ?
        ");
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            return $result->fetch_assoc() ?: null;
        }

        $id = (int) $id;
        $res = $this->db->query(" 
            SELECT c.*, e.nome equipamento, u.nome usuario, s.nome_sala
            FROM chamados c
            LEFT JOIN equipamentos e ON e.id = c.equipamento_id
            LEFT JOIN usuarios u ON u.id = c.usuario_id
            LEFT JOIN salas s ON s.id = c.sala_id
            WHERE c.id = {$id}
        ");
        if ($res instanceof mysqli_result) {
            return $res->fetch_assoc() ?: null;
        }

        return null;
    }

    /**
     * Cria chamado e registra evento inicial no histórico.
     */
    public function criar(?int $equipamento_id, int $sala_id, int $usuario_id, string $categoria, string $setorResponsavel, string $descricao, string $autorNome = 'Usuário'): bool {
        $stmt = $this->db->prepare("INSERT INTO chamados (equipamento_id, sala_id, usuario_id, categoria, setor_responsavel, descricao, status, data_abertura) VALUES (NULLIF(?, 0), ?, ?, ?, ?, ?, 'Pendente', NOW())");
        $stmt->bind_param('iiisss', $equipamento_id, $sala_id, $usuario_id, $categoria, $setorResponsavel, $descricao);
        $ok = $stmt->execute();
        if (!$ok) {
            return false;
        }

        $chamadoId = (int) $this->db->insert_id;
        $this->registrarHistorico(
            $chamadoId,
            $usuario_id,
            $autorNome,
            'Abertura',
            "Chamado aberto para o setor {$setorResponsavel} na categoria {$categoria}."
        );

        return true;
    }

    /**
     * Atualiza status e opcionalmente inclui comentário auditável.
     */
    public function atualizar(int $id, string $status, string $comentario, string $autor = 'Admin', ?int $usuarioId = null): bool {
        $antes = $this->encontrarPorId($id);
        $statusAnterior = $antes['status'] ?? 'Não definido';

        $comentario = trim($comentario);
        if ($comentario !== '') {
            $mensagem = '[' . $autor . '] ' . $comentario;
            $stmt = $this->db->prepare("UPDATE chamados SET status=?, descricao=CONCAT(descricao,'\n',?) WHERE id=?");
            $stmt->bind_param('ssi', $status, $mensagem, $id);
            $ok = $stmt->execute();
            if ($ok) {
                $detalhes = "Status alterado de {$statusAnterior} para {$status}. Comentário: {$comentario}";
                $this->registrarHistorico($id, $usuarioId, $autor, 'Atualização de Status', $detalhes);
            }
            return $ok;
        }

        $stmt = $this->db->prepare("UPDATE chamados SET status=? WHERE id=?");
        $stmt->bind_param('si', $status, $id);
        $ok = $stmt->execute();
        if ($ok) {
            $detalhes = "Status alterado de {$statusAnterior} para {$status}.";
            $this->registrarHistorico($id, $usuarioId, $autor, 'Atualização de Status', $detalhes);
        }
        return $ok;
    }

    /**
     * Retorna trilha histórica de alterações de um chamado.
     */
    public function listarHistorico(int $chamadoId): array {
        $stmt = $this->db->prepare(" 
            SELECT h.*, u.nome as usuario_nome
            FROM chamados_historico h
            LEFT JOIN usuarios u ON u.id = h.usuario_id
            WHERE h.chamado_id = ?
            ORDER BY h.criado_em ASC, h.id ASC
        ");
        $stmt->bind_param('i', $chamadoId);
        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        if ($result instanceof mysqli_result) {
            while ($r = $result->fetch_assoc()) {
                $rows[] = $r;
            }
        }
        return $rows;
    }

    /**
     * Persiste um registro de auditoria no histórico do chamado.
     */
    public function registrarHistorico(int $chamadoId, ?int $usuarioId, string $autorNome, string $acao, string $detalhes = ''): bool {
        $stmt = $this->db->prepare(" 
            INSERT INTO chamados_historico (chamado_id, usuario_id, autor_nome, acao, detalhes)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param('iisss', $chamadoId, $usuarioId, $autorNome, $acao, $detalhes);
        return $stmt->execute();
    }

    /**
     * Conta chamados com status Aberto para dashboard.
     */
    public function totalAbertos(): int {
        return (int) $this->db->query("SELECT COUNT(*) t FROM chamados WHERE status='Aberto'")->fetch_assoc()['t'];
    }
}
