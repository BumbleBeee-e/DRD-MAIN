<?php
require_once '../db.php';
require_once '../functions.php';
require_once 'activity_helper.php';

require_admin_login();

$database = new Database();
$db = $database->getConnection();

$page_title = 'Bulletins';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

// Delete (GET)
if ($action === 'delete' && $id) {
    $q = "SELECT * FROM bulletins WHERE id = :id";
    $s = $db->prepare($q);
    $s->bindParam(':id', $id, PDO::PARAM_INT);
    $s->execute();
    $row = $s->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $q = "DELETE FROM bulletins WHERE id = :id";
        $s = $db->prepare($q);
        $s->bindParam(':id', $id, PDO::PARAM_INT);
        $s->execute();
        
        // Use enhanced activity logging
        log_delete('bulletins', $row, "Deleted bulletin: {$row['title']}");
        
        handle_success('Bulletin deleted successfully!', 'bulletins.php');
    }

    handle_error('Bulletin item not found', 'bulletins.php');
}

// Add/Edit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_action = $_POST['action'] ?? 'list';

    if ($post_action === 'add' || $post_action === 'edit') {
        $title = sanitize_input($_POST['title'] ?? '');
        $content = $_POST['content'] ?? '';
        $published_date = sanitize_input($_POST['published_date'] ?? '');
        $status = sanitize_input($_POST['status'] ?? 'published');
        $file_url = sanitize_input($_POST['file_url'] ?? '');

        if (isset($_FILES['file_upload']) && $_FILES['file_upload']['error'] === UPLOAD_ERR_OK) {
            $upload_result = upload_file($_FILES['file_upload'], '../uploads/', ['pdf', 'jpg', 'jpeg', 'png', 'gif']);
            if ($upload_result['success']) {
                $file_url = $upload_result['filename'];
            } else {
                handle_error('File upload failed: ' . $upload_result['message'], 'bulletins.php?action=' . $post_action);
            }
        }

        if (empty($title) || empty(trim($content))) {
            handle_error('Title and content are required fields', 'bulletins.php?action=' . $post_action);
        }

        if ($post_action === 'add') {
            $q = "INSERT INTO bulletins (title, content, file_url, published_date, status)
                  VALUES (:title, :content, :file_url, :published_date, :status)";
            $s = $db->prepare($q);
        } else {
            $bid = intval($_POST['id'] ?? 0);
            $q = "UPDATE bulletins SET title = :title, content = :content, file_url = :file_url,
                  published_date = :published_date, status = :status
                  WHERE id = :id";
            $s = $db->prepare($q);
            $s->bindParam(':id', $bid, PDO::PARAM_INT);
        }

        $s->bindParam(':title', $title);
        $s->bindParam(':content', $content);
        $s->bindParam(':file_url', $file_url);
        $s->bindParam(':published_date', $published_date);
        $s->bindParam(':status', $status);

        if ($s->execute()) {
            // Get the record data for logging
            $record_id = ($post_action === 'add') ? $db->lastInsertId() : intval($_POST['id'] ?? 0);
            $record_data = [
                'title' => $title,
                'content' => $content,
                'file_url' => $file_url,
                'published_date' => $published_date,
                'status' => $status
            ];
            
            // Use enhanced activity logging
            if ($post_action === 'add') {
                log_create('bulletins', $record_id, "Created bulletin: $title");
            } else {
                $old_data = get_old_record('bulletins', $record_id);
                log_update('bulletins', $record_id, $old_data, $record_data, "Updated bulletin: $title");
            }
            
            handle_success('Bulletin saved successfully!', 'bulletins.php');
        }

        handle_error('Failed to save bulletin', 'bulletins.php?action=' . $post_action);
    }
}

// Load for edit
$item = null;
if ($action === 'edit' && $id) {
    $q = "SELECT * FROM bulletins WHERE id = :id";
    $s = $db->prepare($q);
    $s->bindParam(':id', $id, PDO::PARAM_INT);
    $s->execute();
    $item = $s->fetch(PDO::FETCH_ASSOC);
    if (!$item) {
        handle_error('Bulletin not found', 'bulletins.php');
    }
}

