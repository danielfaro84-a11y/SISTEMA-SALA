<?php
require_once BASE_PATH . '/core/Model.php';

/**
 * Modelo para cadastro de categorias de chamados por setor responsável.
 */
class ChamadoCategoria extends Model {
    /**
     * Evita recriar tabela/seed em chamadas repetidas no mesmo request.
     */
    private static bool $initialized = false;

    /**
     * Categorias padrão para bootstrap quando o cadastro ainda está vazio.
     */
    private function categoriasPadrao(): array {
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
     * Cria tabela e semeia categorias padrão quando necessário.
     */
    private function ensureInitialized(): void {
        if (self::$initialized) {
            return;
        }

        $stmt = $this->db->prepare("CREATE TABLE IF NOT EXISTS chamado_categorias (
            id INT AUTO_INCREMENT PRIMARY KEY,
            categoria VARCHAR(120) NOT NULL,
            setor_responsavel VARCHAR(50) NOT NULL,
            ativo TINYINT(1) NOT NULL DEFAULT 1,
            criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_chamado_categorias_categoria (categoria)
        )");
        $stmt->execute();

        $stmtCount = $this->db->prepare("SELECT COUNT(*) t FROM chamado_categorias");
        $stmtCount->execute();
        $result = $stmtCount->get_result();
        $total = 0;
        if ($result instanceof mysqli_result) {
            $row = $result->fetch_assoc();
            $total = (int) ($row['t'] ?? 0);
        }

        if ($total === 0) {
            $stmt = $this->db->prepare("INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo) VALUES (?, ?, 1)");
            if ($stmt) {
                foreach ($this->categoriasPadrao() as $setor => $categorias) {
                    foreach ($categorias as $categoria) {
                        $stmt->bind_param('ss', $categoria, $setor);
                        $stmt->execute();
                    }
                }
                $stmt->close();
            }
        }

        self::$initialized = true;
    }

    /**
     * Lista todas as categorias cadastradas para administração.
     */
    public function listarTodas(): array {
        $this->ensureInitialized();

        $stmt = $this->db->prepare("SELECT id, categoria, setor_responsavel, ativo, criado_em, atualizado_em FROM chamado_categorias ORDER BY setor_responsavel, categoria");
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
     * Retorna categorias ativas agrupadas por setor para o formulário de abertura.
     */
    public function listarAtivasPorSetor(): array {
        $this->ensureInitialized();

        $stmt = $this->db->prepare("SELECT categoria, setor_responsavel FROM chamado_categorias WHERE ativo = 1 ORDER BY setor_responsavel, categoria");
        $stmt->execute();
        $result = $stmt->get_result();
        $grupos = [];
        if ($result instanceof mysqli_result) {
            while ($r = $result->fetch_assoc()) {
                $setor = trim((string) ($r['setor_responsavel'] ?? ''));
                $categoria = trim((string) ($r['categoria'] ?? ''));
                if ($setor === '' || $categoria === '') {
                    continue;
                }
                if (!isset($grupos[$setor])) {
                    $grupos[$setor] = [];
                }
                $grupos[$setor][] = $categoria;
            }
        }

        if (!empty($grupos)) {
            return $grupos;
        }

        return $this->categoriasPadrao();
    }

    /**
     * Descobre setor responsável a partir da categoria cadastrada.
     */
    public function setorPorCategoria(string $categoria): string {
        $this->ensureInitialized();

        $categoria = trim($categoria);
        if ($categoria === '') {
            return 'Manutenção';
        }

        $stmt = $this->db->prepare("SELECT setor_responsavel FROM chamado_categorias WHERE categoria = ? AND ativo = 1 LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('s', $categoria);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result instanceof mysqli_result) {
                $row = $result->fetch_assoc();
                if (!empty($row['setor_responsavel'])) {
                    return (string) $row['setor_responsavel'];
                }
            }
        }

        foreach ($this->categoriasPadrao() as $setor => $categorias) {
            foreach ($categorias as $cat) {
                if (strtolower($cat) === strtolower($categoria)) {
                    return $setor;
                }
            }
        }

        return 'Manutenção';
    }

    /**
     * Cria nova categoria para um setor.
     */
    public function criar(string $categoria, string $setorResponsavel): bool {
        $this->ensureInitialized();

        $stmt = $this->db->prepare("INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo) VALUES (?, ?, 1)");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('ss', $categoria, $setorResponsavel);
        return $stmt->execute();
    }

    /**
     * Ativa ou desativa categoria existente.
     */
    public function atualizarStatus(int $id, int $ativo): bool {
        $this->ensureInitialized();

        $stmt = $this->db->prepare("UPDATE chamado_categorias SET ativo = ? WHERE id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('ii', $ativo, $id);
        return $stmt->execute();
    }

    /**
     * Atualiza categoria existente (nome e/ou setor).
     */
    public function atualizar(int $id, string $categoria, string $setorResponsavel): bool {
        $this->ensureInitialized();

        $stmt = $this->db->prepare("UPDATE chamado_categorias SET categoria = ?, setor_responsavel = ? WHERE id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('ssi', $categoria, $setorResponsavel, $id);
        return $stmt->execute();
    }

    /**
     * Remove categoria do sistema.
     */
    public function deletar(int $id): bool {
        $this->ensureInitialized();

        $stmt = $this->db->prepare("DELETE FROM chamado_categorias WHERE id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    /**
     * Busca categoria por ID.
     */
    public function encontrarPorId(int $id): ?array {
        $this->ensureInitialized();

        $stmt = $this->db->prepare("SELECT id, categoria, setor_responsavel, ativo FROM chamado_categorias WHERE id = ?");
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            return $result->fetch_assoc() ?: null;
        }
        return null;
    }
}
