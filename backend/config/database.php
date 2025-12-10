<?php
/**
 * Configuração do Banco de Dados
 * MasterClass Studio
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'masterclass_studio');

class Database {
    private static $instance = null;
    private $connection;

    private function __construct() {
        $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($this->connection->connect_error) {
            http_response_code(500);
            die(json_encode(['success' => false, 'message' => 'Erro de conexão com banco de dados']));
        }
        
        $this->connection->set_charset("utf8mb4");
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }

    public function query($sql, $params = [], $types = '') {
        $stmt = $this->connection->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Erro na preparação da query: " . $this->connection->error);
        }
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        if (!$stmt->execute()) {
            throw new Exception("Erro na execução da query: " . $stmt->error);
        }
        
        return $stmt;
    }

    public function fetchOne($sql, $params = [], $types = '') {
        $stmt = $this->query($sql, $params, $types);
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function fetchAll($sql, $params = [], $types = '') {
        $stmt = $this->query($sql, $params, $types);
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        
        $types = str_repeat('s', count($data));
        $stmt = $this->query($sql, array_values($data), $types);
        
        return $this->connection->insert_id;
    }

    public function update($table, $data, $where, $whereParams = [], $whereTypes = '') {
        $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($data)));
        $sql = "UPDATE $table SET $set WHERE $where";
        
        $params = array_merge(array_values($data), $whereParams);
        $types = str_repeat('s', count($data)) . $whereTypes;
        
        $this->query($sql, $params, $types);
        return $this->connection->affected_rows;
    }

    public function delete($table, $where, $params = [], $types = '') {
        $sql = "DELETE FROM $table WHERE $where";
        $this->query($sql, $params, $types);
        return $this->connection->affected_rows;
    }
}

function getDB() {
    return Database::getInstance()->getConnection();
}
?>
