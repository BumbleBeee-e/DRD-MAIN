<?php
require_once '../db.php';
require_once '../functions.php';

/**
 * Log an activity with undo capability
 */
function log_admin_activity($action, $table_name, $record_id = null, $old_data = null, $new_data = null, $details = '') {
    $database = new Database();
    $db = $database->getConnection();
    
    $current_admin = get_current_admin();
    $admin_id = $current_admin['id'];
    $admin_username = $current_admin['username'];
    
    // Set undo expiration to 30 days from now
    $undo_expires_at = date('Y-m-d H:i:s', strtotime('+30 days'));
    
    try {
        $sql = "INSERT INTO activity_logs (admin_id, admin_username, action, table_name, record_id, old_data, new_data, details, undo_expires_at) 
                VALUES (:admin_id, :admin_username, :action, :table_name, :record_id, :old_data, :new_data, :details, :undo_expires_at)";
        
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':admin_id', $admin_id);
        $stmt->bindParam(':admin_username', $admin_username);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':table_name', $table_name);
        $stmt->bindParam(':record_id', $record_id);
        $stmt->bindParam(':old_data', $old_data);
        $stmt->bindParam(':new_data', $new_data);
        $stmt->bindParam(':details', $details);
        $stmt->bindParam(':undo_expires_at', $undo_expires_at);
        
        $stmt->execute();
        return $db->lastInsertId();
        
    } catch (Exception $e) {
        error_log("Error logging activity: " . $e->getMessage());
        return false;
    }
}

/**
 * Get recent activities with undo capability
 */
function get_recent_activities($limit = 20) {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $sql = "SELECT al.*, ua.executed_at as undo_executed, ua.executed_by as undo_executed_by
                FROM activity_logs al
                LEFT JOIN undo_actions ua ON al.id = ua.activity_log_id
                ORDER BY al.created_at DESC 
                LIMIT :limit";
        
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (Exception $e) {
        error_log("Error getting recent activities: " . $e->getMessage());
        return [];
    }
}

/**
 * Check if an activity can be undone
 */
function can_undo_activity($activity_id) {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $sql = "SELECT undo_available, undo_expires_at, 
                (SELECT COUNT(*) FROM undo_actions WHERE activity_log_id = :id AND executed_at IS NOT NULL) as undo_count
                FROM activity_logs 
                WHERE id = :id";
        
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':id', $activity_id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$result) {
            return false;
        }
        
        // Check if undo is available and not expired
        if (!$result['undo_available'] || $result['undo_count'] > 0) {
            return false;
        }
        
        // Check if undo has expired
        if ($result['undo_expires_at'] && strtotime($result['undo_expires_at']) < time()) {
            return false;
        }
        
        return true;
        
    } catch (Exception $e) {
        error_log("Error checking undo capability: " . $e->getMessage());
        return false;
    }
}

/**
 * Execute undo action
 */
