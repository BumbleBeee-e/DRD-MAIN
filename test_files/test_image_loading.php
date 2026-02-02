<?php
require_once 'functions.php';

echo "<h1>Image Loading Test</h1>";

// Test the actual TAU logo URL
$tau_logo_url = 'https://tau.edu.ph/wp-content/uploads/2021/09/tau-logo.png';
echo "<h2>Testing TAU Logo URL</h2>";
echo "<p>URL: <a href='$tau_logo_url' target='_blank'>$tau_logo_url</a></p>";
echo "<div style='border:1px solid #ccc;padding:10px;margin:10px 0;'>";
echo "<img src='$tau_logo_url' alt='TAU Logo' style='max-width:200px;height:auto;' onerror=\"this.style.display='none'; this.nextElementSibling.style.display='block';\">";
echo "<div style='display:none;color:red;'>Image failed to load</div>";
echo "</div>";

// Test Facebook image URL
$fb_image_url = 'https://scontent.fcrz1-2.fna.fbcdn.net/v/t39.30808-6/279289735_4958393754269348_4189708748778964175_n.png';
echo "<h2>Testing Facebook Image URL</h2>";
echo "<p>URL: <a href='$fb_image_url' target='_blank'>$fb_image_url</a></p>";
echo "<div style='border:1px solid #ccc;padding:10px;margin:10px 0;'>";
echo "<img src='$fb_image_url' alt='Facebook Image' style='max-width:200px;height:auto;' onerror=\"this.style.display='none'; this.nextElementSibling.style.display='block';\">";
echo "<div style='display:none;color:red;'>Image failed to load</div>";
echo "</div>";

// Test web search results with images
echo "<h2>Testing Web Search Results with Images</h2>";

$results = web_search_tau('research', 3);

foreach ($results as $i => $result) {
    echo "<h3>Result " . ($i + 1) . ": " . htmlspecialchars($result['title']) . "</h3>";
    echo "<p>Image URL: <a href='" . htmlspecialchars($result['image_url']) . "' target='_blank'>" . htmlspecialchars($result['image_url']) . "</a></p>";
    echo "<div style='border:1px solid #ccc;padding:10px;margin:10px 0;display:inline-block;'>";
    echo "<img src='" . htmlspecialchars($result['image_url']) . "' alt='" . htmlspecialchars($result['title']) . "' style='width:140px;height:100px;object-fit:cover;border-radius:12px;' onerror=\"this.style.display='none'; this.nextElementSibling.style.display='flex';\">";
    echo "<div style='width:140px;height:100px;background:linear-gradient(135deg, #f8f9fa, #e9ecef);border-radius:12px;display:none;align-items:center;justify-content:center;color:#666;font-size:12px;text-align:center;padding:8px;'>";
    echo "<div style='display:flex;flex-direction:column;align-items:center;gap:4px;'>";
    echo "<span>Image Failed</span>";
    echo "</div>";
    echo "</div>";
    echo "</div>";
    echo "<hr>";
}

// Test HTTP fetch function
echo "<h2>Testing HTTP Fetch Function</h2>";
$http_result = http_fetch($tau_logo_url, 5);
if ($http_result !== false) {
    echo "<p style='color:green;'>✓ HTTP fetch successful for TAU logo</p>";
    echo "<p>Content length: " . strlen($http_result) . " bytes</p>";
} else {
    echo "<p style='color:red;'>✗ HTTP fetch failed for TAU logo</p>";
}

echo "<h2>Troubleshooting</h2>";
echo "<p>If images are not loading, possible causes:</p>";
echo "<ul>";
echo "<li>Network connectivity issues</li>";
echo "<li>Firewall blocking external requests</li>";
echo "<li>Images moved or deleted on TAU website</li>";
echo "<li>CORS issues with Facebook images</li>";
echo "<li>Server restrictions on external HTTP requests</li>";
echo "</ul>";

echo "<p><strong>Solution:</strong> The search will show placeholder images if external images fail to load.</p>";
?>
