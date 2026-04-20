<?php
class Router {
    private array $routes = [];

    public function get(string $path, string $controller, string $method): void {
        $this->routes[] = ['GET', $path, $controller, $method];
    }

    public function post(string $path, string $controller, string $method): void {
        $this->routes[] = ['POST', $path, $controller, $method];
    }

    public function any(string $path, string $controller, string $method): void {
        $this->routes[] = ['ANY', $path, $controller, $method];
    }

    public function dispatch(): void {
        // Força HTTPS se configurado
        if (app_force_https() && !isset($_SERVER['HTTPS'])) {
            header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
            exit;
        }

        // Content Security Policy para prevenir XSS - permite CDNs necessários
        header("Content-Security-Policy: default-src 'self'; connect-src 'self' https://cdn.jsdelivr.net https://code.jquery.com https://cdn.datatables.net; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://code.jquery.com https://cdn.datatables.net; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://cdn.datatables.net; font-src 'self' https://fonts.gstatic.com; img-src 'self' data:;");

        $httpMethod = $_SERVER['REQUEST_METHOD'];
        $uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

        // Remove base path prefix (e.g. "sistema_salas_v3_avancado")
        $base = trim(parse_url(BASE_URL, PHP_URL_PATH), '/');
        if ($base !== '' && str_starts_with($uri, $base)) {
            $uri = trim(substr($uri, strlen($base)), '/');
        }

        // Remove .php extension for backward compatibility
        $uri = preg_replace('/\.php$/', '', $uri);

        foreach ($this->routes as [$routeMethod, $path, $controller, $action]) {
            if (($routeMethod === $httpMethod || $routeMethod === 'ANY')) {
                $params = $this->matchRoute($path, $uri);
                if ($params !== false) {
                    $this->loadController($controller);
                    $ctrl = new $controller();
                    $ctrl->$action(...$params);
                    return;
                }
            }
        }

        // 404
        http_response_code(404);
        echo '<div style="font-family:sans-serif;padding:40px"><h1>404 - Página não encontrada</h1><p>URI: ' . htmlspecialchars($uri) . '</p><a href="' . BASE_URL . '">Voltar ao início</a></div>';
    }

    /**
     * Verifica se uma rota corresponde à URI e extrai parâmetros.
     */
    private function matchRoute(string $route, string $uri): array|false {
        // Converte parâmetros nomeados :param para regex
        $pattern = preg_replace('/:\w+/', '([^/]+)', $route);
        $pattern = '#^' . $pattern . '$#';

        if (preg_match($pattern, $uri, $matches)) {
            // Remove o match completo (índice 0)
            array_shift($matches);
            return $matches;
        }

        return false;
    }

    private function loadController(string $controller): void {
        // API sub-directory naming convention: ends with "ApiController"
        if (str_ends_with($controller, 'ApiController')) {
            $file = BASE_PATH . '/app/Controllers/Api/' . $controller . '.php';
        } else {
            $file = BASE_PATH . '/app/Controllers/' . $controller . '.php';
        }
        if (file_exists($file)) {
            require_once $file;
        }
    }
}
