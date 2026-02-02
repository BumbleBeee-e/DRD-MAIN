<?php
// Test faculty_research table data
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
require_once __DIR__ . '/db.php';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    if (!$pdo) {
        throw new Exception("Database connection failed");
    }
    
    echo "<h2>Faculty Research Table Test</h2>";
    
    // Test basic count
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM faculty_research");
    $stmt->execute();
    $count = $stmt->fetch();
    echo "<p><strong>Total Records:</strong> " . $count['total'] . "</p>";
    
    // Test records with titles
    $stmt = $pdo->prepare("
        SELECT 
            id,
            title,
            researcher_s,
            project_lead,
            funding_agency,
            year_completed,
            funds,
            sdg_map
        FROM faculty_research 
        WHERE title IS NOT NULL AND title != ''
        ORDER BY id DESC
        LIMIT 5
    ");
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Sample Records:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #f0f0f0;'>
            <th>ID</th>
            <th>Title</th>
            <th>Researcher</th>
            <th>Funding Agency</th>
            <th>Year</th>
            <th>Funds</th>
            <th>SDG Map</th>
          </tr>";
    
    foreach ($results as $row) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars(substr($row['title'], 0, 80)) . "...</td>";
        echo "<td>" . htmlspecialchars($row['researcher_s'] ?? $row['project_lead'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['funding_agency'] ?? 'N/A') . "</td>";
        echo "<td>" . $row['year_completed'] . "</td>";
        echo "<td>" . ($row['funds'] ? '₱' . number_format($row['funds']) : 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['sdg_map'] ?? 'N/A') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Test categorization
    echo "<h3>Categorization Test:</h3>";
    $stmt = $pdo->prepare("
        SELECT 
            title,
            researcher_s,
            funding_agency,
            sdg_map
        FROM faculty_research 
        WHERE title IS NOT NULL AND title != ''
        LIMIT 3
    ");
    $stmt->execute();
    $test_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($test_results as $index => $row) {
        echo "<h4>Test " . ($index + 1) . ":</h4>";
        echo "<p><strong>Title:</strong> " . htmlspecialchars($row['title']) . "</p>";
        echo "<p><strong>Researcher:</strong> " . htmlspecialchars($row['researcher_s'] ?? 'N/A') . "</p>";
        echo "<p><strong>Funding:</strong> " . htmlspecialchars($row['funding_agency'] ?? 'N/A') . "</p>";
        echo "<p><strong>SDG Map:</strong> " . htmlspecialchars($row['sdg_map'] ?? 'N/A') . "</p>";
        
        // Simple categorization test
        $title = strtolower($row['title']);
        $category = 'uncategorized';
        
        if (strpos($title, 'teacher') !== false || strpos($title, 'teaching') !== false || strpos($title, 'education') !== false) {
            $category = 'pedagogical';
        } elseif (strpos($title, 'agriculture') !== false || strpos($title, 'crop') !== false || strpos($title, 'farm') !== false) {
            $category = 'agriculture';
        } elseif (strpos($title, 'biodiversity') !== false || strpos($title, 'environment') !== false || strpos($title, 'conservation') !== false) {
            $category = 'biodiversity';
        } elseif (strpos($title, 'community') !== false || strpos($title, 'inclusive') !== false || strpos($title, 'awareness') !== false) {
            $category = 'education';
        } elseif (strpos($title, 'institutional') !== false || strpos($title, 'resource') !== false || strpos($title, 'development') !== false) {
            $category = 'institutional';
        }
        
        echo "<p><strong>Predicted Category:</strong> " . $category . "</p>";
        echo "<hr>";
    }
    
} catch (Exception $e) {
    echo "<h2>Error:</h2>";
    echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
}
?>
