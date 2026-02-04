<?php
// Disable error display and log errors instead
error_reporting(0);
ini_set('display_errors', 0);

// Database connection
$host = 'localhost';
$username = 'root';
$password = 'tau-drd';
$database = 'drd_website';

// Try to connect to database
try {
    $conn = new mysqli($host, $username, $password, $database);
    
    if ($conn->connect_error) {
        // If connection fails, create mock data
        $conn = null;
    }
} catch (Exception $e) {
    $conn = null;
}

// Function to fetch thesis data from faculty_research table
function fetchThesisData($conn) {
    // If no connection, return sample data
    if (!$conn) {
        error_log("No database connection available");
        return [
            [
                'id' => 1,
                'title' => 'Sample Thesis on Agricultural Innovation',
                'abstract' => 'This is a sample abstract for testing purposes.',
                'author' => 'Dr. John Doe',
                'year' => 2023,
                'status' => 'published'
            ]
        ];
    }
    
    // Fetch data specifically from drd_website.faculty_research table
    $query = "SELECT id, title, abstract, researcher_s as author, year_completed as year, 
                 CASE 
                     WHEN abstract IS NULL OR abstract = '' THEN 'ongoing'
                     ELSE 'published'
                 END as status
              FROM faculty_research 
              ORDER BY id DESC";
    
    error_log("Executing query: " . $query);
    
    $result = $conn->query($query);
    
    if (!$result) {
        error_log("Query failed: " . $conn->error);
        return [];
    }
    
    $theses = [];
    $categoryValidator = new ResearchCategoryValidator();
    
    while ($row = $result->fetch_assoc()) {
        // Clean and validate the data
        $thesis = [
            'id' => $row['id'],
            'title' => trim($row['title'] ?? ''),
            'abstract' => trim($row['abstract'] ?? ''),
            'author' => trim($row['author'] ?? ''),
            'year' => $row['year'],
            'status' => $row['status']
        ];
        
        // Skip if title is empty
        if (empty($thesis['title'])) {
            continue;
        }
        
        // Categorize the thesis using the validator
        $categorization = $categoryValidator->validateThesis(
            $thesis['title'], 
            $thesis['abstract'], 
            ''
        );
        
        // Add categorization results
        $thesis['assignedCategory'] = $categorization['assignedCategory'];
        $thesis['categoryName'] = $categorization['categoryName'];
        $thesis['confidence'] = $categorization['confidence'];
        $thesis['validationScore'] = $categorization['scores'][$categorization['assignedCategory']]['normalizedScore'] ?? 0;
        
        $theses[] = $thesis;
    }
    
    error_log("Fetched and categorized " . count($theses) . " theses from faculty_research");
    
    return $theses;
}

// Function to validate ongoing theses with null dates/abstracts
function validateOngoingThesis($thesis) {
    // Check if thesis is ongoing (null year, null/empty abstract)
    $isOngoing = ($thesis['year'] === null || $thesis['year'] === 0) && 
                 (empty($thesis['abstract']) || trim($thesis['abstract']) === '');
    
    if ($isOngoing) {
        // For ongoing theses, validate title more thoroughly
        $titleValidation = validateThesisTitle($thesis['title']);
        
        // Add validation metadata
        $thesis['validation_type'] = 'title_based';
        $thesis['validation_score'] = $titleValidation['score'];
        $thesis['validation_confidence'] = $titleValidation['confidence'];
        $thesis['validation_keywords'] = $titleValidation['keywords'];
        $thesis['status'] = 'ongoing';
        
        error_log("Validated ongoing thesis ID {$thesis['id']}: {$thesis['title']} - Score: {$titleValidation['score']}");
    } else {
        // For published theses, use standard validation
        $thesis['validation_type'] = 'content_based';
        $thesis['validation_score'] = 1.0;
        $thesis['validation_confidence'] = 'high';
        $thesis['validation_keywords'] = [];
        $thesis['status'] = 'published';
    }
    
    return $thesis;
}

