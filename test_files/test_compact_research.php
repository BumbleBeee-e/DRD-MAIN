<?php
require_once 'functions.php';

echo "<h1>Compact Research Articles Search Design Test</h1>";

echo "<h2>Design Improvements Made</h2>";
echo "<ul>";
echo "<li>✅ <strong>Smaller Cards:</strong> Reduced padding from 20px to 16px</li>";
echo "<li>✅ <strong>Compact Images:</strong> Reduced size from 140x100px to 100x80px</li>";
echo "<li>✅ <strong>Smaller Badges:</strong> Reduced padding and font size</li>";
echo "<li>✅ <strong>Tighter Spacing:</strong> Reduced margins and gaps</li>";
echo "<li>✅ <strong>Compact DOI/Citation:</strong> Moved below description with small layout</li>";
echo "<li>✅ <strong>Smaller Buttons:</strong> Reduced button padding and font size</li>";
echo "<li>✅ <strong>Smaller Text:</strong> Reduced font sizes throughout</li>";
echo "</ul>";

echo "<h2>Before vs After</h2>";
echo "<table style='border-collapse:collapse;width:100%;margin:20px 0;'>";
echo "<tr><th style='border:1px solid #ddd;padding:10px;background:#f5f5f5;'>Element</th><th style='border:1px solid #ddd;padding:10px;background:#f5f5f5;'>Before</th><th style='border:1px solid #ddd;padding:10px;background:#f5f5f5;'>After</th></tr>";
echo "<tr>";
echo "<td style='border:1px solid #ddd;padding:10px;'>Card Padding</td>";
echo "<td style='border:1px solid #ddd;padding:10px;'>20px</td>";
echo "<td style='border:1px solid #ddd;padding:10px;'>16px</td>";
echo "</tr>";
echo "<tr>";
echo "<td style='border:1px solid #ddd;padding:10px;'>Image Size</td>";
echo "<td style='border:1px solid #ddd;padding:10px;'>140x100px</td>";
echo "<td style='border:1px solid #ddd;padding:10px;'>100x80px</td>";
echo "</tr>";
echo "<tr>";
echo "<td style='border:1px solid #ddd;padding:10px;'>Title Font Size</td>";
echo "<td style='border:1px solid #ddd;padding:10px;'>18px</td>";
echo "<td style='border:1px solid #ddd;padding:10px;'>16px</td>";
echo "</tr>";
echo "<tr>";
echo "<td style='border:1px solid #ddd;padding:10px;'>Badge Font Size</td>";
echo "<td style='border:1px solid #ddd;padding:10px;'>12px</td>";
echo "<td style='border:1px solid #ddd;padding:10px;'>10px</td>";
echo "</tr>";
echo "<tr>";
echo "<td style='border:1px solid #ddd;padding:10px;'>Description Font Size</td>";
echo "<td style='border:1px solid #ddd;padding:10px;'>14px</td>";
echo "<td style='border:1px solid #ddd;padding:10px;'>13px</td>";
echo "</tr>";
echo "<tr>";
echo "<td style='border:1px solid #ddd;padding:10px;'>Button Padding</td>";
echo "<td style='border:1px solid #ddd;padding:10px;'>8px 16px</td>";
echo "<td style='border:1px solid #ddd;padding:10px;'>6px 12px</td>";
echo "</tr>";
echo "<tr>";
echo "<td style='border:1px solid #ddd;padding:10px;'>DOI/Citation Layout</td>";
echo "<td style='border:1px solid #ddd;padding:10px;'>Large boxes below</td>";
echo "<td style='border:1px solid #ddd;padding:10px;'>Compact inline layout</td>";
echo "</tr>";
echo "</table>";

echo "<h2>New Compact DOI and Citation Design</h2>";
echo "<p>The DOI and citation sections are now:</p>";
echo "<ul>";
echo "<li>Positioned directly below the description</li>";
echo "<li>Arranged in a horizontal flex layout</li>";
echo "<li>Each section takes minimum 200px width</li>";
echo "<li>Very small fonts (10-11px)</li>";
echo "<li>Minimal padding and borders</li>";
echo "<li>Inline copy button for citation</li>";
echo "<li>Direct DOI link arrow</li>";
echo "</ul>";

echo "<h2>Sample Compact Layout</h2>";

// Get some sample research results
$results = search_research_articles("machine learning", 2);

