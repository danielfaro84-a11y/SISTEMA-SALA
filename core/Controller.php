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
        if (!$this->hasRole(['admin', 'administrador', 'reitoria'])) {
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

    /** Verifica se o usuário é admin ou reitoria (acesso completo). */
    protected function isAdmin(): bool {
        return $this->hasRole(['admin', 'administrador', 'reitoria']);
    }

    /** Responde com JSON e termina a execução. */
    protected function json(array $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /** Valida token CSRF para prevenir ataques cross-site request forgery. */
    protected function validateCsrf(): void {
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['_csrf'] ?? '')) {
            http_response_code(403);
            die('CSRF token inválido.');
        }
    }

    /** Verifica se o usuário tem uma permissão específica. */
    protected function hasPermission(string $permission): bool {
        $this->requireAuth();
        $userLevel = $this->userRole();
        return AccessControl::hasPermission($userLevel, $permission);
    }

    /** Verifica se o usuário tem qualquer uma das permissões. */
    protected function hasAnyPermission(array $permissions): bool {
        $this->requireAuth();
        $userLevel = $this->userRole();
        return AccessControl::hasAnyPermission($userLevel, $permissions);
    }

    /** Exige uma permissão específica. */
    protected function requirePermission(string $permission): void {
        if (!$this->hasPermission($permission)) {
            $this->redirect('dashboard');
        }
    }

    /** Exige qualquer uma das permissões. */
    protected function requireAnyPermission(array $permissions): void {
        if (!$this->hasAnyPermission($permissions)) {
            $this->redirect('dashboard');
        }
    }
}
