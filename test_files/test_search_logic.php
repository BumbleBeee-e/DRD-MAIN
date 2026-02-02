<?php
require_once 'functions.php';

echo "<h1>Search Logic Test</h1>";

// Simulate the search.php logic
$q = 'scuaa';
$page = 1;
$results_per_page = 5;

$localResults = [];
$webResults = [];
$total_results = 0;

echo "<h2>Testing with query: '$q'</h2>";

if ($q !== '') {
    echo "<p>Query is not empty, proceeding...</p>";
    
    // Always get local results first (fast)
    $all_local = searchContent($q);
    echo "<p>Local results found: " . count($all_local) . "</p>";
    
    // Get web results if user explicitly wants web search
    // This ensures web results show when checkbox is checked
    $get_web_results = true; // Simulate checkbox checked
    
    if ($get_web_results) {
        echo "<p>Getting web results...</p>";
        $webResults = web_search_tau($q, 5);
        echo "<p>Web results found: " . count($webResults) . "</p>";
    }
    
    // Combine results (local first, then web)
    $all_results = array_merge($all_local, $webResults);
    $total_results = count($all_results);
    echo "<p>Total combined results: " . $total_results . "</p>";
    
    // Paginate combined results
    $localResults = array_slice($all_results, ($page - 1) * $results_per_page, $results_per_page);
    echo "<p>Results for page 1: " . count($localResults) . "</p>";
    
    echo "<h3>Combined Results:</h3>";
    foreach ($localResults as $result) {
        echo "<div style='border:1px solid #ccc;padding:10px;margin:10px 0;'>";
        echo "<h4>" . htmlspecialchars($result['title']) . "</h4>";
        echo "<p>Type: " . htmlspecialchars($result['type']) . "</p>";
        if (isset($result['snippet'])) {
            echo "<p>" . htmlspecialchars($result['snippet']) . "</p>";
        }
        if (isset($result['description'])) {
            echo "<p>" . htmlspecialchars($result['description']) . "</p>";
        }
        echo "</div>";
    }
} else {
    echo "<p>Query is empty!</p>";
}

echo "<h2>Debug Info</h2>";
echo "<p>Query: '$q'</p>";
echo "<p>Web search enabled: " . ($get_web_results ? 'Yes' : 'No') . "</p>";
echo "<p>Local results: " . count($all_local ?? []) . "</p>";
echo "<p>Web results: " . count($webResults) . "</p>";
echo "<p>Total results: " . $total_results . "</p>";
?>
