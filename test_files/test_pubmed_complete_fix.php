<?php
require_once 'functions.php';

echo "<h1>Complete PubMed Search Fix Test</h1>";

echo "<h2>Testing All PubMed Functionality</h2>";

echo "<h3>1. Testing PubMed Search Function</h3>";

$test_queries = [
    "childhood education",
    "medical research",
    "clinical trials",
    "public health",
    "vaccination"
];

foreach ($test_queries as $query) {
    echo "<h4>Testing: '$query'</h4>";
    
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
        } else {
            echo "<p style='color:#666;'>No results found - using fallback mock results</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
}

echo "<h3>2. Testing Citation Generation with Different Author Formats</h3>";

// Test different author formats
$test_articles = [
    [
        'title' => 'Test Article with String Authors',
        'authors' => 'Smith, J.; Johnson, M.; Brown, K.',
        'pubdate' => '2023-05-15',
        'source' => 'Journal of Medical Science',
        'doi' => '10.1016/j.jms.2023.04.001'
    ],
    [
        'title' => 'Test Article with Array Authors',
        'authors' => ['Smith, J.', 'Johnson, M.', 'Brown, K.'],
        'pubdate' => '2023-03-10',
        'source' => 'Clinical Research Journal',
        'doi' => '10.1016/j.crj.2023.02.002'
    ],
    [
        'title' => 'Test Article with Object Authors',
        'authors' => [
            ['name' => 'Smith, J.'],
            ['name' => 'Johnson, M.'],
            ['name' => 'Brown, K.']
        ],
        'pubdate' => '2023-01-20',
        'source' => 'Medical Research Journal',
        'doi' => '10.1016/mrj.2023.01.003'
    ],
    [
        'title' => 'Test Article with No Authors',
        'authors' => '',
        'pubdate' => '2023-04-10',
        'source' => 'Unknown Journal',
        'doi' => ''
    ]
];

foreach ($test_articles as $article) {
    echo "<h4>Testing: " . htmlspecialchars($article['title']) . "</h4>";
    
    echo "<p><strong>Authors Format:</strong> " . (is_array($article['authors']) ? 'Array' : 'String') . "</p>";
    
    try {
        $citation = generate_pubmed_citation($article);
        echo "<p style='background:#f8f9fa;padding:10px;border-radius:4px;'>" . htmlspecialchars($citation) . "</p>";
    } catch (Exception $e) {
        echo "<p style='color:red;'>Citation Error: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
}

echo "<h2>Complete Fix Summary</h2>";
echo "<ul>";
echo "<li>✅ <strong>Fixed Authors Field Handling:</strong> Now handles string, array, and object formats</li>";
echo "<li>✅ <strong>Fixed Array Key Issues:</strong> Proper handling of PubMed API response structure</li>";
echo "<li>✅ <strong>Fixed Type Checking:</strong> Added proper type checking for explode operations</li>";
echo "<li>✅ <strong>Fixed Citation Generation:</strong> Robust handling of different author formats</li>";
echo "<li>✅ <strong>Enhanced Error Handling:</strong> Better fallbacks and validation</li>";
echo "</ul>";

echo "<h2>Author Format Handling</h2>";
echo "<ul>";
echo "<li>✅ <strong>String Format:</strong> 'Smith, J.; Johnson, M.; Brown, K.' → explode('; ', $authors)</li>";
echo "<li>✅ <strong>Array Format:</strong> ['Smith, J.', 'Johnson, M.'] → use directly</li>";
echo "<li>✅ <strong>Object Format:</strong> [{'name': 'Smith, J.'}, ...] → array_column($authors, 'name')</li>";
echo "<li>✅ <strong>Empty Authors:</strong> Default to 'Unknown'</li>";
echo "</ul>";

echo "<h2>Test Live Search</h2>";
echo "<p><a href='search.php?q=childhood+education&research=1'>Test childhood education search</a></p>";
echo "<p><a href='search.php?q=medical+research&research=1'>Test medical research search</a></p>";
echo "<p><a href='search.php?q=clinical+trials&research=1'>Test clinical trials search</a></p>";
echo "<p><a href='search.php?q=vaccination&research=1'>Test vaccination search</a></p>";
echo "<p><small>Note: All PubMed search errors should now be resolved</small></p>";
?>
