<?php
require_once __DIR__ . '/../config/path.php';

// Endpoint legado desativado: logout oficial é POST /logout com CSRF.
header('Location: ' . BASE_URL . 'login', true, 302);
exit;
?>