<?php
// Test the AJAX endpoint directly
$ch = curl_init('http://localhost/drd/ajax_thesis_doi.php?thesis_id=6');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, false);
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Status: " . $http_code . PHP_EOL;
echo "Response: " . $response . PHP_EOL;
?>
