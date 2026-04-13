<?php
// ─── Front Controller ─────────────────────────────────────────────────────────
require_once __DIR__ . '/config/path.php';
require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/cache.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Model.php';
require_once __DIR__ . '/core/ViewHelpers.php';

// ─── Hardening de Sessão e Headers de Segurança ──────────────────────────────
// Detecta HTTPS para aplicar cookie seguro em produção.
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || ((int) ($_SERVER['SERVER_PORT'] ?? 0) === 443);

// Força HTTPS em produção para proteger credenciais/cookies em trânsito.
if (PHP_SAPI !== 'cli' && app_force_https() && !$isHttps) {
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    header('Location: https://' . $host . $uri, true, 301);
    exit;
}

// Ajusta parâmetros da sessão antes de iniciar (mitiga fixation/hijacking).
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    if ($isHttps) {
        ini_set('session.cookie_secure', '1');
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    // Opcional: sessão em Redis para ambientes com múltiplas instâncias.
    $useRedisSession = env('SESSION_DRIVER', 'files') === 'redis';
    if ($useRedisSession && class_exists('Redis')) {
        $redisHost = env('REDIS_HOST', '127.0.0.1');
        $redisPort = env('REDIS_PORT', '6379');
        $redisDb = env('REDIS_DB', '0');
        ini_set('session.save_handler', 'redis');
        ini_set('session.save_path', "tcp://{$redisHost}:{$redisPort}?database={$redisDb}");
    }
}

// Inicia sessão uma única vez para todo o sistema.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Garante token CSRF por sessão para formulários e requisições AJAX.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Headers HTTP defensivos básicos para reduzir vetores comuns no navegador.
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: frame-ancestors 'self'; base-uri 'self'; form-action 'self'");

// Validação CSRF global para métodos que alteram estado.
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
    $providedCsrf = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    $validCsrf = is_string($providedCsrf)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $providedCsrf);

    if (!$validCsrf) {
        $uriPath = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
        $basePath = trim(parse_url(BASE_URL, PHP_URL_PATH), '/');
        if ($basePath !== '' && str_starts_with($uriPath, $basePath)) {
            $uriPath = trim(substr($uriPath, strlen($basePath)), '/');
        }

        if (str_starts_with($uriPath, 'api/')) {
            http_response_code(419);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['status' => 'erro', 'msg' => 'Token CSRF inválido ou ausente']);
            exit;
        }

        http_response_code(419);
        echo '<div style="font-family:sans-serif;padding:40px"><h1>419 - Requisição inválida</h1><p>Token de segurança inválido. Recarregue a página e tente novamente.</p></div>';
        exit;
    }
}

// ─── Roteamento ───────────────────────────────────────────────────────────────
$router = new Router();

// Autenticação
$router->get('',              'AuthController', 'showLogin');
$router->get('login',         'AuthController', 'showLogin');
$router->post('login',        'AuthController', 'doLogin');
$router->post('logout',       'AuthController', 'logout');

// Dashboard
$router->get('dashboard',     'DashboardController', 'index');

// Salas
$router->get('salas',                 'SalaController', 'listar');
$router->get('salas/cadastro',        'SalaController', 'cadastroForm');
$router->get('salas/detalhes',        'SalaController', 'detalhes');
$router->get('salas/calendario',      'SalaController', 'calendario');

// Equipamentos
$router->get('equipamentos',          'EquipamentoController', 'listar');
$router->get('equipamentos/cadastro', 'EquipamentoController', 'cadastroForm');

// Inventário
$router->get('equipamentos/inventario', 'InventarioController', 'index');

// Chamados
$router->get('chamados',              'ChamadoController', 'listar');
$router->get('chamados/abrir',        'ChamadoController', 'abrirForm');
$router->get('chamados/nti',          'ChamadoController', 'painelNti');
$router->get('chamados/apoio',        'ChamadoController', 'painelApoio');
$router->get('chamados/manutencao',   'ChamadoController', 'painelManutencao');
$router->get('chamados/categorias',   'ChamadoCategoriaController', 'index');
$router->post('chamados/categorias/criar', 'ChamadoCategoriaController', 'criar');
$router->post('chamados/categorias/status', 'ChamadoCategoriaController', 'atualizarStatus');
$router->post('chamados/categorias/editar', 'ChamadoCategoriaController', 'editar');
$router->post('chamados/categorias/deletar', 'ChamadoCategoriaController', 'deletar');

// Reservas
$router->get('reservas/solicitar',    'ReservaController', 'solicitarForm');
$router->post('reservas/solicitar',   'ReservaController', 'solicitar');

// Manutenção
$router->get('manutencao',            'ManutencaoController', 'painel');
$router->get('manutencao/aprovacao',  'ManutencaoController', 'aprovacao');

// Usuários
$router->get('usuarios',              'UsuarioController', 'listar');
$router->get('usuarios/cadastro',     'UsuarioController', 'cadastroForm');

// Auditoria (admin)
$router->get('auditoria',             'AuditoriaController', 'index');

// Painel TV
$router->get('tv',                    'TvController', 'painel');

// ─── API (retornam JSON) ──────────────────────────────────────────────────────
$router->any('api/salas',         'SalaApiController',        'handle');
$router->any('api/equipamentos',  'EquipamentoApiController', 'handle');
$router->any('api/reservas',      'ReservaApiController',     'handle');
$router->any('api/chamados',      'ChamadoApiController',     'handle');
$router->any('api/usuarios',      'UsuarioApiController',     'handle');
$router->any('api/aprovacao',     'AprovacaoApiController',   'handle');
$router->any('api/inventario',    'InventarioApiController',  'handle');
$router->any('api/notificacoes/fim-reserva', 'NotificacaoFimReservaApiController', 'handle');

$router->dispatch();
