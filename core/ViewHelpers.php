<?php

if (!function_exists('format_datetime_br')) {
    /**
     * Formata data/hora para PT-BR amigável.
     * Exemplo: "Hoje às 14:30", "Ontem às 09:15", "08/04/2026 às 18:10".
     */
    function format_datetime_br(?string $value): string
    {
        if (empty($value)) {
            return '—';
        }

        $ts = strtotime($value);
        if ($ts === false) {
            return $value;
        }

        $todayStart = strtotime(date('Y-m-d'));
        $dayStart = strtotime(date('Y-m-d', $ts));

        if ($dayStart === $todayStart) {
            return 'Hoje às ' . date('H:i', $ts);
        }

        if ($dayStart === strtotime('-1 day', $todayStart)) {
            return 'Ontem às ' . date('H:i', $ts);
        }

        if ($dayStart === strtotime('+1 day', $todayStart)) {
            return 'Amanhã às ' . date('H:i', $ts);
        }

        return date('d/m/Y \\à\\s H:i', $ts);
    }
}

if (!function_exists('format_date_br')) {
    /**
     * Formata somente data para PT-BR.
     * Exemplo: "Hoje", "Ontem", "08/04/2026".
     */
    function format_date_br(?string $value): string
    {
        if (empty($value)) {
            return '—';
        }

        $ts = strtotime($value);
        if ($ts === false) {
            return $value;
        }

        $todayStart = strtotime(date('Y-m-d'));
        $dayStart = strtotime(date('Y-m-d', $ts));

        if ($dayStart === $todayStart) {
            return 'Hoje';
        }

        if ($dayStart === strtotime('-1 day', $todayStart)) {
            return 'Ontem';
        }

        if ($dayStart === strtotime('+1 day', $todayStart)) {
            return 'Amanhã';
        }

        return date('d/m/Y', $ts);
    }
}

if (!function_exists('format_time_br')) {
    /**
     * Extrai somente o horário de um valor datetime.
     * Exemplo: "14:30".
     */
    function format_time_br(?string $value): string
    {
        if (empty($value)) {
            return '—';
        }

        $ts = strtotime($value);
        if ($ts === false) {
            return '—';
        }

        return date('H:i', $ts);
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Retorna (e cria, se necessário) o token CSRF da sessão atual.
     */
    function csrf_token(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return (string) $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_input')) {
    /**
     * Imprime um input hidden com token CSRF para formulários HTML.
     */
    function csrf_input(): void
    {
        echo '<input type="hidden" name="_csrf" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
    }
}
