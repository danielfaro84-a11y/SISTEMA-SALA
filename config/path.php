<?php
if (!function_exists('env')) {
	function env(string $key, ?string $default = null): ?string {
		$value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
		if ($value === false || $value === null || $value === '') {
			return $default;
		}
		return (string) $value;
	}
}

// Base path do projeto (um nível acima de config)
define('BASE_PATH', realpath(__DIR__ . '/..'));

// Caminhos da arquitetura MVC
define('APP_PATH',         BASE_PATH . '/app');
define('CONTROLLERS_PATH', BASE_PATH . '/app/Controllers');
define('MODELS_PATH',      BASE_PATH . '/app/Models');
define('VIEWS_PATH',       BASE_PATH . '/views');
define('MIDDLEWARE_PATH',  BASE_PATH . '/middleware');
define('CONFIG_PATH',      BASE_PATH . '/config');

// URL base do projeto
define('BASE_URL', env('BASE_URL', '/sistema_salas_v3_avancado/'));
