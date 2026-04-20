<?php
/**
 * Validador de Configuração do Sistema
 * Verifica se todas as configurações necessárias estão presentes e válidas
 */
class ConfigValidator {
    private array $errors = [];
    private array $warnings = [];

    /**
     * Executa todas as validações
     */
    public function validate(): bool {
        $this->validateEnvironment();
        $this->validateDatabase();
        $this->validateSecurity();
        $this->validatePaths();
        $this->validatePermissions();

        return empty($this->errors);
    }

    /**
     * Valida configurações de ambiente
     */
    private function validateEnvironment(): void {
        // APP_ENV usa padrão 'development' igual ao app_env() no bootstrap
        $appEnv = env('APP_ENV', 'development');
        
        if ($appEnv === '') {
            $this->warnings[] = "APP_ENV não definido, usando padrão: development";
            $appEnv = 'development';
        }
        
        if (!in_array($appEnv, ['development', 'production', 'testing'])) {
            $this->warnings[] = "APP_ENV '{$appEnv}' não é um valor padrão (development/production/testing)";
        }

        // DB_* têm padrões em database.php, não são obrigatórios
        if (!env('DB_HOST')) {
            $this->warnings[] = "DB_HOST não definido, usando padrão: localhost";
        }
        if (!env('DB_NAME')) {
            $this->warnings[] = "DB_NAME não definido, usando padrão: sistema_salas";
        }
        if (!env('DB_USER')) {
            $this->warnings[] = "DB_USER não definido, usando padrão: root";
        }
    }

    /**
     * Valida configurações de banco de dados
     */
    private function validateDatabase(): void {
        try {
            $db = (new Database())->connect();
            $this->checkDatabaseTables($db);
            $db->close();
        } catch (Exception $e) {
            $this->errors[] = "Falha na conexão com banco de dados: " . $e->getMessage();
        }
    }

    /**
     * Verifica se as tabelas essenciais existem
     */
    private function checkDatabaseTables(mysqli $db): void {
        $requiredTables = [
            'usuarios',
            'salas',
            'reservas',
            'equipamentos',
            'chamados',
            'chamado_categorias'
        ];

        foreach ($requiredTables as $table) {
            // SHOW TABLES LIKE não suporta bind_param diretamente
            $result = $db->query("SHOW TABLES LIKE '" . $db->real_escape_string($table) . "'");

            if (!$result || $result->num_rows === 0) {
                $this->errors[] = "Tabela obrigatória '{$table}' não encontrada no banco de dados";
            }
            if ($result) {
                $result->free();
            }
        }
    }

    /**
     * Valida configurações de segurança
     */
    private function validateSecurity(): void {
        if (app_is_production()) {
            if (!env('SMTP_HOST')) {
                $this->warnings[] = "SMTP_HOST não configurado em produção (e-mails podem não funcionar)";
            }

            if (session_get_cookie_params()['secure'] !== true) {
                $this->errors[] = "Cookies de sessão devem ser seguros (HTTPS) em produção";
            }
        }

        // Verifica se arquivos sensíveis estão protegidos
        $sensitiveFiles = [
            'config/database.php',
            'config/path.php',
            '.env',
            'composer.json'
        ];

        foreach ($sensitiveFiles as $file) {
            $filePath = BASE_PATH . '/' . $file;
            if (file_exists($filePath) && is_readable($filePath)) {
                // Em produção, verificar se está fora da web root
                if (app_is_production() && str_contains(realpath($filePath), $_SERVER['DOCUMENT_ROOT'])) {
                    $this->warnings[] = "Arquivo sensível '{$file}' acessível via web em produção";
                }
            }
        }
    }

    /**
     * Valida caminhos e permissões de arquivo
     */
    private function validatePaths(): void {
        $requiredDirs = [
            'logs',
            'assets/css',
            'assets/js',
            'assets/img',
            'views',
            'views/layout',
            'app/Models',
            'app/Controllers',
            'app/Controllers/Api'
        ];

        foreach ($requiredDirs as $dir) {
            $dirPath = BASE_PATH . '/' . $dir;
            if (!is_dir($dirPath)) {
                $this->errors[] = "Diretório obrigatório '{$dir}' não encontrado";
            } elseif (!is_readable($dirPath)) {
                $this->errors[] = "Diretório '{$dir}' não tem permissões de leitura";
            }
        }

        // Verificar se arquivos essenciais existem
        $requiredFiles = [
            'index.php',
            'config/bootstrap.php',
            'core/Controller.php',
            'core/Model.php',
            'views/layout/header.php',
            'views/layout/footer.php'
        ];

        foreach ($requiredFiles as $file) {
            $filePath = BASE_PATH . '/' . $file;
            if (!file_exists($filePath)) {
                $this->errors[] = "Arquivo obrigatório '{$file}' não encontrado";
            }
        }
    }

    /**
     * Valida permissões de arquivo/diretório
     */
    private function validatePermissions(): void {
        $writableDirs = ['logs', 'cache'];

        foreach ($writableDirs as $dir) {
            $dirPath = BASE_PATH . '/' . $dir;
            if (is_dir($dirPath) && !is_writable($dirPath)) {
                $this->warnings[] = "Diretório '{$dir}' não tem permissões de escrita";
            }
        }
    }

    /**
     * Retorna lista de erros
     */
    public function getErrors(): array {
        return $this->errors;
    }

    /**
     * Retorna lista de avisos
     */
    public function getWarnings(): array {
        return $this->warnings;
    }

    /**
     * Retorna relatório completo
     */
    public function getReport(): array {
        return [
            'valid' => empty($this->errors),
            'errors' => $this->errors,
            'warnings' => $this->warnings,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }

    /**
     * Exibe relatório formatado
     */
    public function displayReport(): void {
        $report = $this->getReport();

        echo "<h2>Relatório de Validação de Configuração</h2>";
        echo "<p><strong>Status:</strong> " . ($report['valid'] ? '<span style="color:green">VÁLIDO</span>' : '<span style="color:red">INVÁLIDO</span>') . "</p>";
        echo "<p><strong>Data:</strong> {$report['timestamp']}</p>";

        if (!empty($report['errors'])) {
            echo "<h3 style='color:red'>Erros Críticos:</h3>";
            echo "<ul>";
            foreach ($report['errors'] as $error) {
                echo "<li>{$error}</li>";
            }
            echo "</ul>";
        }

        if (!empty($report['warnings'])) {
            echo "<h3 style='color:orange'>Avisos:</h3>";
            echo "<ul>";
            foreach ($report['warnings'] as $warning) {
                echo "<li>{$warning}</li>";
            }
            echo "</ul>";
        }

        if ($report['valid'] && empty($report['warnings'])) {
            echo "<p style='color:green'><strong>✅ Configuração validada com sucesso!</strong></p>";
        }
    }
}