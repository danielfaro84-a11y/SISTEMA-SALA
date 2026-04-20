<?php
/**
 * Bootstrap central de configuração da aplicação.
 *
 * - Carrega variáveis de ambiente via phpdotenv (quando disponível).
 * - Disponibiliza helpers de leitura de ambiente.
 * - Inicializa Sentry opcionalmente em produção.
 */

if (!function_exists('env')) {
    function env(string $key, ?string $default = null): ?string
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($value === false || $value === null || $value === '') {
            return $default;
        }
        return (string) $value;
    }
}

if (!function_exists('app_env')) {
    function app_env(): string
    {
        return strtolower((string) env('APP_ENV', 'development'));
    }
}

if (!function_exists('app_is_production')) {
    function app_is_production(): bool
    {
        return app_env() === 'production';
    }
}

if (!function_exists('app_force_https')) {
    function app_force_https(): bool
    {
        return env('FORCE_HTTPS', app_is_production() ? 'true' : 'false') === 'true';
    }
}

// Configurações de segurança de sessão
ini_set('session.cookie_secure', app_force_https() ? 1 : 0); // Apenas HTTPS
ini_set('session.cookie_httponly', 1); // Bloqueia acesso via JS
ini_set('session.cookie_samesite', 'Strict'); // Previne CSRF cross-site
ini_set('session.gc_maxlifetime', 3600); // Expira em 1 hora

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inicializa tratamento de erros
require_once BASE_PATH . '/core/ErrorHandler.php';
ErrorHandler::init();

// Carrega constantes
require_once BASE_PATH . '/core/Constants.php';

// Carrega controle de acesso
require_once BASE_PATH . '/core/AccessControl.php';

// Carrega database antes da validação (necessário para ConfigValidator)
require_once BASE_PATH . '/config/database.php';

// Validação de configuração (apenas em desenvolvimento ou quando solicitado)
if (app_env() === 'development' || isset($_GET['validate_config'])) {
    require_once BASE_PATH . '/core/ConfigValidator.php';
    $validator = new ConfigValidator();
    if (!$validator->validate()) {
        if (PHP_SAPI === 'cli') {
            $validator->displayReport();
            exit(1);
        } else {
            echo "<div style='background:#f8d7da;color:#721c24;padding:20px;margin:20px;border:1px solid #f5c6cb;border-radius:4px;'>";
            echo "<h2>Erro de Configuração</h2>";
            echo "<p>O sistema detectou problemas de configuração que precisam ser corrigidos:</p>";
            $validator->displayReport();
            echo "</div>";
            exit;
        }
    }
}

$autoloadPath = BASE_PATH . '/vendor/autoload.php';
if (is_file($autoloadPath)) {
    require_once $autoloadPath;

    if (class_exists('Dotenv\\Dotenv')) {
        $dotenvClass = 'Dotenv\\Dotenv';
        $dotenv = $dotenvClass::createImmutable(BASE_PATH);
        $dotenv->safeLoad();
    }

    if (class_exists('Sentry\\State\\Hub') && env('SENTRY_DSN') && function_exists('Sentry\\init')) {
        call_user_func('Sentry\\init', [
            'dsn' => env('SENTRY_DSN'),
            'environment' => app_env(),
            'traces_sample_rate' => (float) env('SENTRY_TRACES_SAMPLE_RATE', '0.1'),
        ]);
    }
}
