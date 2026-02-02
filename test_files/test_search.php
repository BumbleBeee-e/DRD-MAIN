<?php
require_once 'functions.php';

echo "<h1>Testing Web Search</h1>";

// Test 1: Simple search
echo "<h2>Test 1: Simple search for 'Tarlac Agricultural University'</h2>";
$results = web_search_simple('Tarlac Agricultural University', 5);
echo "<p>Results found: " . count($results) . "</p>";
foreach ($results as $result) {
    echo "<div style='border:1px solid #ccc;padding:10px;margin:10px 0;'>";
    echo "<h3><a href='" . htmlspecialchars($result['url']) . "' target='_blank'>" . htmlspecialchars($result['title']) . "</a></h3>";
    echo "<p>" . htmlspecialchars($result['snippet']) . "</p>";
    echo "</div>";
}

// Test 2: TAU-specific search
echo "<h2>Test 2: TAU-specific search for 'research'</h2>";
$results = web_search_tau('research', 5);
echo "<p>Results found: " . count($results) . "</p>";
foreach ($results as $result) {
    echo "<div style='border:1px solid #ccc;padding:10px;margin:10px 0;'>";
    echo "<h3><a href='" . htmlspecialchars($result['url']) . "' target='_blank'>" . htmlspecialchars($result['title']) . "</a></h3>";
    echo "<p>" . htmlspecialchars($result['snippet']) . "</p>";
    echo "</div>";
}

// Test 3: HTTP fetch test
echo "<h2>Test 3: HTTP fetch test</h2>";
$html = http_fetch('https://duckduckgo.com/html/?q=test', 5);
if ($html !== false) {
    echo "<p>HTTP fetch successful! Content length: " . strlen($html) . "</p>";
    echo "<p>First 500 characters:</p>";
    echo "<pre>" . htmlspecialchars(substr($html, 0, 500)) . "</pre>";
} else {
    echo "<p>HTTP fetch failed!</p>";
}
?>
