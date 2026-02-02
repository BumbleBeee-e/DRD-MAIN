<?php
require_once 'functions.php';

// Test search with different queries
$testQueries = [
    'agriculture',
    'rice',
    'research',
    'sustainable',
    'technology',
    'education',
    'climate',
    'water',
    'soil',
    'plant',
    'animal',
    'food',
    'health',
    'development',
    'management',
    'quality',
    'production',
    'system',
    'analysis',
    'data',
    'model',
    'method',
    'result',
    'carbon',
    'farming',
    'cultivation',
    'crop',
    'harvest',
    'agricultural',
    'study',
    'investigation',
    'experiment',
    'eco-friendly',
    'environmental',
    'green',
    'conservation',
    'tech',
    'innovation',
    'digital',
    'automation',
    'modern',
    'learning',
    'teaching',
    'academic',
    'instruction',
    'curriculum',
    'weather',
    'temperature',
    'irrigation',
    'hydro',
    'moisture',
    'hydration',
    'earth',
    'land',
    'ground',
    'dirt',
    'terrain',
    'vegetation',
    'flora',
    'botanical',
    'livestock',
    'creature',
    'fauna',
    'beast',
    'nutrition',
    'diet',
    'sustenance',
    'provisions',
    'wellness',
    'medical',
    'fitness',
    'wellbeing',
    'growth',
    'progress',
    'advancement',
    'improvement',
    'administration',
    'supervision',
    'control',
    'oversight',
    'standard',
    'excellence',
    'superior',
    'premium',
    'manufacturing',
    'creation',
    'output',
    'yield',
    'framework',
    'structure',
    'approach',
    'examination',
    'evaluation',
    'assessment',
    'review',
    'information',
    'statistics',
    'figures',
    'metrics',
    'pattern',
    'example',
    'prototype',
    'technique',
    'procedure',
    'process',
    'outcome',
    'finding',
    'conclusion',
    'effect'
];

echo "<h2>Testing Search Functions</h2>";

// Test database connection first
$database = new ResearchDatabase();
$db = $database->getConnection();

if (!$db) {
    echo "<h3 style='color: red;'>❌ Database Connection Failed</h3>";
    echo "<p>Cannot connect to research_repository database</p>";
    exit;
} else {
    echo "<h3 style='color: green;'>✅ Database Connected Successfully</h3>";
}

// Test if tables exist and have data
$tables = ['published', 'faculty_research'];
foreach ($tables as $table) {
    try {
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM $table");
        $stmt->execute();
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        echo "<p>📊 Table '$table' has $count records</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error accessing table '$table': " . $e->getMessage() . "</p>";
    }
}

// Test search functions
echo "<h3>Testing Search Functions</h3>";

$foundResults = 0;
$totalTests = 0;

foreach ($testQueries as $query) {
    $totalTests++;
    
    echo "<h4>Testing query: '$query'</h4>";
    
    // Test searchAllResearch
    $results = searchAllResearch($query, 5);
    
    if (!empty($results)) {
        $foundResults++;
        echo "<p style='color: green;'>✅ Found " . count($results) . " results</p>";
        
        // Show first result details
        $firstResult = $results[0];
        echo "<ul>";
        echo "<li><strong>Title:</strong> " . htmlspecialchars($firstResult['title']) . "</li>";
        echo "<li><strong>Researchers:</strong> " . htmlspecialchars($firstResult['researcher_s'] ?? 'N/A') . "</li>";
        echo "<li><strong>Source:</strong> " . htmlspecialchars($firstResult['source'] ?? 'N/A') . "</li>";
        echo "<li><strong>SDG Goals:</strong> " . htmlspecialchars($firstResult['sdg_map'] ?? 'N/A') . "</li>";
        echo "</ul>";
    } else {
        echo "<p style='color: orange;'>⚠️ No results found</p>";
        
        // Test fallback search
        $fallbackResults = fallbackSearch($query, 5);
        if (!empty($fallbackResults)) {
            echo "<p style='color: blue;'>🔄 Fallback search found " . count($fallbackResults) . " results</p>";
        } else {
            echo "<p style='color: red;'>❌ Fallback search also found no results</p>";
        }
    }
    
    echo "<hr>";
}

echo "<h3>Summary</h3>";
echo "<p>Total queries tested: $totalTests</p>";
echo "<p>Queries with results: $foundResults</p>";
echo "<p>Success rate: " . round(($foundResults / $totalTests) * 100, 2) . "%</p>";

// Test specific sample data from the database
echo "<h3>Testing with Sample Data</h3>";

// Get a few sample records to test against
try {
    $stmt = $db->prepare("SELECT title, researcher_s, abstract, sdg_map FROM published LIMIT 3");
    $stmt->execute();
    $samples = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($samples as $sample) {
        echo "<h4>Sample Record:</h4>";
        echo "<p><strong>Title:</strong> " . htmlspecialchars($sample['title']) . "</p>";
        echo "<p><strong>Researchers:</strong> " . htmlspecialchars($sample['researcher_s']) . "</p>";
        echo "<p><strong>SDG:</strong> " . htmlspecialchars($sample['sdg_map']) . "</p>";
        
        // Extract keywords from title to test
        $titleWords = explode(' ', $sample['title']);
        foreach ($titleWords as $word) {
            if (strlen($word) > 3) { // Test with words longer than 3 characters
                $testResults = searchAllResearch($word, 3);
                if (!empty($testResults)) {
                    echo "<p style='color: green;'>✅ Keyword '$word' found " . count($testResults) . " results</p>";
                    break;
                }
            }
        }
        echo "<hr>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error getting sample data: " . $e->getMessage() . "</p>";
}
?>
