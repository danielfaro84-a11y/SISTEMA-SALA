<?php
/**
 * Sistema de migração de banco de dados
 * Executa todas as migrações pendentes em ordem
 */

require_once __DIR__ . '/../config/path.php';
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/database.php';

class DatabaseMigrator {
    private mysqli $db;
    private array $migrations = [
        'upgrade_calendar.sql',
        'upgrade_chamado_categorias.sql',
        'upgrade_inventario.sql',
        'upgrade_security.sql',
        'upgrade_password_reset.sql',
    ];

    public function __construct(mysqli $db) {
        $this->db = $db;
    }

    public function run(): void {
        echo "Iniciando migrações do banco de dados...\n\n";

        foreach ($this->migrations as $file) {
            $path = BASE_PATH . "/database/{$file}";
            if (!file_exists($path)) {
                echo "[PULAR] Arquivo {$file} não encontrado\n";
                continue;
            }

            echo "[EXECUTAR] {$file}... ";
            try {
                $sql = file_get_contents($path);
                if ($this->db->multi_query($sql)) {
                    // Consumir todos os resultados para liberar a conexão
                    do {
                        if ($result = $this->db->store_result()) {
                            $result->free();
                        }
                    } while ($this->db->next_result());

                    echo "OK\n";
                } else {
                    throw new Exception($this->db->error);
                }
            } catch (Exception $e) {
                echo "ERRO: " . $e->getMessage() . "\n";
                return;
            }
        }

        echo "\nTodas as migrações foram executadas com sucesso!\n";
    }
}

// Executar migrações
try {
    $database = new Database();
    $db = $database->connect();
    $migrator = new DatabaseMigrator($db);
    $migrator->run();
} catch (Exception $e) {
    echo "Erro fatal durante migração: " . $e->getMessage() . "\n";
    exit(1);
}