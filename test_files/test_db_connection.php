<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Test database connection
class ResearchDatabase {
    private $host = 'localhost';
    private $db_name = 'drd_website'; // Correct database name
    private $username = 'root';
    private $password = 'tau-drd';
    private $charset = 'utf8mb4';
    
    public $conn;
    
    public function getConnection() {
        $this->conn = null;
        
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            echo "Database connection successful!<br>";
            return $this->conn;
        } catch(PDOException $exception) {
            echo "Database connection error: " . $exception->getMessage() . "<br>";
            return null;
        }
    }
}

// Test the connection
$db = new ResearchDatabase();
$conn = $db->getConnection();

if ($conn) {
    // Test a simple query
    try {
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM faculty_research");
        $stmt->execute();
        $result = $stmt->fetch();
        echo "Faculty research table has " . $result['count'] . " records<br>";
        
        // Test search function
        $query = "SELECT id, title, researcher_s FROM faculty_research LIMIT 3";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "Sample results:<br>";
        foreach ($results as $row) {
            echo "ID: " . $row['id'] . ", Title: " . htmlspecialchars($row['title']) . ", Researcher: " . htmlspecialchars($row['researcher_s']) . "<br>";
        }
        
    } catch (Exception $e) {
        echo "Query error: " . $e->getMessage() . "<br>";
    }
}
?>