// List
$q = "SELECT * FROM bulletins ORDER BY published_date DESC, id DESC";
$s = $db->prepare($q);
$s->execute();
$list = $s->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<style>
    body {
        background-image: url('../uploads/WEB-BG/BG1.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        background-repeat: no-repeat;
    }
    .form-container {
        background: rgba(255, 255, 255, 0.95);
    }
    .agro-bio-header {
        background: linear-gradient(135deg, #0f7a2a, #0b3b18);
        color: white;
        padding: 40px;
        margin: -20px -20px 40px -20px;
        border-radius: 0 0 20px 20px;
    }
    .agro-bio-header h1 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
    }
    .agro-bio-header p {
        margin: 10px 0 0;
        opacity: 0.9;
    }
    .stats-overview {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }
    .stat-item {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .stat-number {
        font-size: 24px;
        font-weight: 700;
        color: #90EE90;
    }
    .stat-label {
        font-size: 14px;
        opacity: 0.9;
        margin-top: 5px;
    }
</style>

<div class="agro-bio-header">
    <h1>Announcements Management</h1>
    <p>Manage announcements, bulletins, and important notices for the DRD community</p>
    
    <div class="stats-overview">
        <div class="stat-item">
            <div class="stat-number"><?php echo count($list); ?></div>
            <div class="stat-label">Total Announcements</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count(array_filter($list, fn($b) => ($b['status'] ?? '') === 'active')); ?></div>
            <div class="stat-label">Active</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count(array_filter($list, fn($b) => strtotime($b['published_date'] ?? '') > strtotime('-30 days'))); ?></div>
            <div class="stat-label">This Month</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Communication</div>
        </div>
    </div>
</div>

<?php if ($action === 'add' || $action === 'edit'): ?>
    <div class="page-header">
        <h1 class="page-title"><?php echo $action === 'add' ? 'Add' : 'Edit'; ?> Bulletin</h1>
        <a href="bulletins.php" class="btn btn-secondary">← Back to List</a>
    </div>

    <?php echo display_messages(); ?>

    <div class="form-container">
        <form method="POST" action="bulletins.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo $action; ?>">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?php echo intval($item['id']); ?>">
            <?php endif; ?>

            <div class="form-group">
                <label class="form-label" for="title">Title *</label>
                <input class="form-control" type="text" id="title" name="title" required value="<?php echo htmlspecialchars($item['title'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="content">Content *</label>
                <textarea class="form-control" id="content" name="content" required><?php echo htmlspecialchars($item['content'] ?? ''); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="published_date">Published Date</label>
                    <input class="form-control" type="date" id="published_date" name="published_date" value="<?php echo htmlspecialchars($item['published_date'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="published" <?php echo (($item['status'] ?? 'published') === 'published') ? 'selected' : ''; ?>>Published</option>
                        <option value="draft" <?php echo (($item['status'] ?? '') === 'draft') ? 'selected' : ''; ?>>Draft</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="file_url">File URL (optional)</label>
                <input class="form-control" type="text" id="file_url" name="file_url" value="<?php echo htmlspecialchars($item['file_url'] ?? ''); ?>">
                <div style="color:#666;font-size:12px;margin-top:6px;">If you upload a file below, it will override this field.</div>
            </div>

            <div class="form-group">
                <label class="form-label" for="file_upload">Or Upload File (PDF/Image)</label>
                <input class="form-control" type="file" id="file_upload" name="file_upload" accept="application/pdf,image/*">
            </div>

            <div class="form-group">
                <button type="submit" class="btn"><?php echo $action === 'add' ? 'Add' : 'Update'; ?> Bulletin</button>
                <a href="bulletins.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="page-header">
        <h1 class="page-title">Bulletins</h1>
        <a href="bulletins.php?action=add" class="btn">Add Bulletin</a>
    </div>

    <?php echo display_messages(); ?>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Published</th>
                    <th>Status</th>
                    <th>File</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($list)): ?>
                    <?php foreach ($list as $b): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($b['title']); ?></strong>
                                <div style="color:#666;font-size:13px;margin-top:6px;">
                                    <?php echo htmlspecialchars(truncate_text(strip_tags($b['content']), 90)); ?>
                                </div>
                            </td>
                            <td><?php echo !empty($b['published_date']) ? htmlspecialchars($b['published_date']) : '-'; ?></td>
                            <td><span class="status-badge status-<?php echo htmlspecialchars($b['status']); ?>"><?php echo htmlspecialchars(ucfirst($b['status'])); ?></span></td>
                            <td><?php echo !empty($b['file_url']) ? 'Yes' : 'No'; ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn" href="bulletins.php?action=edit&id=<?php echo intval($b['id']); ?>">Edit</a>
                                    <a class="btn btn-danger" href="bulletins.php?action=delete&id=<?php echo intval($b['id']); ?>" onclick="return confirm('Delete this bulletin?');">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center;padding:28px;">No bulletins found. <a href="bulletins.php?action=add">Add your first bulletin</a>.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
