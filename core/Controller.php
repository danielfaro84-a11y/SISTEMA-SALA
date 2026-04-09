<?php
abstract class Controller {
    /**
     * Renderiza uma view dentro do layout (header + content + footer).
     *
     * @param string $view   Caminho relativo a views/, sem extensão. Ex: 'salas/listar'
     * @param array  $data   Variáveis a serem extraídas para o escopo da view
     */
    protected function render(string $view, array $data = []): void {
        extract($data, EXTR_SKIP);
        require_once BASE_PATH . '/views/layout/header.php';
        require_once BASE_PATH . '/views/' . $view . '.php';
        require_once BASE_PATH . '/views/layout/footer.php';
    }

    /** Redireciona para uma rota relativa à BASE_URL. */
    protected function redirect(string $path): void {
        header('Location: ' . BASE_URL . ltrim($path, '/'));
        exit;
    }

    /** Verifica autenticação; redireciona para login se não autenticado. */
    protected function requireAuth(): void {
        if (!isset($_SESSION['usuario'])) {
            $this->redirect('login');
        }
    }

    /** Verifica se é admin; redireciona para dashboard se não for. */
    protected function requireAdmin(): void {
        if (!$this->hasRole(['admin', 'administrador'])) {
            $this->redirect('dashboard');
        }
    }

    /** Retorna o nível do usuário normalizado (lowercase, sem espaços). */
    protected function userRole(): string {
        return strtolower(trim($_SESSION['nivel'] ?? 'usuario'));
    }

    /** Verifica se o usuário tem um dos níveis informados. */
    protected function hasRole(array $roles): bool {
        $this->requireAuth();
        $role = $this->userRole();
        $normalized = array_map(fn($r) => strtolower(trim((string) $r)), $roles);
        return in_array($role, $normalized, true);
    }

    /** Exige um dos perfis permitidos, redirecionando para dashboard caso contrário. */
    protected function requireRole(array $roles): void {
        if (!$this->hasRole($roles)) {
            $this->redirect('dashboard');
        }
    }

    /** Retorna conexão MySQLi (singleton por request). */
    protected function db(): mysqli {
        static $conn = null;
        if ($conn === null) {
            $conn = (new Database())->connect();
        }
        return $conn;
    }

    /** Responde com JSON e termina a execução. */
    protected function json(array $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /** Retorna true se o usuário é admin. */
    protected function isAdmin(): bool {
        return $this->hasRole(['admin', 'administrador']);
    }
}
