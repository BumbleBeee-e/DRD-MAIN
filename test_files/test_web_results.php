<?php
require_once 'functions.php';

echo "<h1>Web Results Test</h1>";

// Test the web search function
$query = 'research';
echo "<h2>Testing web search for: '$query'</h2>";

$results = web_search_tau($query, 5);

echo "<h3>Raw Results:</h3>";
echo "<pre>";
print_r($results);
echo "</pre>";

echo "<h3>Formatted Results:</h3>";
foreach ($results as $result) {
    echo "<div style='border:1px solid #ddd;padding:15px;margin:10px 0;background:#f9f9f9;'>";
    echo "<h4>Title: " . htmlspecialchars($result['title'] ?? 'No title') . "</h4>";
    echo "<p>Type: " . htmlspecialchars($result['type'] ?? 'No type') . "</p>";
    echo "<p>Snippet: " . htmlspecialchars($result['snippet'] ?? 'No snippet') . "</p>";
    echo "<p>URL: <a href='" . htmlspecialchars($result['url'] ?? '#') . "' target='_blank'>" . htmlspecialchars($result['url'] ?? '#') . "</a></p>";
    echo "</div>";
}

echo "<h2>Search Display Test (like in search.php):</h2>";
foreach ($results as $result) {
    echo "<div style='padding:16px;border:1px solid #eee;border-radius:12px;margin:10px 0;'>";
    echo "<div style='font-weight:900;color:#006400;margin-bottom:8px;'>";
    if (isset($result['type']) && $result['type'] === 'web') {
        echo "<a href='" . htmlspecialchars($result['url'] ?? '#') . "' target='_blank' style='color:inherit;text-decoration:none;'>";
        echo htmlspecialchars($result['title'] ?? 'Untitled') . " ↗";
        echo "</a>";
    } else {
        echo "<a href='#' style='color:inherit;text-decoration:none;'>";
        echo htmlspecialchars($result['title'] ?? 'Untitled');
        echo "</a>";
    }
    echo "</div>";
    echo "<div style='margin-bottom:8px;'>";
    if (isset($result['type']) && $result['type'] === 'web') {
        echo "<span style='background:#ff6b35;color:white;padding:2px 8px;border-radius:4px;font-size:12px;'>Web</span>";
    } else {
        echo "<span style='background:#0f7a2a;color:white;padding:2px 8px;border-radius:4px;font-size:12px;'>" . ucfirst($result['type'] ?? 'unknown') . "</span>";
    }
    echo " <span style='color:#666;font-size:13px;'>External link</span>";
    echo "</div>";
    echo "<div style='color:#666;margin-top:8px;line-height:1.6;'>";
    if (isset($result['type']) && $result['type'] === 'web') {
        echo htmlspecialchars($result['snippet'] ?? 'No description available');
    } else {
        $description = !empty($result['excerpt']) ? $result['excerpt'] : 
                     (!empty($result['description']) ? $result['description'] : 'No description available');
        echo htmlspecialchars(truncate_text(strip_tags($description), 200));
    }
    echo "</div>";
    echo "</div>";
}

echo "<h2>Debug Info</h2>";
echo "<p>If you see proper titles, snippets, and 'Web' badges above, the web search is working correctly.</p>";
echo "<p>If you see 'No title', 'No snippet', or missing 'Web' badges, there's still an issue.</p>";
?>
