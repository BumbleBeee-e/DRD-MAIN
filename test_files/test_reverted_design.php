<?php
require_once 'functions.php';

echo "<h1>Reverted Search Results Design</h1>";

echo "<h2>Design Changes Made</h2>";
echo "<ul>";
echo "<li>✅ <strong>Reverted to Original Card Layout:</strong> Back to the card-based design you preferred</li>";
echo "<li>✅ <strong>Kept Performance Improvements:</strong> Caching and optimized search order maintained</li>";
echo "<li>✅ <strong>Fixed Label Text:</strong> Changed 'Research articles' to 'External Research Studies'</li>";
echo "<li>✅ <strong>Fixed Array Key Warnings:</strong> Added proper checks for authors and publication_date</li>";
echo "<li>✅ <strong>Maintained All Features:</strong> Research modal, DOI, citations, and source badges</li>";
echo "</ul>";

echo "<h2>Original Card Layout Features</h2>";
echo "<p>The search results now display in the original card format with:</p>";

echo "<ul>";
echo "<li>✅ <strong>Card Design:</strong> Individual cards with hover effects and shadows</li>";
echo "<li>✅ <strong>Image Thumbnails:</strong> 100x80px images with fallback icons</li>";
echo "<li>✅ <strong>Meta Information:</strong> Authors, dates, journals in meta row</li>";
echo "<li>✅ <strong>Source Badges:</strong> Color-coded badges for different result types</li>";
echo "<li>✅ <strong>Action Buttons:</strong> View Study and Visit Source buttons for research</li>";
echo "<li>✅ <strong>DOI & Citation:</strong> Compact display with copy functionality</li>";
echo "</ul>";

echo "<h2>Sample Card Display</h2>";

// Sample result for demonstration
$sample_result = [
    'title' => 'Early Childhood Education: A Comprehensive Analysis',
    'authors' => 'Smith, J.; Johnson, M.; Brown, K.',
    'publication_date' => '2023',
    'journal' => 'Journal of Educational Research',
    'type' => 'research',
    'source' => 'arXiv',
    'content' => 'This comprehensive study examines various approaches to early childhood education...',
    'snippet' => 'This comprehensive study examines various approaches to early childhood education...',
    'doi' => '10.1234/jer.2023.001',
    'citation' => 'Smith, J., Johnson, M., & Brown, K. (2023). Early Childhood Education: A Comprehensive Analysis. Journal of Educational Research.',
    'url' => 'https://arxiv.org/abs/1234.56789'
];

echo "<div style='padding:16px;border:1px solid #e0e0e0;border-radius:12px;background:#fff;box-shadow:0 2px 8px rgba(0,0,0,0.08);transition:all 0.3s ease;'>";
echo "<div style='display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;'>";
echo "<div style='flex:1;min-width:200px;'>";

echo "<div style='font-weight:700;color:#0f2a0f;margin-bottom:8px;font-size:16px;line-height:1.3;'>";
echo "<a href='#' style='color:inherit;text-decoration:none;'>";
echo htmlspecialchars($sample_result['title']);
echo "</a>";
echo "</div>";

echo "<div style='display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-bottom:8px;'>";
echo "<span style='background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;padding:3px 8px;border-radius:12px;font-size:10px;font-weight:600;'>Research</span>";
echo "<span style='background:linear-gradient(135deg, #228B22, #0f7a2a);color:white;padding:3px 8px;border-radius:12px;font-size:10px;font-weight:600;'>" . htmlspecialchars($sample_result['source']) . "</span>";
echo "<span style='color:#666;font-size:11px;'><strong>Authors:</strong> " . htmlspecialchars($sample_result['authors']) . "</span>";
echo "<span style='color:#666;font-size:11px;display:flex;align-items:center;gap:4px;'>";
echo "<svg width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>";
echo "<rect x='3' y='4' width='18' height='18' rx='2' ry='2'></rect>";
echo "<line x1='16' y1='2' x2='16' y2='6'></line>";
echo "<line x1='8' y1='2' x2='8' y2='6'></line>";
echo "<line x1='3' y1='10' x2='21' y2='10'></line>";
echo "</svg>";
echo htmlspecialchars($sample_result['publication_date']);
echo "</span>";
echo "</div>";

