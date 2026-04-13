<?php
require_once __DIR__ . '/../../config/path.php';

// Redirecionamento permanente preservando método (POST/PUT/etc.).
header('Warning: 299 - "Deprecated endpoint /views/salas/api_reservas.php; use /api/reservas"');
header('Sunset: Wed, 31 Dec 2026 23:59:59 GMT');
header('Location: ' . BASE_URL . 'api/reservas', true, 308);
exit;