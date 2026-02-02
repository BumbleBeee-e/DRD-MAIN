<?php
require_once 'functions.php';

echo "<h1>Enhanced Research Articles Search Test</h1>";

// Test the enhanced research articles search function
echo "<h2>Testing Enhanced Research Articles Search</h2>";

$test_queries = [
    "machine learning",
    "agricultural research",
    "deep learning",
    "sustainable farming",
    "iot agriculture"
];

foreach ($test_queries as $query) {
    echo "<h3>Query: '$query'</h3>";
    
    $results = search_research_articles($query, 5);
    
    echo "<p>Results found: " . count($results) . "</p>";
    
    if (!empty($results)) {
        foreach ($results as $result) {
            echo "<div style='border:1px solid #ddd;padding:15px;margin:10px 0;background:#f9f9f9;border-radius:8px;'>";
            echo "<h4 style='color:#6366f1;margin:0 0 8px 0;'>" . htmlspecialchars($result['title']) . "</h4>";
            echo "<div style='display:flex;gap:8px;margin-bottom:8px;'>";
            echo "<span style='background:linear-gradient(135deg, #6366f1, #8b5cf6);color:white;padding:4px 8px;border-radius:12px;font-size:11px;'>Research</span>";
            if (!empty($result['source'])) {
                echo "<span style='background:linear-gradient(135deg, #f59e0b, #d97706);color:white;padding:4px 8px;border-radius:12px;font-size:11px;'>" . htmlspecialchars($result['source']) . "</span>";
            }
            echo "</div>";
            echo "<p><strong>Authors:</strong> " . htmlspecialchars($result['authors']) . "</p>";
            echo "<p><strong>Year:</strong> " . htmlspecialchars($result['publication_date']) . "</p>";
            echo "<p><strong>Journal:</strong> " . htmlspecialchars($result['journal']) . "</p>";
            
            if (!empty($result['doi'])) {
                echo "<p><strong>DOI:</strong> <code>" . htmlspecialchars($result['doi']) . "</code></p>";
            }
            
            echo "<p><strong>Abstract:</strong> " . htmlspecialchars($result['snippet']) . "</p>";
            echo "<p><strong>URL:</strong> <a href='" . htmlspecialchars($result['url']) . "' target='_blank'>" . htmlspecialchars($result['url']) . "</a></p>";
            echo "<p><strong>Source:</strong> <a href='" . htmlspecialchars($result['source_url'] ?? '#') . "' target='_blank'>" . htmlspecialchars($result['source']) . "</a></p>";
            
            if (!empty($result['citation'])) {
                echo "<div style='background:#f0f4ff;padding:10px;border-radius:4px;margin-top:10px;'>";
                echo "<strong>APA Citation:</strong><br>";
                echo "<small>" . htmlspecialchars($result['citation']) . "</small>";
                echo "</div>";
            }
            
            echo "</div>";
        }
    } else {
        echo "<p>No results found</p>";
    }
    
    echo "<hr>";
}

echo "<h2>Individual Source Tests</h2>";

// Test each source individually
echo "<h3>IEEE Xplore Test</h3>";
$ieee_results = search_ieee_xplore("machine learning", 2);
echo "<p>IEEE Results: " . count($ieee_results) . "</p>";
foreach ($ieee_results as $result) {
    echo "<p>✅ " . htmlspecialchars($result['source']) . ": " . htmlspecialchars($result['title']) . "</p>";
}

echo "<h3>Google Scholar Test</h3>";
$scholar_results = search_google_scholar("machine learning", 2);
echo "<p>Google Scholar Results: " . count($scholar_results) . "</p>";
foreach ($scholar_results as $result) {
    echo "<p>✅ " . htmlspecialchars($result['source']) . ": " . htmlspecialchars($result['title']) . "</p>";
}

echo "<h3>arXiv Test</h3>";
$arxiv_results = search_arxiv("machine learning", 2);
echo "<p>arXiv Results: " . count($arxiv_results) . "</p>";
foreach ($arxiv_results as $result) {
    echo "<p>✅ " . htmlspecialchars($result['source']) . ": " . htmlspecialchars($result['title']) . "</p>";
}

echo "<h3>DOAJ Test</h3>";
$doaj_results = search_doaj("machine learning", 2);
echo "<p>DOAJ Results: " . count($doaj_results) . "</p>";
foreach ($doaj_results as $result) {
    echo "<p>✅ " . htmlspecialchars($result['source']) . ": " . htmlspecialchars($result['title']) . "</p>";
}

echo "<h3>ResearchGate Test</h3>";
$researchgate_results = search_researchgate("machine learning", 2);
echo "<p>ResearchGate Results: " . count($researchgate_results) . "</p>";
foreach ($researchgate_results as $result) {
    echo "<p>✅ " . htmlspecialchars($result['source']) . ": " . htmlspecialchars($result['title']) . "</p>";
}

echo "<h2>New Features Summary</h2>";
echo "<ul>";
echo "<li>✅ <strong>ResearchGate Integration:</strong> Added ResearchGate search with web scraping</li>";
echo "<li>✅ <strong>Source Labels:</strong> Each result shows which database it came from</li>";
echo "<li>✅ <strong>Multiple Sources:</strong> IEEE Xplore, Google Scholar, arXiv, DOAJ, ResearchGate</li>";
echo "<li>✅ <strong>Enhanced UI:</strong> Source badges with distinct colors</li>";
echo "<li>✅ <strong>Modal System:</strong> Detailed view with full research information</li>";
echo "<li>✅ <strong>Modal Features:</strong> Title, authors, DOI, abstract, APA citation</li>";
echo "<li>✅ <strong>Modal Actions:</strong> Visit source, copy citation, close</li>";
echo "<li>✅ <strong>Modal Design:</strong> Same styling as bulletin modal (green theme)</li>";
echo "<li>✅ <strong>Interactive Elements:</strong> Click outside to close, escape key</li>";
echo "</ul>";

echo "<h2>Modal Features</h2>";
echo "<ul>";
echo "<li><strong>Header:</strong> Purple gradient with title and source</li>";
echo "<li><strong>Authors Section:</strong> Clear author display</li>";
echo "<li><strong>Publication Info:</strong> Journal and publication date</li>";
echo "<li><strong>DOI Section:</strong> DOI with clickable link (if available)</li>";
echo "<li><strong>Abstract:</strong> Full abstract in styled box</li>";
echo "<li><strong>APA Citation:</strong> Full citation with copy button</li>";
echo "<li><strong>Actions:</strong> Visit source and close buttons</li>";
echo "<li><strong>Responsive:</strong> Works on all screen sizes</li>";
echo "</ul>";

echo "<h2>Quick Test</h2>";
echo "<p><a href='search.php?q=machine+learning&research=1'>Test live search for 'machine learning' with research articles</a></p>";
echo "<p><a href='search.php?q=agricultural+research&research=1'>Test live search for 'agricultural research' with research articles</a></p>";
echo "<p><a href='search.php?q=sustainable+farming&research=1'>Test live search for 'sustainable farming' with research articles</a></p>";

echo "<h2>What to Test</h2>";
echo "<ol>";
echo "<li>Search with 'research articles' checkbox checked</li>";
echo "<li>Verify source labels appear (IEEE Xplore, Google Scholar, etc.)</li>";
echo "<li>Click 'View Study' button to open modal</li>";
echo "<li>Check modal displays all information correctly</li>";
echo "<li>Test 'Visit Source' and 'Copy Citation' buttons</li>";
echo "<li>Try closing modal with X button, Escape key, or clicking outside</li>";
echo "<li>Verify DOI links work (if available)</li>";
echo "</ol>";
?>
