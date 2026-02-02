<?php
// Database connection
$host = 'localhost';
$dbname = 'drd_website';
$username = 'root';
$password = 'tau-drd';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

// Get thesis ID from request
$thesisId = $_GET['thesis_id'] ?? '';

if (empty($thesisId)) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Thesis ID required']);
    exit;
}

// First, try to find a real DOI in the published table
$stmt = $pdo->prepare("SELECT id, title, doi FROM published WHERE id = ? AND doi IS NOT NULL AND doi != ''");
$stmt->execute([$thesisId]);
$published = $stmt->fetch(PDO::FETCH_ASSOC);

if ($published && !empty($published['doi'])) {
    // Return real DOI from published table
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'id' => $published['id'],
        'title' => $published['title'],
        'doi' => $published['doi'],
        'source' => 'published',
        'real_doi' => true
    ]);
    exit;
}

// If not found in published, fetch from faculty_research table
$stmt = $pdo->prepare("SELECT id, title, sdg_map, year_completed, abstract, researcher_s, project_lead, funding_agency, funds FROM faculty_research WHERE id = ?");
$stmt->execute([$thesisId]);
$faculty = $stmt->fetch(PDO::FETCH_ASSOC);

if ($faculty) {
    // Return faculty research data with a placeholder DOI
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'id' => $faculty['id'],
        'title' => $faculty['title'],
        'year_completed' => $faculty['year_completed'],
        'abstract' => $faculty['abstract'],
        'researcher_s' => $faculty['researcher_s'],
        'project_lead' => $faculty['project_lead'],
        'funding_agency' => $faculty['funding_agency'],
        'funds' => $faculty['funds'],
        'sdg_map' => $faculty['sdg_map'],
        'source' => 'faculty_research',
        'doi' => generatePlaceholderDOI($faculty, $thesisId),
        'real_doi' => false
    ]);
    exit;
}

// If not found anywhere
header('Content-Type: application/json');
echo json_encode(['error' => 'Thesis not found']);

function generatePlaceholderDOI($faculty, $thesisId) {
    // Generate a placeholder DOI that clearly indicates it's not real
    $year = $faculty['year_completed'] ?? date('Y');
    return "TAU-RESEARCH-{$year}-{$thesisId}";
}
?>
