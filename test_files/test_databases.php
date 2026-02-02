<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Test database connection
class TestDatabase {
    private $host = 'localhost';
    private $username = 'root';
    private $password = 'tau-drd';
    private $charset = 'utf8mb4';
    
    public function getConnection() {
        try {
            $dsn = "mysql:host=" . $this->host . ";charset=" . $this->charset;
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            return $this->conn;
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage() . "<br>";
            return null;
        }
    }
}

// Test the connection
$db = new TestDatabase();
$conn = $db->getConnection();

if ($conn) {
    // List all databases
    try {
        $stmt = $conn->query("SHOW DATABASES");
        $databases = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "Available databases:<br>";
        foreach ($databases as $db) {
            echo "- " . $db . "<br>";
        }
    } catch (Exception $e) {
        echo "Query error: " . $e->getMessage() . "<br>";
    }
}
?>
