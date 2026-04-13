<?php
require_once __DIR__ . '/../config/path.php';

// Endpoint legado desativado: autenticação oficial em GET/POST /login.
header('Location: ' . BASE_URL . 'login', true, 302);
exit;
