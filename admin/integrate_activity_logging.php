<?php
/**
 * Quick script to integrate activity logging into existing admin files
 * This script will scan admin files and show what needs to be updated
 */

echo "<h1>Activity Logging Integration Helper</h1>";

// List of admin files to integrate
$admin_files = [
    'news.php' => [
        'delete' => [
            'old_line' => "log_activity('news_delete', \"Deleted news: {$row['title']}\");",
            'new_line' => "log_delete('news', $row, \"Deleted news: {$row['title']}\");"
        ],
        'post' => [
            'old_line' => "log_activity($post_action === 'add' ? 'news_add' : 'news_edit', ($post_action === 'add' ? 'Added' : 'Updated') . \" news: $title\");",
            'new_line' => "// Get the record data for logging\n            $record_id = ($post_action === 'add') ? $db->lastInsertId() : intval(\$_POST['id'] ?? 0);\n            $record_data = [\n                'title' => $title,\n                'content' => $content,\n                'excerpt' => $excerpt,\n                'image_url' => $image_url,\n                'author' => $author,\n                'published_date' => $published_date,\n                'status' => $status\n            ];\n            \n            // Use enhanced activity logging\n            if ($post_action === 'add') {\n                log_create('news', $record_id, \"Created news: $title\");\n            } else {\n                $old_data = get_old_record('news', $record_id);\n                log_update('news', $record_id, $old_data, $record_data, \"Updated news: $title\");\n            }"
        ]
    ],
    'bulletins.php' => [
        'delete' => [
            'old_line' => "log_activity('bulletins_delete', \"Deleted bulletin: {$row['title']}\");",
            'new_line' => "log_delete('bulletins', $row, \"Deleted bulletin: {$row['title']}\");"
        ],
        'post' => [
            'old_line' => "log_activity($post_action === 'add' ? 'bulletins_add' : 'bulletins_edit', ($post_action === 'add' ? 'Added' : 'Updated') . \" bulletin: $title\");",
            'new_line' => "// Get the record data for logging\n            $record_id = ($post_action === 'add') ? $db->lastInsertId() : intval(\$_POST['id'] ?? 0);\n            $record_data = [\n                'title' => $title,\n                'content' => $content,\n                'file_url' => $file_url,\n                'published_date' => $published_date,\n                'status' => $status\n            ];\n            \n            // Use enhanced activity logging\n            if ($post_action === 'add') {\n                log_create('bulletins', $record_id, \"Created bulletin: $title\");\n            } else {\n                $old_data = get_old_record('bulletins', $record_id);\n                log_update('bulletins', $record_id, $old_data, $record_data, \"Updated bulletin: $title\");\n            }"
        ]
    ]
];

echo "<h2>Integration Instructions</h2>";
echo "<p>For each admin file, replace the old logging calls with the new enhanced versions:</p>";

foreach ($admin_files as $file => $actions) {
    echo "<h3>$file</h3>";
    
    foreach ($actions as $action_type => $changes) {
        echo "<h4>$action_type Action</h4>";
        echo "<strong>Old:</strong><br><code>" . htmlspecialchars($changes['old_line']) . "</code><br><br>";
        echo "<strong>New:</strong><br><code>" . htmlspecialchars($changes['new_line']) . "</code><br><br>";
    }
    
    echo "<hr>";
}

echo "<h2>Required Changes</h2>";
echo "<ol>";
echo "<li>1. Add <code>require_once 'activity_helper.php';</code> to the top of each admin file</li>";
echo "<li>2. Replace old logging calls with the enhanced versions shown above</li>";
echo "<li>3. Test the activity logging by performing actions in the admin panel</li>";
echo "<li>Check the dashboard to see the activity logs with undo buttons</li>";
echo "</ol>";

echo "<h2>Files That Need Updates</h2>";
echo "<ul>";
foreach (array_keys($admin_files) as $file) {
    echo "<li><strong>$file</strong> - Add activity_helper.php include and update logging calls</li>";
}
echo "</ul>";

echo "<h2>Quick Test</h2>";
echo "<p>Visit <a href='test_activity_system.php'>test_activity_system.php</a> to test the activity logging system.</p>";
echo "<p>Visit <a href='dashboard.php'>dashboard.php</a> to see the enhanced activity section with undo buttons.</p>";
?>
