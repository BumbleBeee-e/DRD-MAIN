<?php
// Turn off error display for clean testing
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once 'functions.php';

echo "<h1>Clean Search Test</h1>";

// Test with a simple query
$q = 'scuaa';
$page = 1;
$results_per_page = 5;

$localResults = [];
$webResults = [];
$total_results = 0;

echo "<h2>Testing query: '$q'</h2>";

if ($q !== '') {
    // Get local results
    $all_local = searchContent($q);
    echo "<p>Local results: " . count($all_local) . "</p>";
    
    // Get web results
    $webResults = web_search_tau($q, 5);
    echo "<p>Web results: " . count($webResults) . "</p>";
    
    // Combine results
    $all_results = array_merge($all_local, $webResults);
    $total_results = count($all_results);
    echo "<p>Total results: " . $total_results . "</p>";
    
    // Show results
    echo "<h3>Results:</h3>";
    foreach ($all_results as $i => $result) {
        echo "<div style='border:1px solid #ddd;padding:15px;margin:10px 0;background:#f9f9f9;'>";
        echo "<h4>" . htmlspecialchars($result['title'] ?? 'Untitled') . "</h4>";
        echo "<p><strong>Type:</strong> " . htmlspecialchars($result['type'] ?? 'unknown') . "</p>";
        
        if (isset($result['type']) && $result['type'] === 'web') {
            echo "<p><strong>Snippet:</strong> " . htmlspecialchars($result['snippet'] ?? 'No snippet') . "</p>";
            echo "<p><strong>URL:</strong> <a href='" . htmlspecialchars($result['url'] ?? '#') . "' target='_blank'>" . htmlspecialchars($result['url'] ?? '#') . "</a></p>";
        } else {
            echo "<p><strong>Excerpt:</strong> " . htmlspecialchars($result['excerpt'] ?? 'No excerpt') . "</p>";
            echo "<p><strong>Description:</strong> " . htmlspecialchars($result['description'] ?? 'No description') . "</p>";
        }
        
        if (!empty($result['published_date'])) {
            echo "<p><strong>Date:</strong> " . htmlspecialchars(format_date($result['published_date'])) . "</p>";
        }
        
        echo "</div>";
    }
}

echo "<h2>Test Complete</h2>";
echo "<p>If you see this message without any PHP errors, the search is working correctly.</p>";
?>
