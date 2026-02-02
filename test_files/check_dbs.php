<?php
try {
    $pdo = new PDO('mysql:host=localhost', 'root', 'tau-drd');
    echo 'Connected to MySQL successfully' . PHP_EOL;
    
    $stmt = $pdo->query('SHOW DATABASES');
    $databases = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo 'Available databases:' . PHP_EOL;
    foreach ($databases as $db) {
        echo '- ' . $db . PHP_EOL;
    }
    
    // Try to connect to drd_website
    echo PHP_EOL . 'Trying drd_website database...' . PHP_EOL;
    $pdo = new PDO('mysql:host=localhost;dbname=drd_website', 'root', 'tau-drd');
    
    $stmt = $pdo->prepare('SHOW TABLES LIKE "%research%"');
    $stmt->execute();
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo 'Research-related tables in drd_website:' . PHP_EOL;
    foreach ($tables as $table) {
        echo '- ' . $table . PHP_EOL;
    }
    
    // Check if faculty_research exists
    $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM faculty_research');
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo 'Faculty research records in drd_website: ' . $result['count'] . PHP_EOL;
    
} catch(PDOException $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}
?>
