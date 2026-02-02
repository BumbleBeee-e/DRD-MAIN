<?php
// Test database connection
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'drd_website';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Testing database connection...\n";

try {
    $conn = new mysqli($host, $username, $password, $database);
    
    if ($conn->connect_error) {
        echo "Connection failed: " . $conn->connect_error . "\n";
        exit;
    }
    
    echo "Database connected successfully!\n";
    
    // Check if faculty_research table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'faculty_research'");
    if ($table_check->num_rows > 0) {
        echo "faculty_research table exists!\n";
        
        // Check table structure
        $structure = $conn->query("DESCRIBE faculty_research");
        echo "Table structure:\n";
        while ($row = $structure->fetch_assoc()) {
            echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
        }
        
        // Count records
        $count = $conn->query("SELECT COUNT(*) as total FROM faculty_research");
        $total = $count->fetch_assoc()['total'];
        echo "Total records: " . $total . "\n";
        
        // Get sample data
        if ($total > 0) {
            $sample = $conn->query("SELECT id, title, author, year FROM faculty_research LIMIT 3");
            echo "Sample data:\n";
            while ($row = $sample->fetch_assoc()) {
                echo "- ID: " . $row['id'] . ", Title: " . $row['title'] . ", Author: " . $row['author'] . ", Year: " . $row['year'] . "\n";
            }
        }
        
    } else {
        echo "faculty_research table does not exist!\n";
        
        // List all tables
        $tables = $conn->query("SHOW TABLES");
        echo "Available tables:\n";
        while ($row = $tables->fetch_assoc()) {
            echo "- " . $row['Tables_in_drd_website'] . "\n";
        }
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "Test completed.\n";
?>
