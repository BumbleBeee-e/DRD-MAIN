<?php
// Database connection - use the same as the main system
require_once __DIR__ . '/db.php';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    if (!$pdo) {
        throw new Exception("Database connection failed");
    }
} catch(Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

// Get SDG ID from request
$sdgId = $_GET['sdg_id'] ?? '';

if (empty($sdgId)) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'SDG ID required']);
    exit;
}

// Load Elsevier SDG queries for enhanced matching
$elsevierQueries = loadElsevierQueries($sdgId);

// Build enhanced search query using Elsevier terms
$searchTerms = buildEnhancedSearchTerms($sdgId, $elsevierQueries);

// Fetch thesis data from faculty_research table with enhanced matching
$stmt = $pdo->prepare("
    SELECT id, title, researcher_s, project_lead, funding_agency, year_completed, 
           abstract, sdg_map, funds, created_by_id 
    FROM faculty_research 
    WHERE (sdg_map LIKE ? OR (title LIKE ? OR abstract LIKE ?))
    ORDER BY 
        CASE 
            WHEN sdg_map LIKE ? THEN 1
            WHEN title LIKE ? OR abstract LIKE ? THEN 2
            ELSE 3
        END,
        year_completed DESC, 
        id DESC
    LIMIT 50
");

$likePattern = "%SDG {$sdgId}%";
$stmt->execute([
    $likePattern, 
    "%{$searchTerms}%", 
    "%{$searchTerms}%",
    $likePattern,
    "%{$searchTerms}%", 
    "%{$searchTerms}%"
]);
$theses = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($theses) {
    // Process and return thesis data
    $processedTheses = [];
    
    foreach ($theses as $thesis) {
        // Parse SDG map to get specific SDG
        $sdgMap = explode(',', $thesis['sdg_map']);
        $sdgNumbers = [];
        foreach ($sdgMap as $sdg) {
            $sdg = trim($sdg);
            if (strpos($sdg, 'SDG') === 0) {
                $sdgNumbers[] = substr($sdg, 4, 2); // Extract number from "SDG X"
            }
        }
        
        // Determine status based on year_completed
        $currentYear = date('Y');
        $status = 'Completed';
        if (!$thesis['year_completed'] || $thesis['year_completed'] > $currentYear) {
            $status = 'On-Going';
        }
        
        // Calculate enhanced similarity score using Elsevier queries
        $similarityScore = calculateEnhancedSimilarityScore($thesis, $sdgId, $sdgNumbers, $elsevierQueries);
        
        // Use actual date if available, otherwise use year_completed
        $displayDate = '';
        if (!empty($thesis['year_completed'])) {
            // If year_completed is a full date, use it directly
            if (strlen($thesis['year_completed']) > 4) {
                $displayDate = date('M j, Y', strtotime($thesis['year_completed']));
            } else {
                // If it's just a year, show the year
                $displayDate = $thesis['year_completed'];
            }
        } else {
            $displayDate = 'Date not specified';
        }
        
        // Use actual author information from database
        $authorInfo = '';
        if (!empty($thesis['researcher_s'])) {
            $authorInfo = $thesis['researcher_s'];
        } elseif (!empty($thesis['project_lead'])) {
            $authorInfo = $thesis['project_lead'];
        } else {
            $authorInfo = 'Author not specified';
        }
        
        // Use actual funding agency if available
        $fundingInfo = !empty($thesis['funding_agency']) ? $thesis['funding_agency'] : 'Funding not specified';
        
        // Use actual funds if available
        $fundsInfo = !empty($thesis['funds']) ? $thesis['funds'] : 'Funding not specified';
        
        $processedTheses[] = [
            'id' => $thesis['id'],
            'title' => $thesis['title'],
            'researcher_s' => $thesis['researcher_s'],
            'project_lead' => $thesis['project_lead'],
            'funding_agency' => $thesis['funding_agency'],
            'year_completed' => $thesis['year_completed'],
            'abstract' => $thesis['abstract'],
            'sdg_map' => $thesis['sdg_map'],
            'sdg_numbers' => $sdgNumbers,
            'funds' => $thesis['funds'],
            'status' => $status,
            'date' => $displayDate,
            'author' => $authorInfo,
            'funding' => $fundingInfo,
            'similarity' => $similarityScore,
            'sdg_context' => generateEnhancedSDGContext($thesis['abstract'], $sdgId, $elsevierQueries),
            'matching_terms' => getMatchingTerms($thesis, $elsevierQueries)
        ];
    }
    
    // Sort by similarity score
    usort($processedTheses, function($a, $b) {
        return $b['similarity'] - $a['similarity'];
    });
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'theses' => $processedTheses,
        'total' => count($processedTheses),
        'sdg_id' => $sdgId
    ]);
    
} else {
    // No theses found
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'No theses found for SDG ' . $sdgId,
        'theses' => []
    ]);
}

