<?php
// Disable error display to prevent HTML output
ini_set('display_errors', 0);
error_reporting(0);

header('Content-Type: application/json');

// Get accomplishment ID from URL parameter
$accomplishmentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($accomplishmentId <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid accomplishment ID'
    ]);
    exit;
}

try {
    // Direct database connection
    $pdo = new PDO('mysql:host=localhost;dbname=drd_website', 'root', 'tau-drd');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Fetch accomplishment details from database
    $stmt = $pdo->prepare("SELECT * FROM accomplishments WHERE id = ?");
    $stmt->execute([$accomplishmentId]);
    $accomplishment = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($accomplishment) {
        echo json_encode([
            'success' => true,
            'accomplishment' => $accomplishment
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Accomplishment not found'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: Unable to connect to database'
    ]);
}
?>
