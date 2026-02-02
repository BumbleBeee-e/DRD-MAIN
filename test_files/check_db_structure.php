<?php
// Check database structure and sample data
try {
    $pdo = new PDO('mysql:host=localhost;dbname=drd_website', 'root', 'tau-drd');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>faculty_research Table Structure:</h2>";
    $stmt = $pdo->query('DESCRIBE faculty_research');
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    foreach ($columns as $col) {
        echo "<tr><td>{$col['Field']}</td><td>{$col['Type']}</td><td>{$col['Null']}</td><td>{$col['Key']}</td></tr>";
    }
    echo "</table>";
    
    echo "<h2>Sample Data (first 5 records):</h2>";
    $stmt = $pdo->query('SELECT id, title, researcher_s, year_completed, project_lead, funding_agency FROM faculty_research LIMIT 5');
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Title</th><th>Researcher</th><th>Year Completed</th><th>Project Lead</th><th>Funding Agency</th></tr>";
    foreach ($data as $row) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>" . htmlspecialchars(substr($row['title'], 0, 50)) . "...</td>";
        echo "<td>" . htmlspecialchars($row['researcher_s']) . "</td>";
        echo "<td>{$row['year_completed']}</td>";
        echo "<td>" . htmlspecialchars($row['project_lead']) . "</td>";
        echo "<td>" . htmlspecialchars($row['funding_agency']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h2>SDG Map Analysis:</h2>";
    $stmt = $pdo->query('SELECT id, sdg_map FROM faculty_research WHERE sdg_map IS NOT NULL AND sdg_map != "" LIMIT 5');
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>SDG Map</th></tr>";
    foreach ($data as $row) {
        echo "<tr><td>{$row['id']}</td><td>" . htmlspecialchars($row['sdg_map']) . "</td></tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