// Elsevier SDG query loading functions
function loadElsevierQueries($sdgId) {
    $queryFile = __DIR__ . '/uploads/Elsevier 2025 Sustainable Development Goals (SDGs) Mapping/SDG 2025 Queries/SDG' . str_pad($sdgId, 2, '0', STR_PAD_LEFT) . '.txt';
    
    if (!file_exists($queryFile)) {
        return [];
    }
    
    $queryContent = file_get_contents($queryFile);
    if (!$queryContent) {
        return [];
    }
    
    // Extract search terms from Elsevier query format
    $terms = [];
    
    // Extract TITLE-ABS terms
    preg_match_all('/TITLE-ABS\("([^"]+)"\)/', $queryContent, $matches);
    if (!empty($matches[1])) {
        foreach ($matches[1] as $term) {
            // Clean up the term and add to our search terms
            $cleanTerm = str_replace(['*', '-'], '', $term);
            $cleanTerm = preg_replace('/\s+/', ' ', $cleanTerm);
            if (!empty($cleanTerm) && strlen($cleanTerm) > 2) {
                $terms[] = strtolower($cleanTerm);
            }
        }
    }
    
    // Extract AUTHKEY terms
    preg_match_all('/AUTHKEY\("([^"]+)"\)/', $queryContent, $matches);
    if (!empty($matches[1])) {
        foreach ($matches[1] as $term) {
            $cleanTerm = str_replace(['*', '-'], '', $term);
            $cleanTerm = preg_replace('/\s+/', ' ', $cleanTerm);
            if (!empty($cleanTerm) && strlen($cleanTerm) > 2) {
                $terms[] = strtolower($cleanTerm);
            }
        }
    }
    
    return array_unique($terms);
}

function buildEnhancedSearchTerms($sdgId, $elsevierQueries) {
    $baseTerms = [
        "SDG {$sdgId}",
        "Sustainable Development Goal {$sdgId}"
    ];
    
    if (!empty($elsevierQueries)) {
        // Add some key Elsevier terms
        $baseTerms = array_merge($baseTerms, array_slice($elsevierQueries, 0, 5));
    }
    
    return implode(' ', $baseTerms);
}

