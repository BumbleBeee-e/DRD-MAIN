<?php
require_once '../db.php';
require_once '../functions.php';

require_admin_login();

$database = new Database();
$db = $database->getConnection();

$page_title = 'Milestones';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

// Delete (GET)
if ($action === 'delete' && $id) {
    $q = "SELECT title FROM milestones WHERE id = :id";
    $s = $db->prepare($q);
    $s->bindParam(':id', $id, PDO::PARAM_INT);
    $s->execute();
    $row = $s->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $q = "DELETE FROM milestones WHERE id = :id";
        $s = $db->prepare($q);
        $s->bindParam(':id', $id, PDO::PARAM_INT);
        $s->execute();
        log_activity('milestones_delete', "Deleted milestone: {$row['title']}");
        handle_success('Milestone deleted successfully!', 'milestones.php');
    }

    handle_error('Milestone not found', 'milestones.php');
}

// Add/Edit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_action = $_POST['action'] ?? 'list';

    if ($post_action === 'add' || $post_action === 'edit') {
        $title = sanitize_input($_POST['title'] ?? '');
        $description = sanitize_input($_POST['description'] ?? '');
        $date_achieved = sanitize_input($_POST['date_achieved'] ?? '');
        $icon_class = sanitize_input($_POST['icon_class'] ?? '');
        $sort_order = intval($_POST['sort_order'] ?? 0);
        $status = sanitize_input($_POST['status'] ?? 'active');

        if (empty($title) || empty($description)) {
            handle_error('Title and description are required fields', 'milestones.php?action=' . $post_action);
        }

        if ($post_action === 'add') {
            $q = "INSERT INTO milestones (title, description, date_achieved, icon_class, sort_order, status)
                  VALUES (:title, :description, :date_achieved, :icon_class, :sort_order, :status)";
            $s = $db->prepare($q);
        } else {
            $mid = intval($_POST['id'] ?? 0);
            $q = "UPDATE milestones SET title = :title, description = :description, date_achieved = :date_achieved,
                  icon_class = :icon_class, sort_order = :sort_order, status = :status
                  WHERE id = :id";
            $s = $db->prepare($q);
            $s->bindParam(':id', $mid, PDO::PARAM_INT);
        }

        $s->bindParam(':title', $title);
        $s->bindParam(':description', $description);
        $s->bindParam(':date_achieved', $date_achieved);
        $s->bindParam(':icon_class', $icon_class);
        $s->bindParam(':sort_order', $sort_order, PDO::PARAM_INT);
        $s->bindParam(':status', $status);

        if ($s->execute()) {
            log_activity($post_action === 'add' ? 'milestones_add' : 'milestones_edit', ($post_action === 'add' ? 'Added' : 'Updated') . " milestone: $title");
            handle_success('Milestone saved successfully!', 'milestones.php');
        }

        handle_error('Failed to save milestone', 'milestones.php?action=' . $post_action);
    }
}

// Load for edit
$item = null;
if ($action === 'edit' && $id) {
    $q = "SELECT * FROM milestones WHERE id = :id";
    $s = $db->prepare($q);
    $s->bindParam(':id', $id, PDO::PARAM_INT);
    $s->execute();
    $item = $s->fetch(PDO::FETCH_ASSOC);
    if (!$item) {
        handle_error('Milestone not found', 'milestones.php');
    }
}

// List
$q = "SELECT * FROM milestones ORDER BY date_achieved DESC, sort_order ASC, id DESC";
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
    <h1>Milestones Management</h1>
    <p>Manage research achievements, project milestones, and institutional accomplishments</p>
    
    <div class="stats-overview">
        <div class="stat-item">
            <div class="stat-number"><?php echo count($list); ?></div>
            <div class="stat-label">Total Milestones</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count(array_filter($list, fn($m) => !empty($m['date_achieved']))); ?></div>
            <div class="stat-label">Completed</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count(array_filter($list, fn($m) => strtotime($m['date_achieved'] ?? '') > strtotime('-1 year'))); ?></div>
            <div class="stat-label">This Year</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Success Rate</div>
        </div>
    </div>
</div>

<?php if ($action === 'add' || $action === 'edit'): ?>
    <div class="page-header">
        <h1 class="page-title"><?php echo $action === 'add' ? 'Add' : 'Edit'; ?> Milestone</h1>
        <a href="milestones.php" class="btn btn-secondary">← Back to List</a>
    </div>

    <?php echo display_messages(); ?>

    <div class="form-container">
        <form method="POST" action="milestones.php">
            <input type="hidden" name="action" value="<?php echo $action; ?>">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?php echo intval($item['id']); ?>">
            <?php endif; ?>

            <div class="form-group">
                <label class="form-label" for="title">Title *</label>
                <input class="form-control" type="text" id="title" name="title" required value="<?php echo htmlspecialchars($item['title'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Description *</label>
                <textarea class="form-control" id="description" name="description" required><?php echo htmlspecialchars($item['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="date_achieved">Date Achieved</label>
                    <input class="form-control" type="date" id="date_achieved" name="date_achieved" value="<?php echo htmlspecialchars($item['date_achieved'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="sort_order">Sort Order</label>
                    <input class="form-control" type="number" id="sort_order" name="sort_order" value="<?php echo htmlspecialchars($item['sort_order'] ?? 0); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="icon_class">Icon Class (optional)</label>
                    <input class="form-control" type="text" id="icon_class" name="icon_class" value="<?php echo htmlspecialchars($item['icon_class'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="active" <?php echo (($item['status'] ?? 'active') === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo (($item['status'] ?? '') === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn"><?php echo $action === 'add' ? 'Add' : 'Update'; ?> Milestone</button>
                <a href="milestones.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="page-header">
        <h1 class="page-title">Milestones</h1>
        <a href="milestones.php?action=add" class="btn">Add Milestone</a>
    </div>

    <?php echo display_messages(); ?>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Sort</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($list)): ?>
                    <?php foreach ($list as $m): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($m['title']); ?></strong>
                                <div style="color:#666;font-size:13px;margin-top:6px;">
                                    <?php echo htmlspecialchars(truncate_text($m['description'], 90)); ?>
                                </div>
                            </td>
                            <td><?php echo !empty($m['date_achieved']) ? htmlspecialchars($m['date_achieved']) : '-'; ?></td>
                            <td><?php echo intval($m['sort_order']); ?></td>
                            <td><span class="status-badge status-<?php echo htmlspecialchars($m['status']); ?>"><?php echo htmlspecialchars(ucfirst($m['status'])); ?></span></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn" href="milestones.php?action=edit&id=<?php echo intval($m['id']); ?>">Edit</a>
                                    <a class="btn btn-danger" href="milestones.php?action=delete&id=<?php echo intval($m['id']); ?>" onclick="return confirm('Delete this milestone?');">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center;padding:28px;">No milestones found. <a href="milestones.php?action=add">Add your first milestone</a>.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php';
