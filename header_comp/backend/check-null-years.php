<?php
$conn = new mysqli('localhost', 'root', 'tau-drd', 'drd_website');
$result = $conn->query('SELECT COUNT(*) as total FROM faculty_research WHERE year_completed IS NULL OR year_completed = 0');
echo 'Records with NULL/0 year: ' . $result->fetch_assoc()['total'] . "\n";
?>
