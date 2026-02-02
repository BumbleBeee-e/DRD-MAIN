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

// Check if export request
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    exportAgendaDataCSV($pdo);
    exit;
}

// Fetch research agenda data from faculty_research table
function fetchAgendaData($pdo) {
    // Get research categories based on funding agency and research focus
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
            funds
        FROM faculty_research 
        WHERE title IS NOT NULL 
        AND title != ''
        ORDER BY year_completed DESC, id DESC
    ");
    
    $stmt->execute();
    $researches = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Categorize research projects
    $categories = [];
    $categoryCounts = [];
    
    foreach ($researches as $research) {
        $category = categorizeResearch($research);
        
        if (!isset($categories[$category])) {
            $categories[$category] = [];
        }
        
        $categories[$category][] = $research;
    }
    
    // Calculate statistics
    $totalProjects = count($researches);
    $activeCategories = count($categories);
    $categoryNames = array_keys($categories);
    $categoryCounts = array_map('count', $categories);
    
    // Find most and least populated categories
    $mostPopulated = '';
    $mostPopulatedCount = 0;
    $leastPopulated = '';
    $leastPopulatedCount = PHP_INT_MAX;
    
    foreach ($categories as $category => $projects) {
        $count = count($projects);
        if ($count > $mostPopulatedCount) {
            $mostPopulated = $category;
            $mostPopulatedCount = $count;
        }
        if ($count < $leastPopulatedCount) {
            $leastPopulated = $category;
            $leastPopulatedCount = $count;
        }
    }
    
    // Calculate category coverage (percentage of categories with projects)
    $totalPossibleCategories = 15; // Define total possible research categories
    $categoryCoverage = round(($activeCategories / $totalPossibleCategories) * 100, 1);
    
    // Calculate distribution balance (how evenly distributed the projects are)
    $distributionBalance = calculateDistributionBalance($categoryCounts);
    
    return [
        'success' => true,
        'totalProjects' => $totalProjects,
        'activeCategories' => $activeCategories,
        'categories' => $categoryNames,
        'categoryCounts' => $categoryCounts,
        'mostPopulated' => $mostPopulated,
        'mostPopulatedCount' => $mostPopulatedCount,
        'leastPopulated' => $leastPopulated,
        'leastPopulatedCount' => $leastPopulatedCount,
        'categoryCoverage' => $categoryCoverage,
        'distributionBalance' => $distributionBalance,
        'researchDetails' => $categories
    ];
}

