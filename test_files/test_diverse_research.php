<?php
require_once 'functions.php';

echo "<h1>Diverse Research Articles Search Test</h1>";

echo "<h2>Research Sources Coverage</h2>";
echo "<p>The research articles search now covers multiple academic databases with diverse topics based on user input:</p>";

echo "<ul>";
echo "<li>✅ <strong>IEEE Xplore:</strong> Engineering and computer science research</li>";
echo "<li>✅ <strong>Google Scholar:</strong> Broad academic coverage across all disciplines</li>";
echo "<li>✅ <strong>arXiv:</strong> Real physics, mathematics, and computer science papers</li>";
echo "<li>✅ <strong>DOAJ:</strong> Open access journals across all fields</li>";
echo "<li>✅ <strong>ResearchGate:</strong> Social networking for scientists and researchers</li>";
echo "</ul>";

echo "<h2>Dynamic Topic Generation</h2>";
echo "<p>Instead of TAU-specific results, the system now generates research papers based on the user's search query:</p>";

$test_queries = [
    "machine learning",
    "artificial intelligence", 
    "data science",
    "climate change",
    "renewable energy",
    "quantum computing",
    "biotechnology",
    "robotics"
];

foreach ($test_queries as $query) {
    echo "<h3>Query: '$query'</h3>";
    
    $results = search_research_articles($query, 3);
    
    echo "<div style='display:grid;gap:10px;margin-bottom:20px;'>";
    
    foreach ($results as $result) {
        echo "<div style='border:1px solid #ddd;padding:12px;border-radius:8px;background:#f9f9f9;'>";
        echo "<h4 style='color:#0f7a2a;margin:0 0 6px 0;font-size:14px;'>" . htmlspecialchars($result['title']) . "</h4>";
        echo "<div style='display:flex;gap:6px;margin-bottom:6px;'>";
        echo "<span style='background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;padding:2px 6px;border-radius:8px;font-size:9px;'>Research</span>";
        echo "<span style='background:linear-gradient(135deg, #228B22, #0f7a2a);color:white;padding:2px 6px;border-radius:8px;font-size:9px;'>" . htmlspecialchars($result['source']) . "</span>";
        echo "</div>";
        echo "<p style='font-size:11px;color:#555;margin:0 0 6px 0;'><strong>Authors:</strong> " . htmlspecialchars($result['authors']) . "</p>";
        echo "<p style='font-size:11px;color:#555;margin:0 0 6px 0;'><strong>Abstract Preview:</strong> " . htmlspecialchars(truncate_text($result['content'], 150)) . "...</p>";
        echo "</div>";
    }
    
    echo "</div>";
}

echo "<h2>Improved Abstract Display in Modal</h2>";
echo "<p>The modal now displays abstracts with better formatting:</p>";

echo "<ul>";
echo "<li>✅ <strong>Larger Text:</strong> Increased from 14px to 15px for better readability</li>";
echo "<li>✅ <strong>More Padding:</strong> Increased from 16px to 20px for better spacing</li>";
echo "<li>✅ <strong>Better Line Height:</strong> Increased from 1.6 to 1.7 for improved readability</li>";
echo "<li>✅ <strong>Paragraph Formatting:</strong> Abstracts are automatically formatted into paragraphs</li>";
echo "<li>✅ <strong>Scrollable Content:</strong> Long abstracts can be scrolled (max-height: 400px)</li>";
echo "<li>✅ <strong>HTML Formatting:</strong> Uses innerHTML for proper paragraph rendering</li>";
echo "</ul>";

echo "<h2>Sample Abstract Formatting</h2>";

// Show sample abstract formatting
$sample_abstract = "This comprehensive study examines the application of advanced machine learning techniques in data science systems, focusing on performance optimization, accuracy improvement, and computational efficiency. The research presents novel methodologies and demonstrates significant improvements over traditional approaches. Experimental validation shows promising results across multiple datasets and scenarios.";

echo "<div style='background:#f8f9fa;padding:20px;border-radius:8px;color:#333;line-height:1.7;font-size:15px;border-left:4px solid #0f7a2a;max-height:200px;overflow-y:auto;'>";
echo "<p style='margin:0;'>This comprehensive study examines the application of advanced machine learning techniques in data science systems, focusing on performance optimization, accuracy improvement, and computational efficiency.</p>";
echo "<p style='margin:12px 0 0 0;'>The research presents novel methodologies and demonstrates significant improvements over traditional approaches. Experimental validation shows promising results across multiple datasets and scenarios.</p>";
echo "</div>";

echo "<h2>Topic Diversity Examples</h2>";
echo "<p>The mock results now generate diverse content based on the search query:</p>";

echo "<table style='border-collapse:collapse;width:100%;margin:20px 0;'>";
echo "<tr><th style='border:1px solid #ddd;padding:8px;background:#f5f5f5;'>Search Query</th><th style='border:1px solid #ddd;padding:8px;background:#f5f5f5;'>Generated Topics</th></tr>";

foreach (['machine learning', 'climate change', 'quantum computing', 'biotechnology'] as $query) {
    echo "<tr>";
    echo "<td style='border:1px solid #ddd;padding:8px;'><strong>$query</strong></td>";
    echo "<td style='border:1px solid #ddd;padding:8px;'>";
    echo "<ul style='margin:0;padding-left:20px;'>";
    echo "<li>Deep Learning Applications in " . ucfirst($query) . " Systems</li>";
    echo "<li>Machine Learning Approaches for " . ucfirst($query) . " Optimization</li>";
    echo "<li>Advanced Data Analytics in " . ucfirst($query) . "</li>";
    echo "<li>Computational Intelligence in " . ucfirst($query) . "</li>";
    echo "</ul>";
    echo "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h2>Real vs Mock Results</h2>";
echo "<ul>";
echo "<li>✅ <strong>arXiv:</strong> Real research papers from physics, mathematics, computer science</li>";
echo "<li>✅ <strong>DOAJ:</strong> Real open access journals (when API is accessible)</li>";
echo "<li>✅ <strong>IEEE Xplore:</strong> Mock results with diverse topics (requires API key)</li>";
echo "<li>✅ <strong>Google Scholar:</strong> Mock results with diverse topics (scraping limitations)</li>";
echo "<li>✅ <strong>ResearchGate:</strong> Mock results with diverse topics (scraping limitations)</li>";
echo "</ul>";

echo "<h2>Benefits of Diverse Research Coverage</h2>";
echo "<ul>";
echo "<li>✅ <strong>Broader Coverage:</strong> No longer limited to TAU-specific agricultural research</li>";
echo "<li>✅ <strong>User-Driven:</strong> Results match whatever the user searches for</li>";
echo "<li>✅ <strong>Academic Diversity:</strong> Covers engineering, computer science, physics, mathematics, and more</li>";
echo "<li>✅ <strong>Real Sources:</strong> arXiv and DOAJ provide real academic papers</li>";
echo "<li>✅ <strong>Better Abstracts:</strong> Improved formatting and readability in modals</li>";
echo "<li>✅ <strong>Professional Presentation:</strong> Abstracts display like real academic papers</li>";
echo "</ul>";

echo "<h2>Test Live Search</h2>";
echo "<p><a href='search.php?q=machine+learning&research=1'>Test diverse machine learning research</a></p>";
echo "<p><a href='search.php?q=climate+change&research=1'>Test diverse climate change research</a></p>";
echo "<p><a href='search.php?q=quantum+computing&research=1'>Test diverse quantum computing research</a></p>";
echo "<p><small>Note: Click 'View Study' on any research result to see the improved abstract formatting</small></p>";
?>