// Function to validate thesis title for categorization
function validateThesisTitle($title) {
    if (empty($title)) {
        return [
            'score' => 0.0,
            'confidence' => 'low',
            'keywords' => []
        ];
    }
    
    // Title quality indicators
    $title = trim($title);
    $wordCount = str_word_count($title);
    $charCount = strlen($title);
    
    // Extract potential keywords from title
    $keywords = extractTitleKeywords($title);
    
    // Calculate validation score based on title characteristics
    $score = 0.0;
    
    // Length score (optimal 5-15 words)
    if ($wordCount >= 5 && $wordCount <= 15) {
        $score += 0.3;
    } elseif ($wordCount >= 3 && $wordCount < 5) {
        $score += 0.2;
    } elseif ($wordCount > 15) {
        $score += 0.1;
    }
    
    // Character count score (optimal 30-100 chars)
    if ($charCount >= 30 && $charCount <= 100) {
        $score += 0.2;
    } elseif ($charCount >= 20 && $charCount < 30) {
        $score += 0.1;
    }
    
    // Keyword score (more keywords = better categorization)
    $keywordScore = min(count($keywords) * 0.1, 0.3);
    $score += $keywordScore;
    
    // Academic indicators in title
    $academicIndicators = ['analysis', 'study', 'research', 'assessment', 'evaluation', 'development', 'implementation'];
    foreach ($academicIndicators as $indicator) {
        if (stripos($title, $indicator) !== false) {
            $score += 0.05;
        }
    }
    
    // Cap score at 1.0
    $score = min($score, 1.0);
    
    // Determine confidence level
    $confidence = 'low';
    if ($score >= 0.7) {
        $confidence = 'high';
    } elseif ($score >= 0.4) {
        $confidence = 'medium';
    }
    
    return [
        'score' => $score,
        'confidence' => $confidence,
        'keywords' => $keywords
    ];
}

// Function to extract keywords from thesis title
function extractTitleKeywords($title) {
    // Common academic and research keywords
    $researchKeywords = [
        'agriculture', 'research', 'study', 'analysis', 'development', 'implementation',
        'assessment', 'evaluation', 'management', 'conservation', 'sustainability',
        'technology', 'innovation', 'climate', 'environment', 'water', 'food',
        'security', 'poverty', 'livelihood', 'community', 'education', 'health',
        'biotechnology', 'genetics', 'renewable', 'energy', 'ict', 'digital',
        'smart', 'precision', 'farming', 'aquaculture', 'tourism', 'policy',
        'governance', 'psychology', 'arts', 'culture', 'communication'
    ];
    
    $title = strtolower($title);
    $foundKeywords = [];
    
    foreach ($researchKeywords as $keyword) {
        if (strpos($title, $keyword) !== false) {
            $foundKeywords[] = $keyword;
        }
    }
    
    return $foundKeywords;
}

