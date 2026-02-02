<?php
require_once 'functions.php';

echo "<h1>Green Theme Research Articles - Design Test</h1>";

echo "<h2>Color Palette Changes</h2>";
echo "<table style='border-collapse:collapse;width:100%;margin:20px 0;'>";
echo "<tr><th style='border:1px solid #ddd;padding:10px;background:#f5f5f5;'>Element</th><th style='border:1px solid #ddd;padding:10px;background:#f5f5f5;'>Before (Purple/Blue)</th><th style='border:1px solid #ddd;padding:10px;background:#f5f5f5;'>After (Green)</th></tr>";
echo "<tr>";
echo "<td style='border:1px solid #ddd;padding:10px;'>Research Badge</td>";
echo "<td style='border:1px solid #ddd;padding:10px;background:linear-gradient(135deg, #6366f1, #8b5cf6);color:white;'>Purple Gradient</td>";
echo "<td style='border:1px solid #ddd;padding:10px;background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;'>Green Gradient</td>";
echo "</tr>";
echo "<tr>";
echo "<td style='border:1px solid #ddd;padding:10px;'>Source Badge</td>";
echo "<td style='border:1px solid #ddd;padding:10px;background:linear-gradient(135deg, #f59e0b, #d97706);color:white;'>Orange Gradient</td>";
echo "<td style='border:1px solid #ddd;padding:10px;background:linear-gradient(135deg, #228B22, #0f7a2a);color:white;'>Light Green Gradient</td>";
echo "</tr>";
echo "<tr>";
echo "<td style='border:1px solid #ddd;padding:10px;'>View Study Button</td>";
echo "<td style='border:1px solid #ddd;padding:10px;background:linear-gradient(135deg, #6366f1, #8b5cf6);color:white;'>Purple Gradient</td>";
echo "<td style='border:1px solid #ddd;padding:10px;background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;'>Dark Green Gradient</td>";
echo "</tr>";
echo "<tr>";
echo "<td style='border:1px solid #ddd;padding:10px;'>Visit Source Button</td>";
echo "<td style='border:1px solid #ddd;padding:10px;background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;'>Green Gradient</td>";
echo "<td style='border:1px solid #ddd;padding:10px;background:linear-gradient(135deg, #228B22, #0f7a2a);color:white;'>Light Green Gradient</td>";
echo "</tr>";
echo "<tr>";
echo "<td style='border:1px solid #ddd;padding:10px;'>DOI Link</td>";
echo "<td style='border:1px solid #ddd;padding:10px;color:#6366f1;'>Purple</td>";
echo "<td style='border:1px solid #ddd;padding:10px;color:#0f7a2a;'>Green</td>";
echo "</tr>";
echo "<tr>";
echo "<td style='border:1px solid #ddd;padding:10px;'>Citation Background</td>";
echo "<td style='border:1px solid #ddd;padding:10px;background:#f0f4ff;border-left:2px solid #8b5cf6;'>Light Purple</td>";
echo "<td style='border:1px solid #ddd;padding:10px;background:#e8f5e8;border-left:2px solid #0f7a2a;'>Light Green</td>";
echo "</tr>";
echo "<tr>";
echo "<td style='border:1px solid #ddd;padding:10px;'>Copy Button</td>";
echo "<td style='border:1px solid #ddd;padding:10px;background:#8b5cf6;color:white;'>Purple</td>";
echo "<td style='border:1px solid #ddd;padding:10px;background:#0f7a2a;color:white;'>Green</td>";
echo "</tr>";
echo "</table>";

echo "<h2>Modal Color Changes</h2>";
echo "<ul>";
echo "<li>✅ <strong>Modal Header:</strong> Changed from purple gradient to green gradient (#0f7a2a to #0b3b18)</li>";
echo "<li>✅ <strong>Section Headers:</strong> Changed from purple to green (#0f7a2a)</li>";
echo "<li>✅ <strong>Abstract Border:</strong> Changed from purple to green (#0f7a2a)</li>";
echo "<li>✅ <strong>Citation Header:</strong> Changed from purple to dark green (#0b3b18)</li>";
echo "<li>✅ <strong>Citation Background:</strong> Changed from light purple to light green (#e8f5e8)</li>";
echo "<li>✅ <strong>Citation Border:</strong> Changed from purple to green (#0f7a2a)</li>";
echo "<li>✅ <strong>Copy Citation Button:</strong> Changed from purple to green (#0f7a2a)</li>";
echo "<li>✅ <strong>DOI Button:</strong> Changed from purple to green (#0f7a2a)</li>";
echo "</ul>";

echo "<h2>Research Results Color Changes</h2>";
echo "<ul>";
echo "<li>✅ <strong>Research Badge:</strong> Changed from purple to green gradient</li>";
echo "<li>✅ <strong>Source Badge:</strong> Changed from orange to light green gradient</li>";
echo "<li>✅ <strong>View Study Button:</strong> Changed from purple to dark green gradient</li>";
echo "<li>✅ <strong>Visit Source Button:</strong> Changed from green to light green gradient</li>";
echo "<li>✅ <strong>DOI Link:</strong> Changed from purple to green</li>";
echo "<li>✅ <strong>Citation Background:</strong> Changed from light purple to light green</li>";
echo "<li>✅ <strong>Citation Border:</strong> Changed from purple to green</li>";
echo "<li>✅ <strong>Copy Button:</strong> Changed from purple to green</li>";
echo "<li>✅ <strong>Research Icon:</strong> Changed from purple to green gradient</li>";
echo "</ul>";

