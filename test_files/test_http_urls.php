<?php
require_once 'functions.php';

echo "<h1>HTTP vs HTTPS URL Test</h1>";

// Test web search results
$results = web_search_tau('research', 5);

echo "<h2>Search Results with HTTP URLs</h2>";

foreach ($results as $i => $result) {
    echo "<div style='border:1px solid #ddd;padding:15px;margin:10px 0;background:#f9f9f9;'>";
    echo "<h3>" . htmlspecialchars($result['title']) . "</h3>";
    echo "<p><strong>URL:</strong> <a href='" . htmlspecialchars($result['url']) . "' target='_blank' style='color:#0f7a2a;'>" . htmlspecialchars($result['url']) . "</a></p>";
    echo "<p><strong>Image URL:</strong> " . htmlspecialchars($result['image_url']) . "</p>";
    echo "<p><strong>Type:</strong> " . htmlspecialchars($result['type']) . "</p>";
    echo "<p><strong>Protocol:</strong> " . (strpos($result['url'], 'http://') === 0 ? 'HTTP' : 'HTTPS') . "</p>";
    echo "</div>";
}

echo "<h2>URL Changes Summary</h2>";
echo "<table border='1' style='border-collapse:collapse;width:100%;'>";
echo "<tr><th style='padding:8px;background:#f0f0f0;'>Result Type</th><th style='padding:8px;background:#f0f0f0;'>URL Protocol</th><th style='padding:8px;background:#f0f0f0;'>Example</th></tr>";

$test_urls = [
    'TAU Main Website' => 'http://tau.edu.ph',
    'TAU Research' => 'http://tau.edu.ph/index.php/research-extension-training/research-and-development',
    'DRD Website' => 'http://drd.tau.edu.ph',
    'Facebook Page' => 'https://www.facebook.com/tarlacagriculturaluniversity',
];

foreach ($test_urls as $name => $url) {
    $protocol = strpos($url, 'http://') === 0 ? 'HTTP' : 'HTTPS';
    $color = $protocol === 'HTTP' ? 'green' : 'blue';
    echo "<tr>";
    echo "<td style='padding:8px;'>$name</td>";
    echo "<td style='padding:8px;color:$color;font-weight:bold;'>$protocol</td>";
    echo "<td style='padding:8px;'><a href='$url' target='_blank'>$url</a></td>";
    echo "</tr>";
}

echo "</table>";

echo "<h2>What Changed</h2>";
echo "<ul>";
echo "<li><strong>TAU website links:</strong> Changed from HTTPS to HTTP</li>";
echo "<li><strong>DRD website links:</strong> Changed from HTTPS to HTTP</li>";
echo "<li><strong>Facebook links:</strong> Kept as HTTPS (required for Facebook)</li>";
echo "<li><strong>Image URLs:</strong> Also changed to HTTP for TAU images</li>";
echo "</ul>";

echo "<h2>Why This Change</h2>";
echo "<p>HTTP URLs are used for TAU websites to match your specific requirement. Facebook links remain HTTPS as Facebook requires secure connections.</p>";
?>
