<?php
/**
 * Example of how to integrate the enhanced activity logging system
 * into existing admin files
 */

// Include the activity helper at the top of your admin file
require_once 'activity_helper.php';

// EXAMPLE 1: Enhanced Delete Function
function delete_news_item($id) {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        // Get the news item before deletion for logging
        $stmt = $db->prepare("SELECT * FROM news WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $news_item = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($news_item) {
            // Delete the record
            $delete_stmt = $db->prepare("DELETE FROM news WHERE id = :id");
            $delete_stmt->bindParam(':id', $id);
            $delete_stmt->execute();
            
            // Log the deletion with full details
            log_delete('news', $news_item, "Deleted news: {$news_item['title']}");
            
            return ['success' => true, 'message' => 'News deleted successfully'];
        }
        
        return ['success' => false, 'message' => 'News item not found'];
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

// EXAMPLE 2: Enhanced Create/Update Function
function save_news_item($data, $id = null) {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        if ($id) {
            // Update existing news
            $old_data = get_old_record('news', $id);
            
            $sql = "UPDATE news SET title = :title, content = :content, author = :author, published_date = :published_date, image_url = :image_url WHERE id = :id";
            $stmt = $db->prepare($sql);
            
            $stmt->bindParam(':title', $data['title']);
            $stmt->bindParam(':content', $data['content']);
            $stmt->bindParam(':author', $data['author']);
            $stmt->bindParam(':published_date', $data['published_date']);
            $stmt->bindParam(':image_url', $data['image_url']);
            $stmt->bindParam(':id', $id);
            
            $stmt->execute();
            
            // Log the update
            log_update('news', $id, $old_data, $data, "Updated news: {$data['title']}");
            
            return ['success' => true, 'message' => 'News updated successfully', 'id' => $id];
            
        } else {
            // Create new news
            $sql = "INSERT INTO news (title, content, author, published_date, image_url) VALUES (:title, :content, :author, :published_date, :image_url)";
            $stmt = $db->prepare($sql);
            
            $stmt->bindParam(':title', $data['title']);
            $stmt->bindParam(':content', $data['content']);
            $stmt->bindParam(':author', $data['author']);
            $stmt->bindParam(':published_date', $data['published_date']);
            $stmt->bindParam(':image_url', $data['image_url']);
            
            $stmt->execute();
            $new_id = $db->lastInsertId();
            
            // Log the creation
            log_create('news', $new_id, "Created news: {$data['title']}");
            
            return ['success' => true, 'message' => 'News created successfully', 'id' => $new_id];
        }
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

// EXAMPLE 3: Status Change Function
function change_news_status($id, $new_status) {
    return update_status_with_logging('news', $id, $new_status, "Changed news status to $new_status");
}

// EXAMPLE 4: Batch Operations with Logging
function batch_delete_news($ids) {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $db->beginTransaction();
        
        foreach ($ids as $id) {
            $old_data = get_old_record('news', $id);
            
            $stmt = $db->prepare("DELETE FROM news WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            log_delete('news', $old_data, "Batch deleted news item");
        }
        
        $db->commit();
        
        return ['success' => true, 'message' => count($ids) . ' news items deleted successfully'];
        
    } catch (Exception $e) {
        $db->rollBack();
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

// EXAMPLE 5: How to integrate into existing form processing
function process_news_form() {
    $data = [
        'title' => $_POST['title'],
        'content' => $_POST['content'],
        'author' => $_POST['author'],
        'published_date' => $_POST['published_date'],
        'image_url' => $_POST['image_url'] ?? ''
    ];
    
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;
    
    // Use the helper function
    $result = process_form_with_logging('news', $data, $id, 'News form submission');
    
    if ($result['success']) {
        if ($result['action'] === 'created') {
            handle_success('News created successfully!', 'news.php');
        } else {
            handle_success('News updated successfully!', 'news.php');
        }
    } else {
        handle_error($result['message']);
    }
}

// EXAMPLE 6: Integration in existing admin files
/*
In your existing admin files, replace basic operations like this:

OLD CODE:
if ($action === 'delete' && $id) {
    $q = "DELETE FROM news WHERE id = :id";
    $s = $db->prepare($q);
    $s->bindParam(':id', $id, PDO::PARAM_INT);
    $s->execute();
    handle_success('News deleted successfully!', 'news.php');
}

NEW CODE:
if ($action === 'delete' && $id) {
    $result = delete_news_item($id);
    if ($result['success']) {
        handle_success($result['message'], 'news.php');
    } else {
        handle_error($result['message']);
    }
}

OLD CODE:
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic insert/update logic
    // ...
}

NEW CODE:
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    process_news_form();
}
*/

echo "<h1>Activity Logging Integration Examples</h1>";
echo "<p>This file shows how to integrate the enhanced activity logging system into existing admin files.</p>";
echo "<h2>Key Features:</h2>";
echo "<ul>";
echo "<li><strong>Automatic Undo:</strong> All actions are logged with undo capability</li>";
echo "<li><strong>Full Data Tracking:</strong> Old and new data are stored for complete restoration</li>";
echo "<li><strong>30-Day Undo Window:</strong> Actions can be undone within 30 days</li>";
echo "<li><strong>Admin Tracking:</strong> All actions are linked to the admin who performed them</li>";
echo "<li><strong>Smart Undo Logic:</strong> Different undo strategies for different action types</li>";
echo "</ul>";
echo "<h2>Integration Steps:</h2>";
echo "<ol>";
echo "<li>Add <code>require_once 'activity_helper.php';</code> to the top of your admin file</li>";
echo "<li>Replace basic CRUD operations with the enhanced functions</li>";
echo "<li>Use <code>process_form_with_logging()</code> for form submissions</li>";
echo "<li>Use <code>delete_record_with_logging()</code> for deletions</li>";
echo "<li>Use <code>update_status_with_logging()</code> for status changes</li>";
echo "</ol>";
?>