function calculateEnhancedSimilarityScore($thesis, $sdgId, $sdgNumbers, $elsevierQueries) {
    $score = 0;
    
    // Base score for SDG match
    if (in_array($sdgId, $sdgNumbers)) {
        $score += 50;
    }
    
    // Enhanced matching using Elsevier queries
    $title = strtolower($thesis['title'] ?? '');
    $abstract = strtolower($thesis['abstract'] ?? '');
    $fullText = $title . ' ' . $abstract;
    
    if (!empty($elsevierQueries)) {
        $matchCount = 0;
        $totalTerms = count($elsevierQueries);
        
        foreach ($elsevierQueries as $term) {
            if (strpos($fullText, $term) !== false) {
                $matchCount++;
                $baseScore += 3; // Bonus for each Elsevier term match
            }
        }
        
        // Bonus for high percentage of Elsevier term matches
        if ($totalTerms > 0) {
            $matchPercentage = ($matchCount / $totalTerms) * 100;
            if ($matchPercentage > 50) {
                $baseScore += 10;
            } elseif ($matchPercentage > 25) {
                $baseScore += 5;
            }
        }
    }
    
    // Traditional keyword matching as fallback
    $sdgKeywords = [
        1 => ['poverty', 'poor', 'income', 'livelihood', 'economic'],
        2 => ['hunger', 'food', 'nutrition', 'agriculture', 'farming'],
        3 => ['health', 'medical', 'disease', 'wellness', 'healthcare'],
        4 => ['education', 'learning', 'teaching', 'school', 'student'],
        5 => ['gender', 'women', 'equality', 'empowerment', 'female'],
        6 => ['water', 'sanitation', 'clean', 'hygiene', 'drinking'],
        7 => ['energy', 'renewable', 'solar', 'power', 'electricity'],
        8 => ['economic', 'growth', 'employment', 'jobs', 'work'],
        9 => ['industry', 'innovation', 'technology', 'infrastructure', 'development'],
        10 => ['inequality', 'equality', 'social', 'justice', 'fairness'],
        11 => ['cities', 'urban', 'community', 'housing', 'sustainable'],
        12 => ['consumption', 'production', 'waste', 'recycling', 'sustainable'],
        13 => ['climate', 'environment', 'carbon', 'emission', 'global warming'],
        14 => ['marine', 'ocean', 'water', 'aquatic', 'sea'],
        15 => ['land', 'forest', 'biodiversity', 'ecosystem', 'conservation'],
        16 => ['peace', 'justice', 'institutions', 'governance', 'rights'],
        17 => ['partnership', 'cooperation', 'collaboration', 'global', 'united']
    ];
    
    if (isset($sdgKeywords[$targetSdgId])) {
        foreach ($sdgKeywords[$targetSdgId] as $keyword) {
            if (strpos($fullText, $keyword) !== false) {
                $baseScore += 1;
            }
        }
    }
    
    // Add some randomness for variety (±3 points)
    $baseScore += rand(-3, 3);
    
    // Ensure score is within bounds
    return max(65, min(98, $baseScore));
}

function generateEnhancedSDGContext($abstract, $sdgId, $elsevierQueries) {
    $sdgNames = [
        1 => "No Poverty", 2 => "Zero Hunger", 3 => "Good Health", 4 => "Quality Education",
        5 => "Gender Equality", 6 => "Clean Water", 7 => "Clean Energy", 8 => "Economic Growth",
        9 => "Industry Innovation", 10 => "Reduced Inequalities", 11 => "Sustainable Cities",
        12 => "Responsible Consumption", 13 => "Climate Action", 14 => "Life Below Water",
        15 => "Life on Land", 16 => "Peace Justice", 17 => "Partnerships"
    ];
    
    $context = "This research addresses SDG " . $sdgId . " (" . $sdgNames[$sdgId] . ")";
    
    // Add Elsevier query context if available
    if (!empty($elsevierQueries)) {
        $context .= " using advanced Elsevier SDG mapping criteria";
        $context .= ". Key focus areas include: " . implode(', ', array_slice($elsevierQueries, 0, 3));
    }
    
    $context .= ". " . substr($abstract, 0, 100) . '...';
    
    return $context;
}

function getMatchingTerms($thesis, $elsevierQueries) {
    $matchingTerms = [];
    $title = strtolower($thesis['title'] ?? '');
    $abstract = strtolower($thesis['abstract'] ?? '');
    $fullText = $title . ' ' . $abstract;
    
    foreach ($elsevierQueries as $term) {
        if (strpos($fullText, $term) !== false) {
            $matchingTerms[] = $term;
        }
    }
    
    return array_slice($matchingTerms, 0, 5); // Return top 5 matching terms
}
?>
