<?php
require_once 'functions.php';

echo "<h1>Debug Web Search</h1>";

// Test 1: Check if caching directory exists
echo "<h2>Cache Directory Test</h2>";
$cache_dir = __DIR__ . '/drd_cache';
if (!is_dir($cache_dir)) {
    echo "<p style='color: red;'>Cache directory does not exist. Creating...</p>";
    if (mkdir($cache_dir, 0755, true)) {
        echo "<p style='color: green;'>Cache directory created successfully!</p>";
    } else {
        echo "<p style='color: red;'>Failed to create cache directory!</p>";
    }
} else {
    echo "<p style='color: green;'>Cache directory exists!</p>";
}

// Test 2: Test basic HTTP fetch
echo "<h2>HTTP Fetch Test</h2>";
$url = 'https://api.duckduckgo.com/?q=test&format=json';
echo "<p>Testing: $url</p>";
$json = http_fetch($url, 5);
if ($json !== false) {
    echo "<p style='color: green;'>HTTP fetch successful! Length: " . strlen($json) . "</p>";
    $data = json_decode($json, true);
    if ($data) {
        echo "<p style='color: green;'>JSON parse successful!</p>";
        echo "<pre>" . print_r($data, true) . "</pre>";
    } else {
        echo "<p style='color: red;'>JSON parse failed!</p>";
        echo "<pre>" . htmlspecialchars($json) . "</pre>";
    }
} else {
    echo "<p style='color: red;'>HTTP fetch failed!</p>";
}

// Test 3: Test the new API function
echo "<h2>API Function Test</h2>";
$results = web_search_duckduckgo_api('Tarlac Agricultural University', 3);
echo "<p>Results found: " . count($results) . "</p>";
foreach ($results as $result) {
    echo "<div style='border:1px solid #ccc;padding:10px;margin:10px 0;'>";
    echo "<h3><a href='" . htmlspecialchars($result['url']) . "' target='_blank'>" . htmlspecialchars($result['title']) . "</a></h3>";
    echo "<p>" . htmlspecialchars($result['snippet']) . "</p>";
    echo "</div>";
}

// Test 4: Test the fast web search
echo "<h2>Fast Web Search Test</h2>";
$start_time = microtime(true);
$fast_results = web_search_tau_fast('research', 5);
$end_time = microtime(true);
$time_taken = ($end_time - $start_time) * 1000;

echo "<p>Fast search took: " . number_format($time_taken, 2) . "ms</p>";
echo "<p>Results found: " . count($fast_results) . "</p>";
foreach ($fast_results as $result) {
    echo "<div style='border:1px solid #ccc;padding:10px;margin:10px 0;'>";
    echo "<h3><a href='" . htmlspecialchars($result['url']) . "' target='_blank'>" . htmlspecialchars($result['title']) . "</a></h3>";
    echo "<p>" . htmlspecialchars($result['snippet']) . "</p>";
    echo "</div>";
}

// Test 5: Check cache files
echo "<h2>Cache Files</h2>";
if (is_dir($cache_dir)) {
    $files = glob($cache_dir . '/*.json');
    echo "<p>Cache files found: " . count($files) . "</p>";
    foreach ($files as $file) {
        echo "<p>" . basename($file) . " - " . date('Y-m-d H:i:s', filemtime($file)) . "</p>";
    }
}
?>