foreach ($results as $result) {
    echo "<div style='border:1px solid #ddd;padding:16px;border-radius:12px;background:#fff;margin:20px 0;max-width:800px;'>";
    echo "<div style='display:flex;justify-content:space-between;align-items:flex-start;gap:12px;'>";
    echo "<div style='flex:1;'>";
    echo "<h3 style='font-size:16px;margin:0 0 8px 0;color:#0f2a0f;'>" . htmlspecialchars($result['title']) . "</h3>";
    echo "<div style='display:flex;gap:6px;margin-bottom:8px;flex-wrap:wrap;'>";
    echo "<span style='background:linear-gradient(135deg, #6366f1, #8b5cf6);color:white;padding:3px 8px;border-radius:12px;font-size:10px;'>Research</span>";
    echo "<span style='background:linear-gradient(135deg, #f59e0b, #d97706);color:white;padding:3px 8px;border-radius:12px;font-size:10px;'>" . htmlspecialchars($result['source']) . "</span>";
    echo "<span style='color:#666;font-size:11px;'><strong>Authors:</strong> " . htmlspecialchars($result['authors']) . "</span>";
    echo "<span style='color:#666;font-size:11px;'><strong>Year:</strong> " . htmlspecialchars($result['publication_date']) . "</span>";
    echo "</div>";
    echo "<p style='color:#555;font-size:13px;line-height:1.5;margin:0 0 12px 0;'>" . htmlspecialchars($result['snippet']) . "</p>";
    
    // Compact DOI and Citation
    echo "<div style='display:flex;gap:8px;align-items:flex-start;flex-wrap:wrap;'>";
    if (!empty($result['doi'])) {
        echo "<div style='flex:1;min-width:200px;'>";
        echo "<div style='font-size:11px;color:#666;margin-bottom:2px;'>DOI:</div>";
        echo "<div style='display:flex;align-items:center;gap:4px;'>";
        echo "<code style='background:#f8f9fa;padding:2px 6px;border-radius:3px;font-size:10px;border:1px solid #e9ecef;flex:1;'>" . htmlspecialchars($result['doi']) . "</code>";
        echo "<a href='https://doi.org/" . htmlspecialchars($result['doi']) . "' target='_blank' style='color:#6366f1;text-decoration:none;font-size:10px;'>→</a>";
        echo "</div>";
        echo "</div>";
    }
    if (!empty($result['citation'])) {
        echo "<div style='flex:1;min-width:200px;'>";
        echo "<div style='font-size:11px;color:#666;margin-bottom:2px;'>APA Citation:</div>";
        echo "<div style='display:flex;align-items:center;gap:4px;'>";
        echo "<div style='color:#333;font-size:10px;line-height:1.2;background:#f0f4ff;padding:2px 6px;border-radius:3px;border-left:2px solid #8b5cf6;flex:1;'>" . htmlspecialchars(truncate_text($result['citation'], 80)) . "...</div>";
        echo "<button style='background:#8b5cf6;color:white;border:none;padding:2px 6px;border-radius:3px;font-size:9px;cursor:pointer;'>📋</button>";
        echo "</div>";
        echo "</div>";
    }
    echo "</div>";
    
    echo "</div>";
    echo "<div style='width:100px;height:80px;background:linear-gradient(135deg, #e8eaff, #d4d9ff);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#6366f1;font-size:10px;'>Research</div>";
    echo "</div>";
}

echo "<h2>Benefits of Compact Design</h2>";
echo "<ul>";
echo "<li>✅ <strong>More Results Visible:</strong> Users can see more results without scrolling</li>";
echo "<li>✅ <strong>Faster Scanning:</strong> Smaller cards allow quicker content scanning</li>";
echo "<li>✅ <strong>Cleaner Layout:</strong> Less visual clutter and better focus</li>";
echo "<li>✅ <strong>Mobile Friendly:</strong> Better performance on mobile devices</li>";
echo "<li>✅ <strong>Essential Info First:</strong> DOI and citation are accessible but not intrusive</li>";
echo "<li>✅ <strong>Professional Look:</strong> Maintains academic feel while being efficient</li>";
echo "</ul>";

echo "<h2>Test Live Search</h2>";
echo "<p><a href='search.php?q=machine+learning&research=1'>Test compact design with live search</a></p>";
echo "<p><a href='search.php?q=agricultural+research&research=1'>Test with agricultural research query</a></p>";
?>
