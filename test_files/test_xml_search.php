<?php
// Test the XML search engine
error_reporting(0);
ini_set('display_errors', 0);

require_once 'xml_search_engine.php';

// Test with a simple query
$engine = new XMLSearchEngine();
$result = $engine->search('agriculture', 5);

// Set JSON header
header('Content-Type: application/json; charset=utf-8');

// Output clean JSON
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
