<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=research_repository', 'root', 'tau-drd');
    echo 'Database connection: SUCCESS' . PHP_EOL;
    
    $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM faculty_research');
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo 'Faculty research records: ' . $result['count'] . PHP_EOL;
    
    $stmt = $pdo->prepare('SELECT id, title, year_completed, sdg_map FROM faculty_research LIMIT 3');
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo 'Sample records:' . PHP_EOL;
    foreach ($results as $row) {
        echo 'ID: ' . $row['id'] . ', Year: ' . $row['year_completed'] . ', SDG: ' . $row['sdg_map'] . PHP_EOL;
    }
    
    // Test SDG filtering
    $stmt = $pdo->prepare('SELECT id, title, year_completed, sdg_map FROM faculty_research WHERE sdg_map LIKE ? LIMIT 2');
    $stmt->execute(["%SDG 2%"]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo 'SDG 2 records:' . PHP_EOL;
    foreach ($results as $row) {
        echo 'ID: ' . $row['id'] . ', Year: ' . $row['year_completed'] . ', SDG: ' . $row['sdg_map'] . PHP_EOL;
    }
    
} catch(PDOException $e) {
    echo 'Database error: ' . $e->getMessage() . PHP_EOL;
}
?>