echo "<div style='color:#555;line-height:1.5;font-size:13px;'>";
echo htmlspecialchars($sample_result['snippet']);
echo "</div>";

echo "<div style='margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;'>";
echo "<button style='background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;border:none;padding:6px 12px;border-radius:4px;font-size:12px;cursor:pointer;font-weight:500;'>📄 View Study</button>";
echo "<a href='#' style='background:linear-gradient(135deg, #228B22, #0f7a2a);color:white;text-decoration:none;padding:6px 12px;border-radius:4px;font-size:12px;font-weight:500;'>🔗 Visit Source</a>";
echo "</div>";

echo "<div style='margin-top:8px;display:flex;gap:8px;align-items:flex-start;flex-wrap:wrap;'>";
echo "<div style='flex:1;min-width:200px;'>";
echo "<div style='font-size:11px;color:#666;margin-bottom:2px;'>DOI:</div>";
echo "<div style='display:flex;align-items:center;gap:4px;'>";
echo "<code style='background:#f8f9fa;padding:2px 6px;border-radius:3px;font-size:10px;border:1px solid #e9ecef;flex:1;'>" . htmlspecialchars($sample_result['doi']) . "</code>";
echo "<a href='https://doi.org/" . htmlspecialchars($sample_result['doi']) . "' target='_blank' style='color:#0f7a2a;text-decoration:none;font-size:10px;'>→</a>";
echo "</div>";
echo "</div>";

echo "<div style='flex:1;min-width:200px;'>";
echo "<div style='font-size:11px;color:#666;margin-bottom:2px;'>APA Citation:</div>";
echo "<div style='display:flex;align-items:center;gap:4px;'>";
echo "<div style='color:#333;font-size:10px;line-height:1.2;background:#e8f5e8;padding:2px 6px;border-radius:3px;border-left:2px solid #0f7a2a;flex:1;'>" . htmlspecialchars(truncate_text($sample_result['citation'], 80)) . "...</div>";
echo "<button style='background:#0f7a2a;color:white;border:none;padding:2px 6px;border-radius:3px;font-size:9px;cursor:pointer;'>📋</button>";
echo "</div>";
echo "</div>";
echo "</div>";

echo "</div>";

echo "<div style='width:100px;height:80px;flex-shrink:0;'>";
echo "<div style='width:100%;height:100%;background:linear-gradient(135deg, #e8f5e8, #d4edd4);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#0f7a2a;font-size:10px;text-align:center;padding:4px;'>";
echo "<div style='display:flex;flex-direction:column;align-items:center;gap:2px;'>";
echo "<svg width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>";
echo "<path d='M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'></path>";
echo "<polyline points='14,2 14,8 20,8'></polyline>";
echo "<line x1='16' y1='13' x2='8' y2='13'></line>";
echo "<line x1='16' y1='17' x2='8' y2='17'></line>";
echo "</svg>";
echo "<span>Research</span>";
echo "</div>";
echo "</div>";
echo "</div>";

echo "</div>";
echo "</div>";

echo "<h2>Performance Optimizations Maintained</h2>";
echo "<ul>";
echo "<li>✅ <strong>Caching System:</strong> Results cached for 30 minutes</li>";
echo "<li>✅ <strong>Optimized Search Order:</strong> Fast sources first</li>";
echo "<li>✅ <strong>Error Handling:</strong> Robust error handling for all sources</li>";
echo "<li>✅ <strong>Early Termination:</strong> Stops when enough results found</li>";
echo "</ul>";

echo "<h2>Fixed Issues</h2>";
echo "<ul>";
echo "<li>✅ <strong>Array Key Warnings:</strong> Added proper checks for authors and publication_date</li>";
echo "<li>✅ <strong>Label Text:</strong> Updated to 'External Research Studies'</li>";
echo "<li>✅ <strong>Original Design:</strong> Restored card layout you preferred</li>";
echo "</ul>";

echo "<h2>Test Live Search</h2>";
echo "<p><a href='search.php?q=childhood+education&research=1'>Test reverted design with research</a></p>";
echo "<p><a href='search.php?q=medical+research&research=1'>Test with different query</a></p>";
echo "<p><a href='search.php?q=climate+change&research=1'>Test environmental research</a></p>";
echo "<p><small>Note: The search results now use the original card design with performance optimizations and proper error handling</small></p>";
?>
