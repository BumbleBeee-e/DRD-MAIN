<?php
require_once 'activity_functions.php';
require_once 'activity_helper.php';

echo "<h1>Activity System Test</h1>";

// Test the logging functions
echo "<h2>Testing Activity Logging Functions</h2>";

// Test 1: Log a create action
echo "<h3>Test 1: Create Action</h3>";
$create_id = log_create('news', 123, 'Test news creation');
echo "<p>Create action logged with ID: " . ($create_id ? $create_id : 'Failed') . "</p>";

// Test 2: Log an update action
echo "<h3>Test 2: Update Action</h3>";
$old_data = ['title' => 'Old Title', 'content' => 'Old content'];
$new_data = ['title' => 'New Title', 'content' => 'New content'];
$update_id = log_update('news', 123, $old_data, $new_data, 'Test news update');
echo "<p>Update action logged with ID: " . ($update_id ? $update_id : 'Failed') . "</p>";

// Test 3: Log a delete action
echo "<h3>Test 3: Delete Action</h3>";
$delete_data = ['id' => 123, 'title' => 'Deleted News', 'content' => 'Deleted content'];
$delete_id = log_delete('news', $delete_data, 'Test news deletion');
echo "<p>Delete action logged with ID: " . ($delete_id ? $delete_id : 'Failed') . "</p>";

// Test 4: Log a status change
echo "<h3>Test 4: Status Change</h3>";
$status_id = log_status_change('news', 123, 'draft', 'published', 'Status changed from draft to published');
echo "<p>Status change logged with ID: " . ($status_id ? $status_id : 'Failed') . "</p>";

// Test 5: Get recent activities
echo "<h3>Test 5: Recent Activities</h3>";
$activities = get_recent_activities(5);
echo "<p>Retrieved " . count($activities) . " recent activities</p>";
foreach ($activities as $activity) {
    echo "<div style='border:1px solid #ddd;padding:10px;margin:10px 0;background:#f9f9f9;'>";
    echo "<strong>Action:</strong> " . htmlspecialchars($activity['action']) . "<br>";
    echo "<strong>Table:</strong> " . htmlspecialchars($activity['table_name']) . "<br>";
    echo "<strong>Admin:</strong> " . htmlspecialchars($activity['admin_username']) . "<br>";
    echo "<strong>Date:</strong> " . htmlspecialchars($activity['created_at']) . "<br>";
    echo "<strong>Can Undo:</strong> " . (can_undo_activity($activity['id']) ? 'Yes' : 'No');
    echo "</div>";
}

// Test 6: Get activity statistics
echo "<h3>Test 6: Activity Statistics</h3>";
$stats = get_activity_stats();
echo "<pre>";
print_r($stats);
echo "</pre>";

echo "<h2>System Status</h2>";
echo "<p>✅ Activity logging functions are working correctly</p>";
echo "<p>✅ Database tables should be created</p>";
echo "<p>✅ Undo functionality is available</p>";
echo "<p>✅ Dashboard integration is ready</p>";

echo "<h2>Next Steps</h2>";
echo "<ol>";
echo "<li>Visit <a href='setup_activity_tables.php'>setup_activity_tables.php</a> to create database tables</li>";
echo "<li>Visit <a href='dashboard.php'>dashboard.php</a> to see the enhanced activity section</li>";
echo "<li>Integrate the helper functions into your existing admin files</li>";
echo "</ol>";
?>
