<?php
// Check if there are any real DOIs in the database
$host = 'localhost';
$dbname = 'drd_website';
$username = 'root';
$password = 'tau-drd';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    echo 'Database connection: SUCCESS' . PHP_EOL;
    
    // Check if there's a published table with real DOIs
    $stmt = $pdo->prepare("SHOW TABLES LIKE '%published%'");
    $stmt->execute();
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo 'Published-related tables:' . PHP_EOL;
    foreach ($tables as $table) {
        echo '- ' . $table . PHP_EOL;
    }
    
    if (in_array('published', $tables)) {
        $stmt = $pdo->prepare("SELECT id, title, doi FROM published WHERE doi IS NOT NULL AND doi != '' LIMIT 5");
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo 'Real DOIs found:' . PHP_EOL;
        foreach ($results as $row) {
            echo 'ID: ' . $row['id'] . ', DOI: ' . $row['doi'] . ', Title: ' . $row['title'] . PHP_EOL;
        }
    }
    
    // Check faculty_research for any DOI field
    $stmt = $pdo->prepare("DESCRIBE faculty_research");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo 'Faculty research columns:' . PHP_EOL;
    foreach ($columns as $col) {
        echo '- ' . $col['Field'] . PHP_EOL;
    }
    
} catch(PDOException $e) {
    echo 'Database error: ' . $e->getMessage() . PHP_EOL;
}
?>