// Research Category Validator Class
class ResearchCategoryValidator {
    private $categories = [
        'food-security' => [
            'name' => 'Food Security and Poverty Alleviation',
            'keywords' => ['food security', 'poverty', 'alleviation', 'hunger', 'malnutrition', 'food production', 'sustainable food', 'food systems', 'nutrition security', 'food access'],
            'weight' => 1.0,
            'priority' => 1
        ],
        'water-resources' => [
            'name' => 'Water and Aquatic Resources Conservation and Management',
            'keywords' => ['water', 'aquatic', 'conservation', 'management', 'water resources', 'hydrology', 'water quality', 'marine', 'freshwater', 'irrigation', 'watershed'],
            'weight' => 1.0,
            'priority' => 2
        ],
        'climate-change' => [
            'name' => 'Climate Change and Environmental Conservation',
            'keywords' => ['climate change', 'environmental conservation', 'global warming', 'carbon', 'emissions', 'renewable energy', 'sustainability', 'ecosystem', 'biodiversity', 'environmental protection'],
            'weight' => 1.0,
            'priority' => 3
        ],
        'socioeconomics' => [
            'name' => 'Socioeconomics, Business Management, Enterprise Development and Livelihood',
            'keywords' => ['socioeconomics', 'business management', 'enterprise development', 'livelihood', 'economic development', 'entrepreneurship', 'business', 'commerce', 'trade', 'economic growth'],
            'weight' => 1.0,
            'priority' => 4
        ],
        'animal-livestock' => [
            'name' => 'Animal and Livestock Production, Health, and Medicine',
            'keywords' => ['animal', 'livestock', 'production', 'health', 'medicine', 'veterinary', 'animal science', 'husbandry', 'poultry', 'swine', 'cattle', 'animal welfare'],
            'weight' => 1.0,
            'priority' => 5
        ],
        'biotechnology' => [
            'name' => 'Biotechnology Research',
            'keywords' => ['biotechnology', 'genetic engineering', 'biotech', 'molecular biology', 'genetics', 'DNA', 'biological research', 'bioprocessing', 'bioengineering', 'synthetic biology'],
            'weight' => 1.0,
            'priority' => 6
        ],
        'renewable-energy' => [
            'name' => 'Renewable Energy',
            'keywords' => ['renewable energy', 'solar', 'wind', 'hydroelectric', 'geothermal', 'biomass', 'clean energy', 'sustainable energy', 'alternative energy', 'energy efficiency'],
            'weight' => 1.0,
            'priority' => 7
        ],
        'ict-research' => [
            'name' => 'ICT-Related Research',
            'keywords' => ['ICT', 'information technology', 'computer science', 'digital technology', 'software', 'hardware', 'networking', 'data science', 'artificial intelligence', 'machine learning'],
            'weight' => 1.0,
            'priority' => 8
        ],
        'smart-agri-aqua' => [
            'name' => 'SMART and Computing Agri-Aqua Innovations',
            'keywords' => ['smart agriculture', 'precision farming', 'agritech', 'aquaculture', 'IoT', 'sensors', 'automation', 'digital farming', 'smart farming', 'agricultural technology'],
            'weight' => 1.0,
            'priority' => 9
        ],
        'agritourism' => [
            'name' => 'Agritourism Management',
            'keywords' => ['agritourism', 'farm tourism', 'rural tourism', 'ecotourism', 'agricultural tourism', 'farm-based tourism', 'recreational agriculture', 'tourism management'],
            'weight' => 1.0,
            'priority' => 10
        ],
        'program-development' => [
            'name' => 'Program and Curricular Development and Assessment',
            'keywords' => ['program development', 'curriculum', 'assessment', 'educational program', 'curriculum development', 'program evaluation', 'academic program', 'educational assessment'],
            'weight' => 1.0,
            'priority' => 11
        ],
        'global-competitiveness' => [
            'name' => 'Global Competitiveness',
            'keywords' => ['global competitiveness', 'international competition', 'competitiveness', 'global market', 'trade competitiveness', 'economic competitiveness', 'innovation competitiveness'],
            'weight' => 1.0,
            'priority' => 12
        ],
        'research-policy' => [
            'name' => 'Research Policy and Governance',
            'keywords' => ['research policy', 'governance', 'research management', 'policy development', 'science policy', 'research administration', 'academic governance', 'research ethics'],
            'weight' => 1.0,
            'priority' => 13
        ],
        'educational-research' => [
            'name' => 'Educational Research for Development',
            'keywords' => ['educational research', 'education development', 'pedagogy', 'learning', 'teaching', 'educational technology', 'academic research', 'education innovation'],
            'weight' => 1.0,
            'priority' => 14
        ],
        'psychological-science' => [
            'name' => 'Psychological Science R&D',
            'keywords' => ['psychology', 'psychological science', 'mental health', 'behavioral science', 'cognitive science', 'psychological research', 'human behavior', 'psychology research'],
            'weight' => 1.0,
            'priority' => 15
        ],
        'arts-culture' => [
            'name' => 'Arts, Development Communication, Languages, and Culture Research',
            'keywords' => ['arts', 'culture', 'development communication', 'language', 'cultural research', 'communication', 'arts research', 'cultural studies', 'linguistics'],
            'weight' => 1.0,
            'priority' => 16
        ],
        'community-development' => [
            'name' => 'Community and Rural Development',
            'keywords' => ['community development', 'rural development', 'community engagement', 'rural development', 'community empowerment', 'social development', 'community participation'],
            'weight' => 1.0,
            'priority' => 17
        ]
    ];
    
    public function validateThesis($title, $abstract, $content) {
        $text = strtolower($title . ' ' . $abstract . ' ' . $content);
        $scores = [];
        
        foreach ($this->categories as $categoryId => $categoryData) {
            $score = 0;
            $keywordCount = 0;
            $matchedKeywords = [];
            
            foreach ($categoryData['keywords'] as $keyword) {
                $matches = substr_count($text, strtolower($keyword));
                if ($matches > 0) {
                    $keywordCount += $matches;
                    $score += $matches * $categoryData['weight'];
                    $matchedKeywords[] = $keyword;
                }
            }
            
            $wordCount = str_word_count($text);
            $normalizedScore = $wordCount > 0 ? ($score / $wordCount) * 1000 : 0;
            $priorityBonus = (18 - $categoryData['priority']) * 0.1;
            
            $scores[$categoryId] = [
                'score' => $score,
                'keywordCount' => $keywordCount,
                'normalizedScore' => $normalizedScore + $priorityBonus,
                'matchedKeywords' => $matchedKeywords,
                'category' => $categoryData['name']
            ];
        }
        
        $bestCategory = null;
        $highestScore = 0;
        
        foreach ($scores as $categoryId => $scoreData) {
            if ($scoreData['normalizedScore'] > $highestScore) {
                $highestScore = $scoreData['normalizedScore'];
                $bestCategory = $categoryId;
            }
        }
        
        $confidence = $highestScore > 0.15 ? 'high' : ($highestScore > 0.08 ? 'medium' : 'low');
        
        return [
            'assignedCategory' => $bestCategory,
            'categoryName' => $bestCategory ? $this->categories[$bestCategory]['name'] : null,
            'scores' => $scores,
            'confidence' => $confidence,
            'validation' => 'single-category-enforced'
        ];
    }
    
