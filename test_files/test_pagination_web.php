<?php
require_once 'functions.php';

echo "<h1>Pagination with Web Search Test</h1>";

// Simulate different scenarios
$test_scenarios = [
    ['q' => 'research', 'web' => false, 'page' => 1],
    ['q' => 'research', 'web' => true, 'page' => 1],
    ['q' => 'research', 'web' => true, 'page' => 2],
    ['q' => 'scuaa', 'web' => true, 'page' => 1],
];

foreach ($test_scenarios as $scenario) {
    echo "<h2>Scenario: Search '{$scenario['q']}' - Web: " . ($scenario['web'] ? 'ON' : 'OFF') . " - Page: {$scenario['page']}</h2>";
    
    // Build URL like the search page does
    $_GET = $scenario;
    
    // Use the same helper function
    function build_search_url($q, $page = null, $include_web = null) {
        $params = [];
        if (!empty($q)) $params['q'] = $q;
        if ($page !== null) $params['page'] = $page;
        if ($include_web === null) {
            $include_web = isset($_GET['web']) && $_GET['web'] === '1';
        }
        if ($include_web) $params['web'] = '1';
        
        return 'search.php' . (empty($params) ? '' : '?' . http_build_query($params));
    }
    
    // Test URL generation
    echo "<h3>Generated URLs:</h3>";
    echo "<p>Current page: " . build_search_url($scenario['q'], $scenario['page']) . "</p>";
    echo "<p>Previous page: " . build_search_url($scenario['q'], $scenario['page'] - 1) . "</p>";
    echo "<p>Next page: " . build_search_url($scenario['q'], $scenario['page'] + 1) . "</p>";
    
    // Test actual search
    $q = $scenario['q'];
    $page = $scenario['page'];
    $results_per_page = 5;
    
    $localResults = [];
    $webResults = [];
    $total_results = 0;
    
    if ($q !== '') {
        $all_local = searchContent($q);
        
        $get_web_results = isset($_GET['web']) && $_GET['web'] === '1';
        
        if ($get_web_results) {
            $webResults = web_search_tau($q, 5);
        }
        
        $all_results = array_merge($all_local, $webResults);
        $total_results = count($all_results);
        
        $localResults = array_slice($all_results, ($page - 1) * $results_per_page, $results_per_page);
    }
    
    echo "<h3>Results:</h3>";
    echo "<p>Total results: $total_results</p>";
    echo "<p>Page $page results: " . count($localResults) . "</p>";
    echo "<p>Web results included: " . ($get_web_results ? 'Yes' : 'No') . "</p>";
    
    if (!empty($localResults)) {
        foreach ($localResults as $result) {
            echo "<div style='border:1px solid #ddd;padding:10px;margin:5px 0;'>";
            echo "<strong>" . htmlspecialchars($result['title']) . "</strong>";
            echo " <span style='color:#666;'>(" . htmlspecialchars($result['type']) . ")</span>";
            echo "</div>";
        }
    }
    
    echo "<hr>";
}

echo "<h2>Test Summary</h2>";
echo "<p>All pagination links should preserve the 'web=1' parameter when web search is enabled.</p>";
echo "<p>When web search is OFF, pagination links should not include the web parameter.</p>";
echo "<p>The checkbox state should be maintained across all pages.</p>";
?>
