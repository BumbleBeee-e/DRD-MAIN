<?php
require_once 'functions.php';

echo "<h1>Fast TAU-Only Search Test</h1>";

// Test different queries
$test_queries = ['scuaa', 'research', 'extension', 'admission', 'tau', 'random'];

foreach ($test_queries as $query) {
    echo "<h2>Testing: '$query'</h2>";
    
    $start_time = microtime(true);
    $results = web_search_tau($query, 5);
    $end_time = microtime(true);
    $time_taken = ($end_time - $start_time) * 1000;
    
    echo "<p><strong>Time taken: " . number_format($time_taken, 2) . "ms</strong></p>";
    echo "<p><strong>Results found: " . count($results) . "</strong></p>";
    
    foreach ($results as $result) {
        echo "<div style='border:1px solid #ccc;padding:10px;margin:10px 0;background:#f9f9f9;'>";
        echo "<h3><a href='" . htmlspecialchars($result['url']) . "' target='_blank' style='color:#0f7a2a;'>" . htmlspecialchars($result['title']) . "</a></h3>";
        echo "<p style='color:#666;'>" . htmlspecialchars($result['snippet']) . "</p>";
        echo "<p style='font-size:12px;color:#999;'>Type: " . htmlspecialchars($result['type']) . "</p>";
        echo "</div>";
    }
    
    echo "<hr>";
}

echo "<h2>Performance Summary</h2>";
echo "<p>All searches should be <strong>under 50ms</strong> (instant).</p>";
echo "<p>All results should be <strong>TAU-related only</strong> (no Japanese/foreign content).</p>";
echo "<p>Results are cached for 6 hours for even faster performance.</p>";

// Test cache
echo "<h2>Cache Test</h2>";
$cache_dir = __DIR__ . '/drd_cache';
$files = glob($cache_dir . '/*.json');
echo "<p>Cache files created: " . count($files) . "</p>";
?>
