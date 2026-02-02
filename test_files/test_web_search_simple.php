<?php
require_once 'functions.php';

echo "<h1>Simple Web Search Test</h1>";

// Test the fallback function directly
echo "<h2>Testing Fallback Function</h2>";
$fallback_results = get_tau_fallback_results('research', 5);
echo "<p>Fallback results: " . count($fallback_results) . "</p>";
foreach ($fallback_results as $result) {
    echo "<div style='border:1px solid #ccc;padding:10px;margin:10px 0;'>";
    echo "<h3><a href='" . htmlspecialchars($result['url']) . "' target='_blank'>" . htmlspecialchars($result['title']) . "</a></h3>";
    echo "<p>" . htmlspecialchars($result['snippet']) . "</p>";
    echo "</div>";
}

// Test the main web search function
echo "<h2>Testing Main Web Search Function</h2>";
$web_results = web_search_tau('research', 5);
echo "<p>Web search results: " . count($web_results) . "</p>";
foreach ($web_results as $result) {
    echo "<div style='border:1px solid #ccc;padding:10px;margin:10px 0;'>";
    echo "<h3><a href='" . htmlspecialchars($result['url']) . "' target='_blank'>" . htmlspecialchars($result['title']) . "</a></h3>";
    echo "<p>" . htmlspecialchars($result['snippet']) . "</p>";
    echo "</div>";
}

// Test with different queries
echo "<h2>Testing Different Queries</h2>";
$queries = ['scuaa', 'tau', 'research', 'extension'];
foreach ($queries as $query) {
    echo "<h3>Query: '$query'</h3>";
    $results = web_search_tau($query, 3);
    echo "<p>Results: " . count($results) . "</p>";
    foreach ($results as $result) {
        echo "<p>- " . htmlspecialchars($result['title']) . "</p>";
    }
}

// Check cache
echo "<h2>Cache Status</h2>";
$cache_dir = __DIR__ . '/drd_cache';
$files = glob($cache_dir . '/*.json');
echo "<p>Cache files: " . count($files) . "</p>";
foreach ($files as $file) {
    echo "<p>" . basename($file) . " - " . date('Y-m-d H:i:s', filemtime($file)) . "</p>";
}
?>
