<?php
// Debug script to test data loading
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
require_once __DIR__ . '/db.php';

echo "<h2>Debug: Testing Data Loading</h2>";

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    if (!$pdo) {
        throw new Exception("Database connection failed");
    }
    
    echo "<p style='color: green;'>✅ Database connection successful!</p>";
    
    // Test faculty_research table
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM faculty_research");
    $stmt->execute();
    $result = $stmt->fetch();
    echo "<p><strong>Total Faculty Research Records:</strong> " . $result['total'] . "</p>";
    
    // Test with actual data
    $stmt = $pdo->prepare("
        SELECT 
            id,
            title,
            researcher_s,
            funding_agency,
            year_completed,
            funds,
            sdg_map
        FROM faculty_research 
        WHERE title IS NOT NULL AND title != ''
        ORDER BY id DESC
        LIMIT 10
    ");
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Sample Records:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin-bottom: 20px;'>";
    echo "<tr><th>ID</th><th>Title</th><th>Researcher</th><th>Funding</th><th>Year</th><th>SDG Map</th></tr>";
    
    foreach ($results as $row) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars(substr($row['title'], 0, 50)) . "...</td>";
        echo "<td>" . htmlspecialchars($row['researcher_s'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['funding_agency'] ?? 'N/A') . "</td>";
        echo "<td>" . $row['year_completed'] . "</td>";
        echo "<td>" . htmlspecialchars($row['sdg_map'] ?? 'N/A') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Test categorization
    echo "<h3>Testing Categorization:</h3>";
    $testTitles = [
        "Pre-Service Elementary Teachers' Mathematical Content Knowledge",
        "Smart Agriculture and Sustainable Crop Production",
        "Biodiversity and Ecosystem Conservation",
        "Community Awareness on Students With Exceptional Needs",
        "Institutional Development and Resource Mapping"
    ];
    
    foreach ($testTitles as $title) {
        $category = 'uncategorized';
        $titleLower = strtolower($title);
        
        if (strpos($titleLower, 'teacher') !== false || strpos($titleLower, 'teaching') !== false || strpos($titleLower, 'education') !== false) {
            $category = 'pedagogical';
        } elseif (strpos($titleLower, 'agriculture') !== false || strpos($titleLower, 'crop') !== false || strpos($titleLower, 'farm') !== false) {
            $category = 'agriculture';
        } elseif (strpos($titleLower, 'biodiversity') !== false || strpos($titleLower, 'environment') !== false || strpos($titleLower, 'conservation') !== false) {
            $category = 'biodiversity';
        } elseif (strpos($titleLower, 'community') !== false || strpos($titleLower, 'inclusive') !== false || strpos($titleLower, 'awareness') !== false) {
            $category = 'education';
        } elseif (strpos($titleLower, 'institutional') !== false || strpos($titleLower, 'resource') !== false || strpos($titleLower, 'development') !== false) {
            $category = 'institutional';
        }
        
        echo "<p><strong>Test:</strong> " . htmlspecialchars($title) . " → <strong>" . $category . "</strong></p>";
    }
    
    // Test AJAX endpoint
    echo "<h3>Testing AJAX Endpoint:</h3>";
    echo "<p>Testing: <a href='ajax_research_categories.php' target='_blank'>ajax_research_categories.php</a></p>";
    
} catch (Exception $e) {
    echo "<h2>Error:</h2>";
    echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
}
?>