function execute_undo($activity_id) {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $db->beginTransaction();
        
        // Get the activity details
        $sql = "SELECT * FROM activity_logs WHERE id = :id FOR UPDATE";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':id', $activity_id);
        $stmt->execute();
        
        $activity = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$activity) {
            throw new Exception("Activity not found");
        }
        
        if (!can_undo_activity($activity_id)) {
            throw new Exception("This action cannot be undone");
        }
        
        // Execute the undo based on the action type
        $undo_result = execute_specific_undo($activity, $db);
        
        // Record the undo action
        $undo_sql = "INSERT INTO undo_actions (activity_log_id, admin_id, undo_action, undo_data, executed_at, executed_by) 
                     VALUES (:activity_log_id, :admin_id, :undo_action, :undo_data, NOW(), :executed_by)";
        
        $current_admin = get_current_admin();
        $undo_stmt = $db->prepare($undo_sql);
        $undo_stmt->bindParam(':activity_log_id', $activity_id);
        $undo_stmt->bindParam(':admin_id', $current_admin['id']);
        $undo_stmt->bindParam(':undo_action', $undo_result['action']);
        $undo_stmt->bindParam(':undo_data', $undo_result['data']);
        $undo_stmt->bindParam(':executed_by', $current_admin['id']);
        $undo_stmt->execute();
        
        // Mark the original activity as undone
        $update_sql = "UPDATE activity_logs SET undo_available = FALSE WHERE id = :id";
        $update_stmt = $db->prepare($update_sql);
        $update_stmt->bindParam(':id', $activity_id);
        $update_stmt->execute();
        
        $db->commit();
        
        return [
            'success' => true,
            'message' => $undo_result['message']
        ];
        
    } catch (Exception $e) {
        $db->rollBack();
        error_log("Error executing undo: " . $e->getMessage());
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

/**
 * Execute specific undo actions based on activity type
 */
function execute_specific_undo($activity, $db) {
    $table_name = $activity['table_name'];
    $action = $activity['action'];
    $record_id = $activity['record_id'];
    $old_data = json_decode($activity['old_data'], true);
    $new_data = json_decode($activity['new_data'], true);
    
    switch ($action) {
        case 'created':
            return undo_create($table_name, $record_id, $db);
            
        case 'updated':
            return undo_update($table_name, $record_id, $old_data, $db);
            
        case 'deleted':
            return undo_delete($table_name, $old_data, $db);
            
        case 'status_changed':
            return undo_status_change($table_name, $record_id, $old_data, $db);
            
        default:
            throw new Exception("Cannot undo action type: $action");
    }
}

/**
 * Undo create action (delete the created record)
 */
function undo_create($table_name, $record_id, $db) {
    $sql = "DELETE FROM $table_name WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':id', $record_id);
    $stmt->execute();
    
    return [
        'action' => 'deleted_created_record',
        'data' => json_encode(['table' => $table_name, 'id' => $record_id]),
        'message' => "Successfully deleted created record from $table_name"
    ];
}

/**
 * Undo update action (restore old data)
 */
function undo_update($table_name, $record_id, $old_data, $db) {
    if (!$old_data) {
        throw new Exception("No old data available for undo");
    }
    
    $set_clauses = [];
    $params = [':id' => $record_id];
    
    foreach ($old_data as $column => $value) {
        $set_clauses[] = "$column = :$column";
        $params[":$column"] = $value;
    }
    
    $sql = "UPDATE $table_name SET " . implode(', ', $set_clauses) . " WHERE id = :id";
    $stmt = $db->prepare($sql);
    
    foreach ($params as $param => $value) {
        $stmt->bindParam($param, $value);
    }
    
    $stmt->execute();
    
    return [
        'action' => 'restored_old_data',
        'data' => json_encode(['table' => $table_name, 'id' => $record_id, 'fields' => array_keys($old_data)]),
        'message' => "Successfully restored previous data in $table_name"
    ];
}

/**
 * Undo delete action (restore deleted record)
 */
function undo_delete($table_name, $old_data, $db) {
    if (!$old_data) {
        throw new Exception("No old data available for restore");
    }
    
    $columns = array_keys($old_data);
    $placeholders = [];
    $params = [];
    
    foreach ($columns as $column) {
        $placeholders[] = ":$column";
        $params[":$column"] = $old_data[$column];
    }
    
    $sql = "INSERT INTO $table_name (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
    $stmt = $db->prepare($sql);
    
    foreach ($params as $param => $value) {
        $stmt->bindParam($param, $value);
    }
    
    $stmt->execute();
    
    return [
        'action' => 'restored_deleted_record',
        'data' => json_encode(['table' => $table_name, 'fields' => $columns]),
        'message' => "Successfully restored deleted record to $table_name"
    ];
}

/**
 * Undo status change action
 */
function undo_status_change($table_name, $record_id, $old_data, $db) {
    if (!$old_data || !isset($old_data['status'])) {
        throw new Exception("No status data available for undo");
    }
    
    $sql = "UPDATE $table_name SET status = :status WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':status', $old_data['status']);
    $stmt->bindParam(':id', $record_id);
    $stmt->execute();
    
    return [
        'action' => 'restored_status',
        'data' => json_encode(['table' => $table_name, 'id' => $record_id, 'status' => $old_data['status']]),
        'message' => "Successfully restored status to '{$old_data['status']}' in $table_name"
    ];
}

/**
 * Get activity statistics
 */
function get_activity_stats() {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $sql = "SELECT 
                    COUNT(*) as total_activities,
                    COUNT(CASE WHEN undo_available = TRUE THEN 1 END) as undoable_activities,
                    COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 END) as this_week,
                    COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 1 DAY) THEN 1 END) as today
                FROM activity_logs";
        
        $stmt = $db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
        
    } catch (Exception $e) {
        error_log("Error getting activity stats: " . $e->getMessage());
        return [
            'total_activities' => 0,
            'undoable_activities' => 0,
            'this_week' => 0,
            'today' => 0
        ];
    }
}
?>
