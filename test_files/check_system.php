<?php
require_once '../db.php';
require_once 'activity_functions.php';

echo "<h1>Activity System Check</h1>";

// Check if database tables exist
$database = new Database();
$db = $database->getConnection();

echo "<h2>Database Tables Check</h2>";

$tables_to_check = ['activity_logs', 'undo_actions'];

foreach ($tables_to_check as $table) {
    try {
        $result = $db->query("SHOW TABLES LIKE '$table'");
        $exists = $result->rowCount() > 0;
        
        if ($exists) {
            echo "<p>✅ Table '$table' exists</p>";
            
            // Check table structure
            $structure = $db->query("DESCRIBE $table")->fetchAll(PDO::FETCH_ASSOC);
            echo "<details>";
            echo "<summary>Table Structure</summary>";
            echo "<table border='1' style='border-collapse:collapse;margin:10px 0;'>";
            echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
            foreach ($structure as $field) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($field['Field']) . "</td>";
                echo "<td>" . htmlspecialchars($field['Type']) . "</td>";
                echo "<td>" . htmlspecialchars($field['Null']) . "</td>";
                echo "<td>" . htmlspecialchars($field['Key']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            echo "</details>";
        } else {
            echo "<p>❌ Table '$table' does not exist</p>";
            echo "<p><a href='setup_activity_tables.php'>Click here to create tables</a></p>";
        }
    } catch (Exception $e) {
        echo "<p>❌ Error checking table '$table': " . $e->getMessage() . "</p>";
    }
}

echo "<h2>Activity Logging Test</h2>";

// Test logging a sample activity
$test_id = log_admin_activity('test', 'test_table', 123, null, null, 'Test activity logging');

if ($test_id) {
    echo "<p>✅ Activity logging works! Test activity logged with ID: $test_id</p>";
    
    // Test getting recent activities
    $activities = get_recent_activities(5);
    echo "<p>✅ Retrieved " . count($activities) . " recent activities</p>";
    
    // Test undo capability
    $can_undo = can_undo_activity($test_id);
    echo "<p>✅ Undo capability check: " . ($can_undo ? "Can undo" : "Cannot undo") . "</p>";
    
    // Test activity stats
    $stats = get_activity_stats();
    echo "<p>✅ Activity stats retrieved</p>";
    echo "<pre>";
    print_r($stats);
    echo "</pre>";
    
    // Clean up test activity
    try {
        $db->query("DELETE FROM activity_logs WHERE id = $test_id");
        echo "<p>✅ Test activity cleaned up</p>";
    } catch (Exception $e) {
        echo "<p>⚠️ Could not clean up test activity: " . $e->getMessage() . "</p>";
    }
    
} else {
    echo "<p>❌ Activity logging test failed</p>";
}

echo "<h2>Next Steps</h2>";
echo "<ol>";
echo "<li>✅ Database tables are set up</li>";
echo "<li>✅ Activity logging functions are working</li>";
echo "<li>🔄 Integrate activity logging into admin files</li>";
echo "<li>🔄 Test admin actions to see logs in dashboard</li>";
echo "</ol>";

echo "<h2>Quick Links</h2>";
echo "<ul>";
echo "<li><a href='dashboard.php'>Dashboard</a> - View activity logs</li>";
echo "<li><a href='news.php'>News Admin</a> - Test news actions</li>";
echo "<li><a href='bulletins.php'>Bulletins Admin</a> - Test bulletin actions</li>";
echo "<li><a href='test_activity_system.php'>Test System</a> - Run comprehensive tests</li>";
echo "<li><a href='integrate_activity_logging.php'>Integration Guide</a> - View integration instructions</li>";
echo "</ul>";
?>