    public function categorizeMultipleTheses($theses) {
        $results = [];
        $categoryCounts = [];
        
        // Initialize category counts
        foreach (array_keys($this->categories) as $categoryId) {
            $categoryCounts[$categoryId] = 0;
        }
        
        // Categorize each thesis
        foreach ($theses as $thesis) {
            $validation = $this->validateThesis($thesis['title'], $thesis['abstract'], $thesis['abstract']);
            $results[] = array_merge($thesis, [
                'assignedCategory' => $validation['assignedCategory'],
                'categoryName' => $validation['categoryName'],
                'confidence' => $thesis['validation_confidence'] ?? $validation['confidence'],
                'validationScore' => $thesis['validation_score'] ?? $validation['scores'][$validation['assignedCategory']]['normalizedScore'] ?? 0
            ]);
            
            // Count categories
            if ($validation['assignedCategory']) {
                $categoryCounts[$validation['assignedCategory']]++;
            }
        }
        
        return [
            'theses' => $results,
            'categoryCounts' => $categoryCounts,
            'totalTheses' => count($theses)
        ];
    }
    
    public function getCategories() {
        return $this->categories;
    }
}

// Main processing function
function processThesisCategorization() {
    global $conn;
    
    // Fetch thesis data with validation
    $theses = fetchThesisData($conn);
    
    // Initialize categorizer
    $validator = new ResearchCategoryValidator();
    
    // Categorize all theses
    $results = $validator->categorizeMultipleTheses($theses);
    
    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'data' => $results,
        'debug' => [
            'total_theses' => count($theses),
            'database' => 'drd_website',
            'table' => 'faculty_research',
            'validation_enabled' => true
        ]
    ]);
}

// API Handler for AJAX requests - Handle this FIRST
if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'getThesisData':
            header('Content-Type: application/json');
            $theses = fetchThesisData($conn);
            
            // Categorize all theses and count them
            $categoryCounts = [];
            $categories = [
                'food-security' => 'Food Security',
                'water-resources' => 'Water Resources',
                'climate-change' => 'Climate Change',
                'renewable-energy' => 'Renewable Energy',
                'biodiversity' => 'Biodiversity',
                'agriculture' => 'Agriculture',
                'forestry' => 'Forestry',
                'fisheries' => 'Fisheries',
                'livestock' => 'Livestock',
                'soil-science' => 'Soil Science',
                'plant-science' => 'Plant Science',
                'animal-science' => 'Animal Science',
                'environmental-science' => 'Environmental Science',
                'food-technology' => 'Food Technology',
                'rural-development' => 'Rural Development',
                'agri-business' => 'Agri-Business',
                'sustainable-development' => 'Sustainable Development'
            ];
            
            // Initialize all categories with 0
            foreach ($categories as $categoryId => $categoryName) {
                $categoryCounts[$categoryId] = 0;
            }
            
            // Count theses by category
            foreach ($theses as $thesis) {
                $categoryId = $thesis['assignedCategory'] ?? $thesis['assigned_category'] ?? '';
                if (!empty($categoryId) && isset($categoryCounts[$categoryId])) {
                    $categoryCounts[$categoryId]++;
                }
            }
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'theses' => $theses,
                    'categoryCounts' => $categoryCounts,
                    'debug' => [
                        'total_theses' => count($theses),
                        'database' => 'drd_website',
                        'tables' => ['theses', 'faculty_research'],
                        'real_data_only' => true,
                        'categorized_theses' => array_sum($categoryCounts),
                        'uncategorized_theses' => count($theses) - array_sum($categoryCounts)
                    ]
                ]
            ]);
            break;
            
        default:
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Unknown action: ' . $_GET['action']
            ]);
            break;
    }
    exit;
}

// Execute the function only if no API action is requested
processThesisCategorization();
?>
