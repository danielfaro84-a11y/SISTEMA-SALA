<?php
/**
 * Middleware de tratamento de erros e exceções
 * Padroniza respostas de erro e logging
 */
class ErrorHandler {
    private static bool $initialized = false;

    public static function init(): void {
        if (self::$initialized) {
            return;
        }

        // Handler para erros do PHP
        set_error_handler([self::class, 'handleError']);

        // Handler para exceções não capturadas
        set_exception_handler([self::class, 'handleException']);

        // Handler para erros fatais
        register_shutdown_function([self::class, 'handleShutdown']);

        self::$initialized = true;
    }

    public static function handleError(int $errno, string $errstr, string $errfile, int $errline): bool {
        // Ignora erros suprimidos com @
        if (!(error_reporting() & $errno)) {
            return false;
        }

        $errorMessage = "PHP Error [$errno]: $errstr in $errfile on line $errline";

        // Log do erro
        error_log($errorMessage);

        // Em desenvolvimento, mostra o erro
        if (app_env() === 'development') {
            echo "<div style='background:#f8d7da;color:#721c24;padding:10px;margin:10px;border:1px solid #f5c6cb;border-radius:4px;'>";
            echo "<strong>Erro:</strong> " . htmlspecialchars($errorMessage);
            echo "</div>";
        }

        return true;
    }

    public static function handleException(Throwable $exception): void {
        $errorMessage = "Uncaught Exception: " . $exception->getMessage() .
                       " in " . $exception->getFile() . " on line " . $exception->getLine();

        // Log do erro
        error_log($errorMessage);
        error_log("Stack trace: " . $exception->getTraceAsString());

        // Em desenvolvimento, mostra detalhes
        if (app_env() === 'development') {
            http_response_code(500);
            echo "<div style='background:#f8d7da;color:#721c24;padding:20px;margin:20px;border:1px solid #f5c6cb;border-radius:4px;font-family:monospace;'>";
            echo "<h2>Erro Interno do Servidor</h2>";
            echo "<p><strong>Exceção:</strong> " . htmlspecialchars($exception->getMessage()) . "</p>";
            echo "<p><strong>Arquivo:</strong> " . htmlspecialchars($exception->getFile()) . "</p>";
            echo "<p><strong>Linha:</strong> " . $exception->getLine() . "</p>";
            echo "<h3>Stack Trace:</h3>";
            echo "<pre>" . htmlspecialchars($exception->getTraceAsString()) . "</pre>";
            echo "</div>";
        } else {
            // Em produção, página de erro genérica
            http_response_code(500);
            echo "<div style='font-family:sans-serif;padding:40px;text-align:center;'>";
            echo "<h1>500 - Erro Interno do Servidor</h1>";
            echo "<p>Ocorreu um erro inesperado. Tente novamente mais tarde.</p>";
            echo "<a href='" . BASE_URL . "'>Voltar ao início</a>";
            echo "</div>";
        }
    }

    public static function handleShutdown(): void {
        $error = error_get_last();
        if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
            $errorMessage = "Fatal Error: " . $error['message'] .
                           " in " . $error['file'] . " on line " . $error['line'];

            error_log($errorMessage);

            if (app_env() !== 'development') {
                http_response_code(500);
                echo "<div style='font-family:sans-serif;padding:40px;text-align:center;'>";
                echo "<h1>500 - Erro Interno do Servidor</h1>";
                echo "<p>Ocorreu um erro crítico. Nossa equipe foi notificada.</p>";
                echo "<a href='" . BASE_URL . "'>Voltar ao início</a>";
                echo "</div>";
            }
        }
    }
}