echo "<h2>Green Color Palette Used</h2>";
echo "<div style='display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:15px;margin:20px 0;'>";
echo "<div style='background:#0f7a2a;color:white;padding:15px;border-radius:8px;text-align:center;'><strong>#0f7a2a</strong><br>Primary Green</div>";
echo "<div style='background:#0b3b18;color:white;padding:15px;border-radius:8px;text-align:center;'><strong>#0b3b18</strong><br>Dark Green</div>";
echo "<div style='background:#228B22;color:white;padding:15px;border-radius:8px;text-align:center;'><strong>#228B22</strong><br>Forest Green</div>";
echo "<div style='background:#e8f5e8;color:#333;padding:15px;border-radius:8px;text-align:center;border:1px solid #0f7a2a;'><strong>#e8f5e8</strong><br>Light Green</div>";
echo "<div style='background:#d4edd4;color:#333;padding:15px;border-radius:8px;text-align:center;border:1px solid #0f7a2a;'><strong>#d4edd4</strong><br>Pale Green</div>";
echo "</div>";

echo "<h2>Sample Green-Themed Research Result</h2>";

// Get a sample research result
$results = search_research_articles("machine learning", 1);
if (!empty($results)) {
    $result = $results[0];
    
    echo "<div style='border:1px solid #ddd;padding:16px;border-radius:12px;background:#fff;margin:20px 0;max-width:800px;'>";
    echo "<div style='display:flex;justify-content:space-between;align-items:flex-start;gap:12px;'>";
    echo "<div style='flex:1;'>";
    echo "<h3 style='font-size:16px;margin:0 0 8px 0;color:#0f2a0f;'>" . htmlspecialchars($result['title']) . "</h3>";
    echo "<div style='display:flex;gap:6px;margin-bottom:8px;flex-wrap:wrap;'>";
    echo "<span style='background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;padding:3px 8px;border-radius:12px;font-size:10px;'>Research</span>";
    echo "<span style='background:linear-gradient(135deg, #228B22, #0f7a2a);color:white;padding:3px 8px;border-radius:12px;font-size:10px;'>" . htmlspecialchars($result['source']) . "</span>";
    echo "<span style='color:#666;font-size:11px;'><strong>Authors:</strong> " . htmlspecialchars($result['authors']) . "</span>";
    echo "<span style='color:#666;font-size:11px;'><strong>Year:</strong> " . htmlspecialchars($result['publication_date']) . "</span>";
    echo "</div>";
    echo "<p style='color:#555;font-size:13px;line-height:1.5;margin:0 0 12px 0;'>" . htmlspecialchars($result['snippet']) . "</p>";
    
    // Green-themed buttons and DOI/citation
    echo "<div style='display:flex;gap:8px;margin-bottom:8px;'>";
    echo "<button style='background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;border:none;padding:6px 12px;border-radius:4px;font-size:12px;cursor:pointer;'>📄 View Study</button>";
    echo "<a href='#' style='background:linear-gradient(135deg, #228B22, #0f7a2a);color:white;text-decoration:none;padding:6px 12px;border-radius:4px;font-size:12px;'>🔗 Visit Source</a>";
    echo "</div>";
    
    // Green DOI and citation
    echo "<div style='display:flex;gap:8px;'>";
    echo "<div style='flex:1;'>";
    echo "<div style='font-size:11px;color:#666;margin-bottom:2px;'>DOI:</div>";
    echo "<div style='display:flex;align-items:center;gap:4px;'>";
    echo "<code style='background:#f8f9fa;padding:2px 6px;border-radius:3px;font-size:10px;border:1px solid #e9ecef;flex:1;'>" . htmlspecialchars($result['doi'] ?? '10.1234/example') . "</code>";
    echo "<a href='#' style='color:#0f7a2a;text-decoration:none;font-size:10px;'>→</a>";
    echo "</div>";
    echo "</div>";
    echo "<div style='flex:1;'>";
    echo "<div style='font-size:11px;color:#666;margin-bottom:2px;'>APA Citation:</div>";
    echo "<div style='display:flex;align-items:center;gap:4px;'>";
    echo "<div style='color:#333;font-size:10px;line-height:1.2;background:#e8f5e8;padding:2px 6px;border-radius:3px;border-left:2px solid #0f7a2a;flex:1;'>" . htmlspecialchars(truncate_text($result['citation'], 60)) . "...</div>";
    echo "<button style='background:#0f7a2a;color:white;border:none;padding:2px 6px;border-radius:3px;font-size:9px;cursor:pointer;'>📋</button>";
    echo "</div>";
    echo "</div>";
    echo "</div>";
    
    echo "</div>";
    echo "<div style='width:100px;height:80px;background:linear-gradient(135deg, #e8f5e8, #d4edd4);border-radius:8px;display:flex;align-items:center;justify-content-center;color:#0f7a2a;font-size:10px;'>Research</div>";
    echo "</div>";
}

echo "<h2>Benefits of Green Theme</h2>";
echo "<ul>";
echo "<li>✅ <strong>Consistent Branding:</strong> Matches the system's green color palette</li>";
echo "<li>✅ <strong>Professional Look:</strong> Green theme conveys academic and environmental research</li>";
echo "<li>✅ <strong>Better Contrast:</strong> Green provides good readability and accessibility</li>";
echo "<li>✅ <strong>Cohesive Design:</strong> All research elements now use consistent colors</li>";
echo "<li>✅ <strong>Visual Hierarchy:</strong> Green gradients create clear visual distinction</li>";
echo "</ul>";

echo "<h2>Test Live Search</h2>";
echo "<p><a href='search.php?q=machine+learning&research=1'>Test green-themed research results</a></p>";
echo "<p><a href='search.php?q=agricultural+research&research=1'>Test with agricultural research query</a></p>";
echo "<p><small>Note: Click 'View Study' on any research result to see the green-themed modal</small></p>";
?>
