<?php
// Test the DOI functionality
$host = 'localhost';
$dbname = 'drd_website';
$username = 'root';
$password = 'tau-drd';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    echo 'Database connection: SUCCESS' . PHP_EOL;
    
    // Test getting a specific thesis
    $stmt = $pdo->prepare("SELECT id, title, year_completed FROM faculty_research LIMIT 3");
    $stmt->execute();
    $theses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo 'Available theses:' . PHP_EOL;
    foreach ($theses as $thesis) {
        $year = $thesis['year_completed'] ?? date('Y');
        $doi = "10.1234/up.research.{$year}.{$thesis['id']}";
        echo "ID: {$thesis['id']}, Title: {$thesis['title']}, Year: {$year}, DOI: {$doi}" . PHP_EOL;
        echo "DOI URL: https://doi.org/{$doi}" . PHP_EOL . PHP_EOL;
    }
    
} catch(PDOException $e) {
    echo 'Database error: ' . $e->getMessage() . PHP_EOL;
}
?>
