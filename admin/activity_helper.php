<?php
/**
 * Helper functions to integrate activity logging into existing admin files
 * Include this file in admin pages to enable automatic activity logging
 */

require_once 'activity_functions.php';

/**
 * Log create action
 */
function log_create($table_name, $record_id, $details = '') {
    return log_admin_activity('created', $table_name, $record_id, null, null, $details);
}

/**
 * Log update action with old and new data
 */
function log_update($table_name, $record_id, $old_data, $new_data, $details = '') {
    return log_admin_activity('updated', $table_name, $record_id, 
        json_encode($old_data), 
        json_encode($new_data), 
        $details
    );
}

/**
 * Log delete action
 */
function log_delete($table_name, $old_data, $details = '') {
    return log_admin_activity('deleted', $table_name, null, 
        json_encode($old_data), 
        null, 
        $details
    );
}

/**
 * Log status change
 */
function log_status_change($table_name, $record_id, $old_status, $new_status, $details = '') {
    return log_admin_activity('status_changed', $table_name, $record_id, 
        json_encode(['status' => $old_status]), 
        json_encode(['status' => $new_status]), 
        $details
    );
}

/**
 * Get old record data before update
 */
function get_old_record($table_name, $record_id) {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $sql = "SELECT * FROM $table_name WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':id', $record_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
        
    } catch (Exception $e) {
        error_log("Error getting old record: " . $e->getMessage());
        return null;
    }
}

/**
 * Enhanced form processing with activity logging
 */
function process_form_with_logging($table_name, $data, $record_id = null, $custom_details = '') {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        if ($record_id) {
            // Update existing record
            $old_data = get_old_record($table_name, $record_id);
            
            // Build update query
            $set_clauses = [];
            $params = [':id' => $record_id];
            
            foreach ($data as $column => $value) {
                $set_clauses[] = "$column = :$column";
                $params[":$column"] = $value;
            }
            
            $sql = "UPDATE $table_name SET " . implode(', ', $set_clauses) . " WHERE id = :id";
            $stmt = $db->prepare($sql);
            
            foreach ($params as $param => $value) {
                $stmt->bindParam($param, $value);
            }
            
            $stmt->execute();
            
            // Log the update
            log_update($table_name, $record_id, $old_data, $data, $custom_details);
            
            return ['success' => true, 'action' => 'updated', 'id' => $record_id];
            
        } else {
            // Insert new record
            $columns = array_keys($data);
            $placeholders = [];
            $params = [];
            
            foreach ($data as $column => $value) {
                $placeholders[] = ":$column";
                $params[":$column"] = $value;
            }
            
            $sql = "INSERT INTO $table_name (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
            $stmt = $db->prepare($sql);
            
            foreach ($params as $param => $value) {
                $stmt->bindParam($param, $value);
            }
            
            $stmt->execute();
            $new_id = $db->lastInsertId();
            
            // Log the creation
            log_create($table_name, $new_id, $custom_details);
            
            return ['success' => true, 'action' => 'created', 'id' => $new_id];
        }
        
    } catch (Exception $e) {
        error_log("Error processing form: " . $e->getMessage());
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

/**
 * Delete record with logging
 */
function delete_record_with_logging($table_name, $record_id, $custom_details = '') {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        // Get old data before deletion
        $old_data = get_old_record($table_name, $record_id);
        
        // Delete the record
        $sql = "DELETE FROM $table_name WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':id', $record_id);
        $stmt->execute();
        
        // Log the deletion
        log_delete($table_name, $old_data, $custom_details);
        
        return ['success' => true, 'message' => 'Record deleted successfully'];
        
    } catch (Exception $e) {
        error_log("Error deleting record: " . $e->getMessage());
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

/**
 * Update status with logging
 */
function update_status_with_logging($table_name, $record_id, $new_status, $custom_details = '') {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        // Get old status
        $old_data = get_old_record($table_name, $record_id);
        $old_status = $old_data['status'] ?? null;
        
        // Update status
        $sql = "UPDATE $table_name SET status = :status WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':status', $new_status);
        $stmt->bindParam(':id', $record_id);
        $stmt->execute();
        
        // Log the status change
        log_status_change($table_name, $record_id, $old_status, $new_status, $custom_details);
        
        return ['success' => true, 'message' => 'Status updated successfully'];
        
    } catch (Exception $e) {
        error_log("Error updating status: " . $e->getMessage());
        return ['success' => false, 'message' => $e->getMessage()];
    }
}
?>
