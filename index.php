<?php
// ─── Front Controller ─────────────────────────────────────────────────────────
require_once __DIR__ . '/config/path.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/cache.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Model.php';
require_once __DIR__ . '/core/ViewHelpers.php';

// Inicia sessão uma única vez para todo o sistema
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ─── Roteamento ───────────────────────────────────────────────────────────────
$router = new Router();

// Autenticação
$router->get('',              'AuthController', 'showLogin');
$router->get('login',         'AuthController', 'showLogin');
$router->post('login',        'AuthController', 'doLogin');
$router->get('logout',        'AuthController', 'logout');

// Reset de senha
$router->get('password-reset/solicitar',  'PasswordResetController', 'solicitarReset');
$router->post('password-reset/solicitar', 'PasswordResetController', 'solicitarReset');
$router->any('password-reset/redefinir',  'PasswordResetController', 'redefinirSenha');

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
$router->get('api/equipamentos/:id',  'EquipamentoController', 'apiDetalhes');
$router->any('api/equipamentos/:id',  'EquipamentoController', 'apiAtualizar');

// Chamados
$router->get('chamados',              'ChamadoController', 'listar');
$router->get('chamados/abrir',        'ChamadoController', 'abrirForm');
$router->get('chamados/nti',          'ChamadoController', 'painelNti');
$router->get('chamados/apoio',        'ChamadoController', 'painelApoio');

// Reservas
$router->get('reservas/solicitar',    'ReservaController', 'solicitarForm');
$router->post('reservas/solicitar',   'ReservaController', 'solicitar');

// Manutenção
$router->get('manutencao',            'ManutencaoController', 'painel');
$router->get('manutencao/aprovacao',  'ManutencaoController', 'aprovacao');

// Usuários
$router->get('usuarios',              'UsuarioController', 'listar');
$router->get('usuarios/cadastro',     'UsuarioController', 'cadastroForm');

// Painel TV
$router->get('tv',                    'TvController', 'painel');

// ─── API (retornam JSON) ──────────────────────────────────────────────────────
$router->any('api/salas',         'SalaApiController',        'handle');
$router->any('api/equipamentos',  'EquipamentoApiController', 'handle');
$router->any('api/reservas',      'ReservaApiController',     'handle');
$router->any('api/chamados',      'ChamadoApiController',     'handle');
$router->any('api/usuarios',      'UsuarioApiController',     'handle');
$router->any('api/aprovacao',     'AprovacaoApiController',   'handle');
$router->any('api/notificacoes/fim-reserva', 'NotificacaoFimReservaApiController', 'handle');

$router->dispatch();
