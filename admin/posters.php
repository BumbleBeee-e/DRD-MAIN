<?php
require_once '../db.php';
require_once '../functions.php';

require_admin_login();

$database = new Database();
$db = $database->getConnection();

$page_title = 'Posters';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

// Delete (GET)
if ($action === 'delete' && $id) {
    $q = "SELECT title FROM posters WHERE id = :id";
    $s = $db->prepare($q);
    $s->bindParam(':id', $id, PDO::PARAM_INT);
    $s->execute();
    $row = $s->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $q = "DELETE FROM posters WHERE id = :id";
        $s = $db->prepare($q);
        $s->bindParam(':id', $id, PDO::PARAM_INT);
        $s->execute();
        log_activity('posters_delete', "Deleted poster: {$row['title']}");
        handle_success('Poster deleted successfully!', 'posters.php');
    }

    handle_error('Poster not found', 'posters.php');
}

// Add/Edit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_action = $_POST['action'] ?? 'list';

    if ($post_action === 'add' || $post_action === 'edit') {
        $title = sanitize_input($_POST['title'] ?? '');
        $description = sanitize_input($_POST['description'] ?? '');
        $image_url = sanitize_input($_POST['image_url'] ?? '');
        $event_date = sanitize_input($_POST['event_date'] ?? '');
        $status = sanitize_input($_POST['status'] ?? 'active');
        $sort_order = intval($_POST['sort_order'] ?? 0);

        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $upload_result = upload_file($_FILES['image_file'], '../images/', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
            if ($upload_result['success']) {
                $image_url = 'images/' . $upload_result['filename'];
            } else {
                handle_error('Image upload failed: ' . $upload_result['message'], 'posters.php?action=' . $post_action);
            }
        }

        if (empty($title) || empty($image_url)) {
            handle_error('Title and image are required fields', 'posters.php?action=' . $post_action);
        }

        if ($post_action === 'add') {
            $q = "INSERT INTO posters (title, description, image_url, event_date, status, sort_order)
                  VALUES (:title, :description, :image_url, :event_date, :status, :sort_order)";
            $s = $db->prepare($q);
        } else {
            $pid = intval($_POST['id'] ?? 0);
            $q = "UPDATE posters SET title = :title, description = :description, image_url = :image_url,
                  event_date = :event_date, status = :status, sort_order = :sort_order
                  WHERE id = :id";
            $s = $db->prepare($q);
            $s->bindParam(':id', $pid, PDO::PARAM_INT);
        }

        $s->bindParam(':title', $title);
        $s->bindParam(':description', $description);
        $s->bindParam(':image_url', $image_url);
        $s->bindParam(':event_date', $event_date);
        $s->bindParam(':status', $status);
        $s->bindParam(':sort_order', $sort_order, PDO::PARAM_INT);

        if ($s->execute()) {
            log_activity($post_action === 'add' ? 'posters_add' : 'posters_edit', ($post_action === 'add' ? 'Added' : 'Updated') . " poster: $title");
            handle_success('Poster saved successfully!', 'posters.php');
        }

        handle_error('Failed to save poster', 'posters.php?action=' . $post_action);
    }
}

// Load for edit
$item = null;
if ($action === 'edit' && $id) {
    $q = "SELECT * FROM posters WHERE id = :id";
    $s = $db->prepare($q);
    $s->bindParam(':id', $id, PDO::PARAM_INT);
    $s->execute();
    $item = $s->fetch(PDO::FETCH_ASSOC);
    if (!$item) {
        handle_error('Poster not found', 'posters.php');
    }
}

// List
$q = "SELECT * FROM posters ORDER BY event_date DESC, sort_order ASC, id DESC";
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
    <h1>Posters Management</h1>
    <p>Manage research posters, event materials, and academic presentation resources</p>
    
    <div class="stats-overview">
        <div class="stat-item">
            <div class="stat-number"><?php echo count($list); ?></div>
            <div class="stat-label">Total Posters</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count(array_filter($list, fn($p) => !empty($p['event_date']))); ?></div>
            <div class="stat-label">Event Scheduled</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count(array_filter($list, fn($p) => strtotime($p['event_date'] ?? '') > strtotime('-6 months'))); ?></div>
            <div class="stat-label">Recent</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Visual Impact</div>
        </div>
    </div>
</div>

<?php if ($action === 'add' || $action === 'edit'): ?>
    <div class="page-header">
        <h1 class="page-title"><?php echo $action === 'add' ? 'Add' : 'Edit'; ?> Poster</h1>
        <a href="posters.php" class="btn btn-secondary">← Back to List</a>
    </div>

    <?php echo display_messages(); ?>

    <div class="form-container">
        <form method="POST" action="posters.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo $action; ?>">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?php echo intval($item['id']); ?>">
            <?php endif; ?>

            <div class="form-group">
                <label class="form-label" for="title">Title *</label>
                <input class="form-control" type="text" id="title" name="title" required value="<?php echo htmlspecialchars($item['title'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Description</label>
                <textarea class="form-control" id="description" name="description"><?php echo htmlspecialchars($item['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="event_date">Event Date</label>
                    <input class="form-control" type="date" id="event_date" name="event_date" value="<?php echo htmlspecialchars($item['event_date'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="sort_order">Sort Order</label>
                    <input class="form-control" type="number" id="sort_order" name="sort_order" value="<?php echo htmlspecialchars($item['sort_order'] ?? 0); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="active" <?php echo (($item['status'] ?? 'active') === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo (($item['status'] ?? '') === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="image_url">Image URL *</label>
                    <input class="form-control" type="text" id="image_url" name="image_url" required value="<?php echo htmlspecialchars($item['image_url'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="image_file">Or Upload Image</label>
                <input class="form-control" type="file" id="image_file" name="image_file" accept="image/*">
            </div>

            <div class="form-group">
                <button type="submit" class="btn"><?php echo $action === 'add' ? 'Add' : 'Update'; ?> Poster</button>
                <a href="posters.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="page-header">
        <h1 class="page-title">Posters</h1>
        <a href="posters.php?action=add" class="btn">Add Poster</a>
    </div>

    <?php echo display_messages(); ?>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Event Date</th>
                    <th>Status</th>
                    <th>Sort</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($list)): ?>
                    <?php foreach ($list as $p): ?>
                        <tr>
                            <td>
                                <?php if (!empty($p['image_url'])): ?>
                                    <img class="image-preview" src="<?php echo asset_url($p['image_url']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>">
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($p['title']); ?></strong>
                                <?php if (!empty($p['description'])): ?>
                                    <div style="color:#666;font-size:13px;margin-top:6px;">
                                        <?php echo htmlspecialchars(truncate_text($p['description'], 90)); ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo !empty($p['event_date']) ? htmlspecialchars($p['event_date']) : '-'; ?></td>
                            <td><span class="status-badge status-<?php echo htmlspecialchars($p['status']); ?>"><?php echo htmlspecialchars(ucfirst($p['status'])); ?></span></td>
                            <td><?php echo intval($p['sort_order']); ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn" href="posters.php?action=edit&id=<?php echo intval($p['id']); ?>">Edit</a>
                                    <a class="btn btn-danger" href="posters.php?action=delete&id=<?php echo intval($p['id']); ?>" onclick="return confirm('Delete this poster?');">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;padding:28px;">No posters found. <a href="posters.php?action=add">Add your first poster</a>.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php';
