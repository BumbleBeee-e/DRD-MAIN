<?php
// Start output buffering to catch any accidental output
ob_start();

// Suppress all errors and warnings that could interfere with JSON
error_reporting(0);
ini_set('display_errors', 0);

// Set proper content type header
header('Content-Type: application/json; charset=utf-8');

require_once 'functions.php';

// Get search query from AJAX request
$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 5;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Only search if query is not empty
if (empty($query)) {
    ob_end_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Empty search query',
        'results' => []
    ]);
    exit;
}

try {
    // Get checkbox states
    $publishedOnly = isset($_GET['published']) && $_GET['published'] === '1';
    $externalOnly = isset($_GET['research']) && $_GET['research'] === '1';
    $tauArticlesOnly = isset($_GET['web']) && $_GET['web'] === '1';
    $bothEnabled = $publishedOnly && $externalOnly;
    $allThreeEnabled = $publishedOnly && $externalOnly && $tauArticlesOnly;
    
    // Get total count based on checkbox states
    if ($allThreeEnabled) {
        // Count all three: published + external + TAU articles
        $publishedCount = countPublishedResearchResults($query);
        $externalResults = search_research_articles($query, 1000);
        $externalCount = count($externalResults);
        $tauResults = searchContent($query);
        $tauCount = count($tauResults);
        $totalResults = $publishedCount + $externalCount + $tauCount;
        error_log("All three enabled - Published: $publishedCount, External: $externalCount, TAU: $tauCount, Total: $totalResults");
    } elseif ($bothEnabled) {
        // Count both published and external research
        $publishedCount = countPublishedResearchResults($query);
        $externalResults = search_research_articles($query, 1000);
        $externalCount = count($externalResults);
        $totalResults = $publishedCount + $externalCount;
        error_log("Both enabled - Published: $publishedCount, External: $externalCount, Total: $totalResults");
    } elseif ($publishedOnly) {
        // Count only published research
        $totalResults = countPublishedResearchResults($query);
        error_log("Published only - Total: $totalResults");
    } elseif ($externalOnly) {
        // Count only external research
        $externalResults = search_research_articles($query, 1000);
        $totalResults = count($externalResults);
        error_log("External only - Total: $totalResults");
    } elseif ($tauArticlesOnly) {
        // Count only TAU articles
        $tauResults = searchContent($query);
        $totalResults = count($tauResults);
        error_log("TAU articles only - Total: $totalResults");
    } else {
        // Default behavior
        $totalResults = countAllResearchResults($query);
        error_log("Default - Total: $totalResults");
    }
    
    // Calculate totalPages accurately
    $totalPages = $totalResults > 0 ? ceil($totalResults / $limit) : 1;
    
    // Validate and adjust page if needed
    if ($page < 1) $page = 1;
    if ($page > $totalPages && $totalPages > 0) $page = $totalPages;
    
    // Recalculate offset with validated page
    $offset = ($page - 1) * $limit;
    
    // Get results for the specific page using the same logic as counting
    $active_libraries = [];
    if ($allThreeEnabled) {
        // Get all three: published + external + TAU articles
        $publishedResults = searchPublishedResearch($query, $limit, $offset);
        $externalResults = search_research_articles($query, $limit);
        $tauResults = searchContent($query);
        
        // Extract active libraries from external results
        $active_libraries = extractActiveLibraries($externalResults);
        
        // Combine and sort results
        $allResults = array_merge($publishedResults, $externalResults, $tauResults);
        
        // Sort by year (newest first)
        usort($allResults, function($a, $b) {
            $aYear = isset($a['year_published']) ? $a['year_published'] : (isset($a['year_completed']) ? $a['year_completed'] : (isset($a['year']) ? $a['year'] : 0));
            $bYear = isset($b['year_published']) ? $b['year_published'] : (isset($b['year_completed']) ? $b['year_completed'] : (isset($b['year']) ? $b['year'] : 0));
            return $bYear - $aYear;
        });
        
        $results = array_slice($allResults, 0, $limit);
    } elseif ($bothEnabled) {
        // Get both published and external research
        $publishedResults = searchPublishedResearch($query, $limit, $offset);
        $externalResults = search_research_articles($query, $limit);
        
        // Extract active libraries from external results
        $active_libraries = extractActiveLibraries($externalResults);
        
        // Combine and sort results
        $allResults = array_merge($publishedResults, $externalResults);
        
        // Sort by year (newest first)
        usort($allResults, function($a, $b) {
            $aYear = isset($a['year_published']) ? $a['year_published'] : (isset($a['year_completed']) ? $a['year_completed'] : (isset($a['year']) ? $a['year'] : 0));
            $bYear = isset($b['year_published']) ? $b['year_published'] : (isset($b['year_completed']) ? $b['year_completed'] : (isset($b['year']) ? $b['year'] : 0));
            return $bYear - $aYear;
        });
        
        $results = array_slice($allResults, 0, $limit);
    } elseif ($publishedOnly) {
        $results = searchPublishedResearch($query, $limit, $offset);
    } elseif ($externalOnly) {
        $externalResults = search_research_articles($query, $limit);
        // Extract active libraries from external results
        $active_libraries = extractActiveLibraries($externalResults);
        $results = $externalResults;
    } elseif ($tauArticlesOnly) {
        $results = searchContent($query);
        // Apply pagination to TAU articles
        $results = array_slice($results, $offset, $limit);
    } else {
        $results = searchAllResearch($query, $limit, $offset);
    }
    
    // Debug: Log the pagination calculation
    error_log("Pagination Debug - Query: $query, Total Results: $totalResults, Limit: $limit, Page: $page, Offset: $offset, Total Pages: $totalPages, Results Count: " . count($results));
    
    // Extract active libraries from results
    $active_libraries = extractActiveLibraries($results);
    
    // Format results for display
    $formattedResults = [];
    foreach ($results as $result) {
        // Add source labels based on result type
        if (!isset($result['source_type'])) {
            // Determine source type based on available fields
            if (isset($result['url']) && strpos($result['url'], 'tau') !== false) {
                $result['source_type'] = 'tau';
                $result['source_label'] = 'TAU Article';
            } elseif (isset($result['source']) && (
                strpos($result['source'], 'IEEE') !== false || 
                strpos($result['source'], 'Google Scholar') !== false || 
                strpos($result['source'], 'arXiv') !== false || 
                strpos($result['source'], 'ResearchGate') !== false || 
                strpos($result['source'], 'PubMed') !== false || 
                strpos($result['source'], 'ScienceDirect') !== false || 
                strpos($result['source'], 'DOAJ') !== false
            )) {
                $result['source_type'] = 'external';
                $result['source_label'] = $result['source'];
            } else {
                $result['source_type'] = 'published';
                $result['source_label'] = 'Published Research';
            }
        }
        
        // Add display label for published research pattern
        if (!isset($result['display_label'])) {
            if (isset($result['status']) && strtolower($result['status']) === 'on-going') {
                $result['display_label'] = 'On-Going';
            } elseif (!empty($result['doi'])) {
                $result['display_label'] = 'With DOI';
            } else {
                $result['display_label'] = 'Research';
            }
        }
        
        // Clean and sanitize each field to prevent JSON issues
        $formattedResults[] = [
            'id' => (int)($result['id'] ?? 0),
            'title' => strip_tags($result['highlighted_title'] ?? $result['title'] ?? 'Untitled'),
            'researcher' => strip_tags($result['highlighted_researcher'] ?? $result['authors'] ?? $result['researcher'] ?? 'Unknown'),
            'project_lead' => strip_tags($result['highlighted_project_lead'] ?? $result['project_lead'] ?? ''),
            'abstract' => strip_tags($result['abstract'] ?? 'No abstract available'),
            'highlighted_abstract' => strip_tags($result['highlighted_abstract'] ?? $result['abstract'] ?? 'No abstract available'),
            'sdg_goals' => strip_tags(formatSDGGoals($result['sdg_map'] ?? '')),
            'journal' => strip_tags($result['highlighted_journal'] ?? $result['venue'] ?? $result['journal'] ?? ''),
            'doi' => isset($result['doi']) ? htmlspecialchars($result['doi']) : '',
            'year_published' => isset($result['year_published']) ? htmlspecialchars($result['year_published']) : 
                            (isset($result['year_completed']) ? htmlspecialchars($result['year_completed']) : 
                            (isset($result['year']) ? htmlspecialchars($result['year']) : '')),
            'issn' => isset($result['issn']) ? htmlspecialchars($result['issn']) : '',
            'eissn' => isset($result['eissn']) ? htmlspecialchars($result['eissn']) : '',
            'scopus_index' => isset($result['scopus_index']) ? htmlspecialchars($result['scopus_index']) : '',
            'file_path' => isset($result['file_path']) ? htmlspecialchars($result['file_path']) : '',
            'thumbnail_path' => isset($result['thumbnail_path']) ? htmlspecialchars($result['thumbnail_path']) : '',
            'source_type' => isset($result['source_type']) ? htmlspecialchars($result['source_type']) : 'published',
            'source_label' => isset($result['source_label']) ? htmlspecialchars($result['source_label']) : 'Published Research',
            'display_label' => isset($result['display_label']) ? htmlspecialchars($result['display_label']) : 'Research',
            'type' => isset($result['type']) ? htmlspecialchars($result['type']) : 'research',
            'status' => isset($result['status']) ? htmlspecialchars($result['status']) : 'Completed',
            'citations' => isset($result['citations']) ? (int)$result['citations'] : 0,
            'source' => isset($result['source']) ? htmlspecialchars($result['source']) : '',
            'funding_agency' => isset($result['funding_agency']) ? htmlspecialchars($result['funding_agency']) : '',
            'year_completed' => isset($result['year_completed']) ? htmlspecialchars($result['year_completed']) : '',
            'url' => isset($result['url']) ? htmlspecialchars($result['url']) : ''
        ];
    }
    
    $response = [
        'success' => true,
        'results' => $formattedResults,
        'query' => $query,
        'total_results' => $totalResults,
        'current_page' => $page,
        'total_pages' => $totalPages,
        'active_libraries' => $active_libraries
    ];
    
    // Clean any accidental output before sending JSON
    ob_end_clean();
    echo json_encode($response);
    
} catch (Exception $e) {
    error_log("Search error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Search error: ' . $e->getMessage(),
        'results' => []
    ]);
}

// Function to extract active libraries from results
function extractActiveLibraries($results) {
    $libraries = [];
    foreach ($results as $result) {
        if (isset($result['source']) && $result['source'] !== 'published' && $result['source'] !== 'tau') {
            $libraries[] = $result['source'];
        }
    }
    return array_unique($libraries);
}
?>
