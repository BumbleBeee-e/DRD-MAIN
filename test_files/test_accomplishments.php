<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>TEST: Simple Admin Page</h1>";
echo "<p>Testing basic PHP functionality...</p>";

// Test session
session_start();
echo "<p>Session Status: " . (session_status() === PHP_SESSION_ACTIVE ? "Active" : "Not Active") . "</p>";

// Test login check
echo "<p>Login Check: " . (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] ? "Logged In" : "Not Logged In") . "</p>";

// Test database connection
try {
    $pdo = new PDO('mysql:host=localhost;dbname=drd_website', 'root', 'tau-drd');
    echo "<p>✅ Database Connected!</p>";
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM accomplishments");
    $count = $stmt->fetch()['count'];
    echo "<p>📊 Found $count accomplishments</p>";
    
    // Test fetching data
    $stmt = $pdo->query("SELECT title, category, date FROM accomplishments LIMIT 3");
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<h3>Sample Data:</h3>";
    foreach ($results as $row) {
        echo "<p>- " . htmlspecialchars($row['title']) . " (" . htmlspecialchars($row['category']) . ")</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Database Error: " . $e->getMessage() . "</p>";
}

echo "<p><a href='login.php'>Go to Login</a></p>";
echo "<p><a href='accomplishments.php'>Go to Accomplishments</a></p>";
?>
