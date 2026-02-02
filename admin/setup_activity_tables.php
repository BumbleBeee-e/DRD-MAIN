<?php
require_once '../db.php';

// Create activity logs and undo tables
$database = new Database();
$db = $database->getConnection();

// Create activity_logs table if it doesn't exist
$sql1 = "CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    admin_username VARCHAR(100) NOT NULL,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(100) NOT NULL,
    record_id INT,
    old_data TEXT,
    new_data TEXT,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    undo_available BOOLEAN DEFAULT TRUE,
    undo_expires_at TIMESTAMP NULL,
    INDEX (admin_id),
    INDEX (created_at),
    INDEX (action),
    INDEX (table_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

// Create undo_actions table for storing undo information
$sql2 = "CREATE TABLE IF NOT EXISTS undo_actions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    activity_log_id INT NOT NULL,
    admin_id INT NOT NULL,
    undo_action VARCHAR(100) NOT NULL,
    undo_data TEXT NOT NULL,
    executed_at TIMESTAMP NULL DEFAULT NULL,
    executed_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (activity_log_id) REFERENCES activity_logs(id) ON DELETE CASCADE,
    INDEX (activity_log_id),
    INDEX (executed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

try {
    $db->exec($sql1);
    echo "✓ Activity logs table created successfully<br>";
    
    $db->exec($sql2);
    echo "✓ Undo actions table created successfully<br>";
    
    // Check if columns exist and add them if needed
    $columns_to_add = [
        'ALTER TABLE activity_logs ADD COLUMN IF NOT EXISTS undo_available BOOLEAN DEFAULT TRUE',
        'ALTER TABLE activity_logs ADD COLUMN IF NOT EXISTS undo_expires_at TIMESTAMP NULL'
    ];
    
    foreach ($columns_to_add as $sql) {
        try {
            $db->exec($sql);
        } catch (Exception $e) {
            // Column might already exist, continue
        }
    }
    
    echo "✓ Database setup completed successfully<br>";
    
} catch (Exception $e) {
    echo "Error creating tables: " . $e->getMessage() . "<br>";
}
?>
