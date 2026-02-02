<?php
require_once 'functions.php';

echo "<h1>PubMed Search Fix Test</h1>";

echo "<h2>Testing PubMed Search Function</h2>";

$test_queries = [
    "childhood education",
    "medical research",
    "clinical trials",
    "public health"
];

foreach ($test_queries as $query) {
    echo "<h3>Testing: '$query'</h3>";
    
    try {
        $results = search_pubmed($query, 2);
        
        echo "<p>Results found: " . count($results) . "</p>";
        
        if (!empty($results)) {
            foreach ($results as $result) {
                echo "<div style='border:1px solid #ddd;padding:15px;margin:10px 0;background:#f9f9f9;border-radius:8px;'>";
                echo "<h4 style='color:#0f7a2a;margin:0 0 8px 0;'>" . htmlspecialchars($result['title']) . "</h4>";
                echo "<div style='display:flex;gap:6px;margin-bottom:8px;'>";
                echo "<span style='background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;padding:3px 8px;border-radius:12px;font-size:10px;'>Research</span>";
                echo "<span style='background:linear-gradient(135deg, #228B22, #0f7a2a);color:white;padding:3px 8px;border-radius:12px;font-size:10px;'>" . htmlspecialchars($result['source']) . "</span>";
                echo "</div>";
                echo "<p style='font-size:12px;color:#555;margin:0 0 6px 0;'><strong>Authors:</strong> " . htmlspecialchars($result['authors']) . "</p>";
                echo "<p style='font-size:12px;color:#555;margin:0 0 6px 0;'><strong>Year:</strong> " . htmlspecialchars($result['publication_date']) . "</p>";
                echo "<p style='font-size:12px;color:#555;margin:0 0 6px 0;'><strong>Journal:</strong> " . htmlspecialchars($result['journal']) . "</p>";
                echo "<p style='font-size:12px;color:#555;margin:0 0 6px 0;'><strong>DOI:</strong> " . htmlspecialchars($result['doi'] ?? 'No DOI') . "</p>";
                echo "<p style='font-size:12px;color:#555;margin:0 0 6px 0;'><strong>URL:</strong> <a href='" . htmlspecialchars($result['url']) . "' target='_blank'>" . htmlspecialchars($result['url']) . "</a></p>";
                echo "<p style='font-size:12px;color:#555;margin:0 0 6px 0;'><strong>Citation:</strong> " . htmlspecialchars($result['citation']) . "</p>";
                echo "</div>";
            }
        }
        
    } catch (Exception $e) {
        echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
}

echo "<h2>Testing Citation Generation</h2>";

// Test the citation function directly
$test_articles = [
    [
        'title' => 'Test Article on Medical Research',
        'authors' => 'Smith, J.; Johnson, M.; Brown, K.',
        'pubdate' => '2023-05-15',
        'source' => 'Journal of Medical Science',
        'doi' => '10.1016/j.jms.2023.04.001'
    ],
    [
        'title' => 'Clinical Study Results',
        'authors' => 'Chen, L.; Wang, H.',
        'pubdate' => '2023-03-10',
        'source' => 'Clinical Research Journal',
        'doi' => ''
    ]
];

foreach ($test_articles as $article) {
    echo "<h4>Testing Citation for: " . htmlspecialchars($article['title']) . "</h4>";
    
    try {
        $citation = generate_pubmed_citation($article);
        echo "<p style='background:#f8f9fa;padding:10px;border-radius:4px;'>" . htmlspecialchars($citation) . "</p>";
    } catch (Exception $e) {
        echo "<p style='color:red;'>Citation Error: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
}

echo "<h2>Fixes Applied</h2>";
echo "<ul>";
echo "<li>✅ <strong>Fixed array key issue:</strong> Changed from \$article['uid'] to using \$uid from foreach loop</li>";
echo "<li>✅ <strong>Fixed pubdate issue:</strong> Added proper fallback for missing pubdate</li>";
echo "<li>✅ <strong>Fixed explode error:</strong> Added type checking for authors array</li>";
echo "<li>✅ <strong>Fixed syntax error:</strong> Corrected string concatenation in citation</li>";
echo "<li>✅ <strong>Added uid parameter:</strong> Made uid parameter optional with default null</li>";
echo "</ul>";

echo "<h2>Test Live Search</h2>";
echo "<p><a href='search.php?q=childhood+education&research=1'>Test childhood education search</a></p>";
echo "<p><a href='search.php?q=medical+research&research=1'>Test medical research search</a></p>";
echo "<p><a href='search.php?q=clinical+trials&research=1'>Test clinical trials search</a></p>";
echo "<p><small>Note: PubMed search should now work without errors</small></p>";
?>
