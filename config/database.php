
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

class Database {
    private string $host;
    private string $db;
    private string $user;
    private string $pass;
    private int $port;
    public $conn;

    public function __construct() {
        $this->host = env('DB_HOST', 'localhost') ?? 'localhost';
        $this->db   = env('DB_NAME', 'sistema_salas') ?? 'sistema_salas';
        $this->user = env('DB_USER', 'root') ?? 'root';
        $this->pass = env('DB_PASS', '') ?? '';
        $this->port = (int) (env('DB_PORT', '3306') ?? '3306');
    }

    public function connect(){
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db, $this->port);
        if($this->conn->connect_error){
            error_log('Erro DB: ' . $this->conn->connect_error);
            throw new RuntimeException('Falha ao conectar com o banco de dados.');
        }
        $this->conn->set_charset('utf8mb4');
        return $this->conn;
    }
}
?>
