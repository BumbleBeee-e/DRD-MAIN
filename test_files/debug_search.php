<?php
require_once 'functions.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Test the search function directly
$query = "agriculture";
echo "Testing search for: " . $query . "<br>";

try {
    $results = searchAllResearch($query, 5);
    echo "Search completed successfully!<br>";
    echo "Number of results: " . count($results) . "<br><br>";
    
    foreach ($results as $result) {
        echo "Title: " . htmlspecialchars($result['title']) . "<br>";
        echo "Source: " . htmlspecialchars($result['source']) . "<br>";
        echo "Type: " . htmlspecialchars($result['type']) . "<br>";
        echo "Researchers: " . htmlspecialchars($result['researcher_s']) . "<br>";
        echo "SDG: " . htmlspecialchars($result['sdg_map']) . "<br>";
        echo "<hr>";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "<br>";
    echo "File: " . $e->getFile() . "<br>";
    echo "Line: " . $e->getLine() . "<br>";
}

// Test JSON encoding
echo "<br>Testing JSON encoding:<br>";
$testData = [
    'success' => true,
    'query' => $query,
    'total_results' => 2,
    'results' => [
        [
            'id' => 1,
            'title' => 'Test Research',
            'researcher' => 'John Doe',
            'abstract' => 'Test abstract with special chars: "quotes" and apostrophes'
        ]
    ]
];

$json = json_encode($testData, JSON_UNESCAPED_UNICODE | JSON_HEX_QUOT | JSON_HEX_TAG);
echo "JSON: " . $json . "<br>";
echo "JSON Error: " . json_last_error_msg() . "<br>";
?>