function categorizeResearch($research) {
    $title = strtolower($research['title'] ?? '');
    $abstract = strtolower($research['abstract'] ?? '');
    $funding = strtolower($research['funding_agency'] ?? '');
    $fullText = $title . ' ' . $abstract . ' ' . $funding;
    
    // Agriculture related
    if (strpos($fullText, 'agricultur') !== false || 
        strpos($fullText, 'farm') !== false || 
        strpos($fullText, 'crop') !== false ||
        strpos($fullText, 'livestock') !== false ||
        strpos($fullText, 'animal') !== false ||
        strpos($fullText, 'plant') !== false ||
        strpos($fullText, 'soil') !== false) {
        return 'Agriculture';
    }
    
    // Education related
    if (strpos($fullText, 'education') !== false || 
        strpos($fullText, 'teaching') !== false ||
        strpos($fullText, 'learning') !== false ||
        strpos($fullText, 'student') !== false ||
        strpos($fullText, 'curriculum') !== false ||
        strpos($fullText, 'pedagogy') !== false) {
        return 'Education';
    }
    
    // Engineering related
    if (strpos($fullText, 'engineering') !== false || 
        strpos($fullText, 'technology') !== false ||
        strpos($fullText, 'technical') !== false ||
        strpos($fullText, 'mechanical') !== false ||
        strpos($fullText, 'electrical') !== false ||
        strpos($fullText, 'civil') !== false) {
        return 'Engineering';
    }
    
    // Health related
    if (strpos($fullText, 'health') !== false || 
        strpos($fullText, 'medical') !== false ||
        strpos($fullText, 'disease') !== false ||
        strpos($fullText, 'treatment') !== false ||
        strpos($fullText, 'clinical') !== false ||
        strpos($fullText, 'pharmaceutical') !== false) {
        return 'Health';
    }
    
    // Environment related
    if (strpos($fullText, 'environment') !== false || 
        strpos($fullText, 'climate') !== false ||
        strpos($fullText, 'sustainability') !== false ||
        strpos($fullText, 'conservation') !== false ||
        strpos($fullText, 'biodiversity') !== false ||
        strpos($fullText, 'ecosystem') !== false) {
        return 'Environment';
    }
    
    // Technology related
    if (strpos($fullText, 'computer') !== false || 
        strpos($fullText, 'software') !== false ||
        strpos($fullText, 'digital') !== false ||
        strpos($fullText, 'information') !== false ||
        strpos($fullText, 'data') !== false ||
        strpos($fullText, 'artificial intelligence') !== false) {
        return 'Technology';
    }
    
    // Social Sciences
    if (strpos($fullText, 'social') !== false || 
        strpos($fullText, 'community') !== false ||
        strpos($fullText, 'society') !== false ||
        strpos($fullText, 'policy') !== false ||
        strpos($fullText, 'development') !== false ||
        strpos($fullText, 'economics') !== false) {
        return 'Social Sciences';
    }
    
    // Business related
    if (strpos($fullText, 'business') !== false || 
        strpos($fullText, 'management') !== false ||
        strpos($fullText, 'entrepreneurship') !== false ||
        strpos($fullText, 'marketing') !== false ||
        strpos($fullText, 'finance') !== false ||
        strpos($fullText, 'commerce') !== false) {
        return 'Business';
    }
    
    // Natural Sciences
    if (strpos($fullText, 'biology') !== false || 
        strpos($fullText, 'chemistry') !== false ||
        strpos($fullText, 'physics') !== false ||
        strpos($fullText, 'mathematics') !== false ||
        strpos($fullText, 'science') !== false ||
        strpos($fullText, 'research') !== false) {
        return 'Natural Sciences';
    }
    
    // Computer Science
    if (strpos($fullText, 'algorithm') !== false || 
        strpos($fullText, 'programming') !== false ||
        strpos($fullText, 'software') !== false ||
        strpos($fullText, 'database') !== false ||
        strpos($fullText, 'network') !== false ||
        strpos($fullText, 'cyber') !== false) {
        return 'Computer Science';
    }
    
    // Public Health
    if (strpos($fullText, 'public health') !== false || 
        strpos($fullText, 'epidemiology') !== false ||
        strpos($fullText, 'vaccination') !== false ||
        strpos($fullText, 'nutrition') !== false ||
        strpos($fullText, 'sanitation') !== false ||
        strpos($fullText, 'hygiene') !== false) {
        return 'Public Health';
    }
    
    // Default category
    return 'Research';
}

function calculateDistributionBalance($counts) {
    if (empty($counts)) {
        return 0;
    }
    
    $total = array_sum($counts);
    $average = $total / count($counts);
    
    // Calculate variance from average
    $variance = 0;
    foreach ($counts as $count) {
        $variance += pow(($count - $average), 2);
    }
    $variance /= count($counts);
    $standardDeviation = sqrt($variance);
    
    // Calculate balance as percentage (lower deviation = higher balance)
    $maxPossibleDeviation = $average;
    $balance = max(0, 100 - (($standardDeviation / $maxPossibleDeviation) * 100));
    
    return round($balance, 1);
}

function exportAgendaDataCSV($pdo) {
    $data = fetchAgendaData($pdo);
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="research_agenda_data.csv"');
    
    $output = fopen('php://output', 'w');
    
    // CSV header
    fputcsv($output, [
        'Category',
        'Project Count',
        'Percentage',
        'Total Projects: ' . $data['totalProjects'],
        'Active Categories: ' . $data['activeCategories'],
        'Category Coverage: ' . $data['categoryCoverage'] . '%',
        'Distribution Balance: ' . $data['distributionBalance'] . '%'
    ]);
    
    // Category data
    foreach ($data['categories'] as $index => $category) {
        $count = $data['categoryCounts'][$index];
        $percentage = $data['totalProjects'] > 0 ? round(($count / $data['totalProjects']) * 100, 1) : 0;
        
        fputcsv($output, [$category, $count, $percentage . '%']);
    }
    
    fclose($output);
}

// Main execution
try {
    $agendaData = fetchAgendaData($pdo);
    header('Content-Type: application/json');
    echo json_encode($agendaData);
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'error' => 'Error fetching agenda data: ' . $e->getMessage(),
        'success' => false
    ]);
}
?>
