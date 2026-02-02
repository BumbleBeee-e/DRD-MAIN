<?php
// Test database connection and count records
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$host = 'localhost';
$username = 'root';
$password = 'tau-drd';
$database = 'drd_website';

echo "Testing database connection and counting records...\n\n";

try {
    $conn = new mysqli($host, $username, $password, $database);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error . "\n");
    }
    
    echo "✅ Database connection successful!\n";
    echo "📊 Database: $database\n";
    echo "👤 User: $username\n\n";
    
    // Check if faculty_research table exists
    $tableCheck = $conn->query("SHOW TABLES LIKE 'faculty_research'");
    if ($tableCheck->num_rows > 0) {
        echo "✅ Table 'faculty_research' exists\n\n";
        
        // Count total records
        $countQuery = $conn->query("SELECT COUNT(*) as total FROM faculty_research");
        if ($countQuery) {
            $totalRecords = $countQuery->fetch_assoc()['total'];
            echo "📈 Total records in faculty_research: $totalRecords\n\n";
        }
        
        // Check table structure
        echo "📋 Table structure:\n";
        $structure = $conn->query("DESCRIBE faculty_research");
        while ($row = $structure->fetch_assoc()) {
            echo "- {$row['Field']} ({$row['Type']})\n";
        }
        echo "\n";
        
        // Show sample data
        if ($totalRecords > 0) {
            echo "📄 Sample data (first 5 records):\n";
            $sample = $conn->query("SELECT id, title, researcher_s, year_completed FROM faculty_research LIMIT 5");
            while ($row = $sample->fetch_assoc()) {
                echo "ID: {$row['id']}, Title: " . substr($row['title'], 0, 50) . "...\n";
                echo "   Author: " . ($row['researcher_s'] ?? 'N/A') . ", Year: " . ($row['year_completed'] ?? 'N/A') . "\n\n";
            }
        }
        
        // Check for any NULL values in key fields
        echo "🔍 Data quality check:\n";
        $nullTitle = $conn->query("SELECT COUNT(*) as count FROM faculty_research WHERE title IS NULL OR title = ''");
        $nullAuthor = $conn->query("SELECT COUNT(*) as count FROM faculty_research WHERE researcher_s IS NULL OR researcher_s = ''");
        $nullAbstract = $conn->query("SELECT COUNT(*) as count FROM faculty_research WHERE abstract IS NULL OR abstract = ''");
        
        echo "- Records with NULL/empty title: " . $nullTitle->fetch_assoc()['count'] . "\n";
        echo "- Records with NULL/empty author: " . $nullAuthor->fetch_assoc()['count'] . "\n";
        echo "- Records with NULL/empty abstract: " . $nullAbstract->fetch_assoc()['count'] . "\n";
        
        // Check year distribution
        echo "\n📅 Year distribution:\n";
        $yearQuery = $conn->query("SELECT year_completed, COUNT(*) as count FROM faculty_research GROUP BY year_completed ORDER BY year_completed DESC");
        while ($row = $yearQuery->fetch_assoc()) {
            echo "- {$row['year_completed']}: {$row['count']} theses\n";
        }
        
    } else {
        echo "❌ Table 'faculty_research' does not exist!\n";
        
        // List all tables
        echo "\n📋 Available tables:\n";
        $tables = $conn->query("SHOW TABLES");
        while ($row = $tables->fetch_assoc()) {
            echo "- " . $row['Tables_in_drd_website'] . "\n";
        }
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n🏁 Test completed.\n";
?>
