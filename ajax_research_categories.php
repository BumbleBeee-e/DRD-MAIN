<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
require_once __DIR__ . '/db.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    if (!$pdo) {
        throw new Exception("Database connection failed");
    }
} catch(Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage(), 'success' => false]);
    exit;
}

// Fetch research data for the 5 specific categories with proper segregation
function fetchResearchCategories($pdo) {
    // Get all research data from faculty_research table
    $stmt = $pdo->prepare("
        SELECT 
            id,
            title,
            researcher_s,
            project_lead,
            funding_agency,
            year_completed,
            abstract,
            sdg_map,
            funds,
            created_by_id
        FROM faculty_research 
        WHERE title IS NOT NULL 
        AND title != ''
        ORDER BY year_completed DESC, id DESC
    ");
    
    $stmt->execute();
    $researches = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Initialize categories with proper segregation
    $categories = [
        'pedagogical' => ['count' => 0, 'theses' => [], 'keywords' => []],
        'agriculture' => ['count' => 0, 'theses' => [], 'keywords' => []],
        'biodiversity' => ['count' => 0, 'theses' => [], 'keywords' => []],
        'education' => ['count' => 0, 'theses' => [], 'keywords' => []],
        'institutional' => ['count' => 0, 'theses' => [], 'keywords' => []]
    ];
    
    // Categorize each research with detailed analysis
    foreach ($researches as $research) {
        $category = categorizeResearchDetailed($research);
        
        if (isset($categories[$category])) {
            $categories[$category]['count']++;
            $categories[$category]['theses'][] = $research;
            
            // Extract keywords for analysis
            $keywords = extractKeywords($research);
            $categories[$category]['keywords'] = array_merge(
                $categories[$category]['keywords'], 
                $keywords
            );
        }
    }
    
    // Remove duplicate keywords and limit to top keywords
    foreach ($categories as $key => $category) {
        $categories[$key]['keywords'] = array_slice(
            array_unique($category['keywords']), 
            0, 
            10
        );
    }
    
    // Calculate percentages
    $totalTheses = count($researches);
    foreach ($categories as $key => $category) {
        $categories[$key]['percentage'] = $totalTheses > 0 ? 
            round(($category['count'] / $totalTheses) * 100, 1) : 0;
        
        // Add overpopulation indicator
        $categories[$key]['isOverpopulated'] = $categories[$key]['percentage'] >= 80;
        $categories[$key]['isHigh'] = $categories[$key]['percentage'] >= 60 && $categories[$key]['percentage'] < 80;
        $categories[$key]['isLow'] = $categories[$key]['percentage'] < 20;
    }
    
    // Find most active category
    $mostActiveCategory = '';
    $maxCount = 0;
    foreach ($categories as $key => $category) {
        if ($category['count'] > $maxCount) {
            $maxCount = $category['count'];
            $mostActiveCategory = getCategoryDisplayName($key);
        }
    }
    
    return [
        'success' => true,
        'categories' => $categories,
        'summary' => [
            'totalTheses' => $totalTheses,
            'categories' => $categories,
            'mostActiveCategory' => $mostActiveCategory,
            'uncategorized' => 0 // All should be categorized now
        ],
        'debug' => [
            'total_retrieved' => count($researches),
            'categories_found' => count(array_filter($categories, function($cat) { return $cat['count'] > 0; })),
            'database_source' => 'MySQL Workbench - faculty_research table'
        ]
    ];
}

function categorizeResearchDetailed($research) {
    $title = strtolower($research['title'] ?? '');
    $abstract = strtolower($research['abstract'] ?? '');
    $funding = strtolower($research['funding_agency'] ?? '');
    $sdgMap = strtolower($research['sdg_map'] ?? '');
    $fullText = $title . ' ' . $abstract . ' ' . $funding . ' ' . $sdgMap;
    
    // Enhanced categorization with priority scoring
    $scores = [
        'pedagogical' => 0,
        'agriculture' => 0,
        'biodiversity' => 0,
        'education' => 0,
        'institutional' => 0
    ];
    
    // Pedagogical Innovation and Teacher Development - Enhanced keywords
    $pedagogicalKeywords = [
        'teacher', 'teaching', 'pedagogical', 'instruction', 'curriculum', 
        'learning', 'education', 'student', 'academic', 'knowledge', 
        'competence', 'assessment', 'evaluation', 'classroom', 'educational',
        'instructional', 'pedagogy', 'training', 'skill', 'competency',
        'pre-service', 'in-service', 'professional development', 'faculty',
        'teachers', 'elementary', 'mathematical', 'content knowledge'
    ];
    
    // Smart Agriculture and Sustainable Crop Production - Enhanced keywords
    $agricultureKeywords = [
        'agriculture', 'agricultural', 'crop', 'crops', 'farm', 'farming',
        'sustainable', 'production', 'harvest', 'yield', 'soil', 'irrigation',
        'pesticide', 'fertilizer', 'plant', 'livestock', 'animal', 'poultry',
        'swine', 'carabao', 'rice', 'corn', 'vegetable', 'fruit', 'organic',
        'smart agriculture', 'precision farming', 'agri-technology', 'sitao',
        'pole sitao', 'vigna', 'poultry production', 'sheep', 'goat',
        'genetics', 'multiple', 'wet and dry', 'awd', 'rice production',
        'regenerative agriculture', 'conservation', 'biochar', 'wastes',
        'biodegradable', 'automatic', 'sustainable'
    ];
    
    // Biodiversity and Ecosystem Conservation - Enhanced keywords
    $biodiversityKeywords = [
        'biodiversity', 'ecosystem', 'conservation', 'environment', 'environmental',
        'species', 'wildlife', 'habitat', 'forest', 'marine', 'aquatic',
        'natural', 'preservation', 'protection', 'ecological', 'nature',
        'climate', 'climate change', 'sustainability', 'green', 'renewable',
        'pollution', 'waste management', 'recycling', 'carbon capture'
    ];
    
    // Inclusive Education and Community Awareness - Enhanced keywords
    $educationKeywords = [
        'inclusive', 'inclusion', 'community', 'awareness', 'social',
        'disability', 'special', 'accessibility', 'equity', 'diversity',
        'outreach', 'engagement', 'participation', 'public', 'stakeholder',
        'community-based', 'participatory', 'empowerment', 'advocacy',
        'gender', 'women', 'youth', 'elderly', 'indigenous', 'entrepreneurs',
        'women entrepreneurs', 'training needs', 'assessment'
    ];
    
    // Institutional Development and Resource Mapping - Enhanced keywords
    $institutionalKeywords = [
        'institutional', 'institution', 'resource', 'resources', 'mapping',
        'development', 'infrastructure', 'facility', 'capacity', 'building',
        'equipment', 'technology', 'system', 'framework', 'policy',
        'governance', 'management', 'administration', 'organizational',
        'strategic', 'planning', 'implementation', 'monitoring', 'evaluation',
        'design', 'optimization', 'automatic', 'sustainable'
    ];
    
    // Calculate scores for each category
    $allKeywords = [
        'pedagogical' => $pedagogicalKeywords,
        'agriculture' => $agricultureKeywords,
        'biodiversity' => $biodiversityKeywords,
        'education' => $educationKeywords,
        'institutional' => $institutionalKeywords
    ];
    
    foreach ($allKeywords as $category => $keywords) {
        foreach ($keywords as $keyword) {
            if (strpos($title, $keyword) !== false) {
                $scores[$category] += 3; // Title has highest weight
            }
            if (strpos($abstract, $keyword) !== false) {
                $scores[$category] += 2; // Abstract has medium weight
            }
            if (strpos($funding, $keyword) !== false || strpos($sdgMap, $keyword) !== false) {
                $scores[$category] += 1; // Other fields have lower weight
            }
        }
    }
    
    // Return category with highest score
    arsort($scores);
    $highestScore = reset($scores);
    $bestCategory = key($scores);
    
    // If highest score is 0, try to categorize based on SDG mapping
    if ($highestScore === 0) {
        if (strpos($sdgMap, '4') !== false) return 'pedagogical'; // Quality Education
        if (strpos($sdgMap, '2') !== false) return 'agriculture'; // Zero Hunger
        if (strpos($sdgMap, '15') !== false || strpos($sdgMap, '14') !== false) return 'biodiversity'; // Life on Land/Life Below Water
        if (strpos($sdgMap, '10') !== false || strpos($sdgMap, '5') !== false) return 'education'; // Reduced Inequalities/Gender Equality
        if (strpos($sdgMap, '16') !== false || strpos($sdgMap, '17') !== false) return 'institutional'; // Peace/Partnerships
    }
    
    return $bestCategory;
}

function extractKeywords($research) {
    $title = strtolower($research['title'] ?? '');
    $abstract = strtolower($research['abstract'] ?? '');
    $fullText = $title . ' ' . $abstract;
    
    // Common academic and research keywords to extract
    $commonKeywords = [
        'study', 'research', 'analysis', 'assessment', 'evaluation',
        'development', 'implementation', 'management', 'system',
        'framework', 'model', 'approach', 'method', 'technique',
        'strategy', 'program', 'project', 'initiative', 'intervention'
    ];
    
    $foundKeywords = [];
    foreach ($commonKeywords as $keyword) {
        if (strpos($fullText, $keyword) !== false) {
            $foundKeywords[] = $keyword;
        }
    }
    
    return $foundKeywords;
}

function getCategoryDisplayName($category) {
    $names = [
        'pedagogical' => 'Pedagogical Innovation',
        'agriculture' => 'Smart Agriculture',
        'biodiversity' => 'Biodiversity Conservation',
        'education' => 'Inclusive Education',
        'institutional' => 'Institutional Development'
    ];
    
    return $names[$category] ?? 'Unknown Category';
}

// Main execution
try {
    $categoryData = fetchResearchCategories($pdo);
    header('Content-Type: application/json');
    echo json_encode($categoryData);
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'error' => 'Error fetching research categories: ' . $e->getMessage(),
        'success' => false
    ]);
}
?>
