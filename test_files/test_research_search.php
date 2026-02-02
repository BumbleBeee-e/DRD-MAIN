<?php
require_once 'functions.php';

echo "<h1>Research Articles Search Test</h1>";

// Test the research articles search function
echo "<h2>Testing Research Articles Search</h2>";

$test_queries = [
    "machine learning",
    "agricultural research",
    "deep learning",
    "sustainable farming",
    "iot agriculture"
];

foreach ($test_queries as $query) {
    echo "<h3>Query: '$query'</h3>";
    
    $results = search_research_articles($query, 3);
    
    echo "<p>Results found: " . count($results) . "</p>";
    
    if (!empty($results)) {
        foreach ($results as $result) {
            echo "<div style='border:1px solid #ddd;padding:15px;margin:10px 0;background:#f9f9f9;border-radius:8px;'>";
            echo "<h4 style='color:#6366f1;margin:0 0 8px 0;'>" . htmlspecialchars($result['title']) . "</h4>";
            echo "<p><strong>Type:</strong> " . htmlspecialchars($result['type']) . "</p>";
            echo "<p><strong>Authors:</strong> " . htmlspecialchars($result['authors']) . "</p>";
            echo "<p><strong>Year:</strong> " . htmlspecialchars($result['publication_date']) . "</p>";
            echo "<p><strong>Journal:</strong> " . htmlspecialchars($result['journal']) . "</p>";
            
            if (!empty($result['doi'])) {
                echo "<p><strong>DOI:</strong> <code>" . htmlspecialchars($result['doi']) . "</code></p>";
            }
            
            echo "<p><strong>Abstract:</strong> " . htmlspecialchars($result['snippet']) . "</p>";
            echo "<p><strong>URL:</strong> <a href='" . htmlspecialchars($result['url']) . "' target='_blank'>" . htmlspecialchars($result['url']) . "</a></p>";
            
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

echo "<h3>Google Scholar Test</h3>";
$scholar_results = search_google_scholar("machine learning", 2);
echo "<p>Google Scholar Results: " . count($scholar_results) . "</p>";

echo "<h3>arXiv Test</h3>";
$arxiv_results = search_arxiv("machine learning", 2);
echo "<p>arXiv Results: " . count($arxiv_results) . "</p>";

echo "<h3>DOAJ Test</h3>";
$doaj_results = search_doaj("machine learning", 2);
echo "<p>DOAJ Results: " . count($doaj_results) . "</p>";

echo "<h2>APA Citation Generation Test</h2>";
$test_article = [
    'title' => 'Test Article Title',
    'authors' => 'Smith, J.; Doe, A.',
    'year' => '2023',
    'venue' => 'Journal of Testing',
    'doi' => '10.1234/test.2023.5678'
];

$apa_citation = generate_apa_citation($test_article);
echo "<p><strong>Test Article:</strong></p>";
echo "<div style='background:#f0f4ff;padding:10px;border-radius:4px;'>";
echo "<code>" . htmlspecialchars($apa_citation) . "</code>";
echo "</div>";

echo "<h2>What to Expect in Live Search</h2>";
echo "<ul>";
echo "<li><strong>Research Badge:</strong> Purple gradient badge for research articles</li>";
echo "<li><strong>Authors Display:</strong> Shows author names prominently</li>";
echo "<li><strong>Journal Information:</strong> Displays journal name and year</li>";
echo "<li><strong>DOI Section:</strong> Shows DOI with clickable link</li>";
echo "<li><strong>APA Citation:</strong> Full APA 7th edition citation with copy button</li>";
echo "<li><strong>Copy Functionality:</strong> One-click copy to clipboard with notification</li>";
echo "<li><strong>Multiple Sources:</strong> IEEE, Google Scholar, arXiv, and DOAJ</li>";
echo "</ul>";

echo "<h2>Quick Test</h2>";
echo "<p><a href='search.php?q=machine+learning&research=1'>Test live search for 'machine learning' with research articles</a></p>";
echo "<p><a href='search.php?q=agricultural+research&research=1'>Test live search for 'agricultural research' with research articles</a></p>";
?>
