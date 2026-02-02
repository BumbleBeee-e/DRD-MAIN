<?php
// Check database connection
try {
    $dsn = "mysql:host=localhost;dbname=drd_website;charset=utf8mb4";
    $conn = new PDO($dsn, 'root', 'tau-drd');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h3 style='color: green;'>✅ Database Connected Successfully</h3>";
    
    // Check if tables exist
    $tables = ['published', 'faculty_research'];
    foreach ($tables as $table) {
        try {
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM $table");
            $stmt->execute();
            $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            echo "<p>📊 Table '$table' has $count records</p>";
            
            // Show sample data
            if ($count > 0) {
                $stmt = $conn->prepare("SELECT title FROM $table LIMIT 3");
                $stmt->execute();
                $samples = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo "<ul>";
                foreach ($samples as $sample) {
                    echo "<li>" . htmlspecialchars($sample['title']) . "</li>";
                }
                echo "</ul>";
            }
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Error accessing table '$table': " . $e->getMessage() . "</p>";
        }
    }
    
} catch(PDOException $exception) {
    echo "<h3 style='color: red;'>❌ Database Connection Failed</h3>";
    echo "<p>Error: " . $exception->getMessage() . "</p>";
    
    // Try without password
    try {
        $conn = new PDO("mysql:host=localhost;dbname=drd_website", 'root', '');
        echo "<p style='color: orange;'>⚠️ Connected without password - password might be wrong</p>";
    } catch(PDOException $e2) {
        echo "<p style='color: red;'>❌ Also failed without password</p>";
    }
    
    // List available databases
    try {
        $conn = new PDO("mysql:host=localhost", 'root', 'tau-drd');
        $stmt = $conn->query("SHOW DATABASES");
        $databases = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "<h4>Available databases:</h4>";
        echo "<ul>";
        foreach ($databases as $db) {
            if ($db !== 'information_schema' && $db !== 'mysql' && $db !== 'performance_schema') {
                echo "<li>" . htmlspecialchars($db) . "</li>";
            }
        }
        echo "</ul>";
    } catch(PDOException $e3) {
        echo "<p style='color: red;'>❌ Cannot list databases: " . $e3->getMessage() . "</p>";
    }
}
?>
