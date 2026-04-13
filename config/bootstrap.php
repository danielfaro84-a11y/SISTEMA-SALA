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
