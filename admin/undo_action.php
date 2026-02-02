<?php
require_once 'activity_functions.php';
require_once '../db.php';

// Require admin login
require_admin_login();

// Set content type to JSON
header('Content-Type: application/json');

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['activity_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request'
    ]);
    exit;
}

$activity_id = intval($input['activity_id']);

// Execute undo
$result = execute_undo($activity_id);

echo json_encode($result);
?>
