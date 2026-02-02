<?php
require_once '../db.php';
require_once '../functions.php';

require_admin_login();

$database = new Database();
$db = $database->getConnection();

$page_title = 'Essential Cards';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

// Delete (GET)
if ($action === 'delete' && $id) {
    $q = "SELECT title FROM essential_cards WHERE id = :id";
    $s = $db->prepare($q);
    $s->bindParam(':id', $id, PDO::PARAM_INT);
    $s->execute();
    $row = $s->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $q = "DELETE FROM essential_cards WHERE id = :id";
        $s = $db->prepare($q);
        $s->bindParam(':id', $id, PDO::PARAM_INT);
        $s->execute();
        log_activity('cards_delete', "Deleted essential card: {$row['title']}");
        handle_success('Essential card deleted successfully!', 'cards.php');
    }

    handle_error('Card not found', 'cards.php');
}

// Add/Edit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_action = $_POST['action'] ?? 'list';

    if ($post_action === 'add' || $post_action === 'edit') {
        $title = sanitize_input($_POST['title'] ?? '');
        $description = sanitize_input($_POST['description'] ?? '');
        $icon_class = sanitize_input($_POST['icon_class'] ?? '');
        $button_text = sanitize_input($_POST['button_text'] ?? '');
        $button_url = sanitize_input($_POST['button_url'] ?? '');
        $sort_order = intval($_POST['sort_order'] ?? 0);
        $status = sanitize_input($_POST['status'] ?? 'active');

        if (empty($title) || empty($description)) {
            handle_error('Title and description are required fields', 'cards.php?action=' . $post_action);
        }

        if ($post_action === 'add') {
            $q = "INSERT INTO essential_cards (title, description, icon_class, button_text, button_url, sort_order, status)
                  VALUES (:title, :description, :icon_class, :button_text, :button_url, :sort_order, :status)";
            $s = $db->prepare($q);
        } else {
            $card_id = intval($_POST['id'] ?? 0);
            $q = "UPDATE essential_cards SET title = :title, description = :description, icon_class = :icon_class,
                  button_text = :button_text, button_url = :button_url, sort_order = :sort_order, status = :status
                  WHERE id = :id";
            $s = $db->prepare($q);
            $s->bindParam(':id', $card_id, PDO::PARAM_INT);
        }

        $s->bindParam(':title', $title);
        $s->bindParam(':description', $description);
        $s->bindParam(':icon_class', $icon_class);
        $s->bindParam(':button_text', $button_text);
        $s->bindParam(':button_url', $button_url);
        $s->bindParam(':sort_order', $sort_order, PDO::PARAM_INT);
        $s->bindParam(':status', $status);

        if ($s->execute()) {
            log_activity($post_action === 'add' ? 'cards_add' : 'cards_edit', ($post_action === 'add' ? 'Added' : 'Updated') . " essential card: $title");
            handle_success('Essential card saved successfully!', 'cards.php');
        }

        handle_error('Failed to save essential card', 'cards.php?action=' . $post_action);
    }
}

// Load single item for edit
$card_item = null;
if ($action === 'edit' && $id) {
    $q = "SELECT * FROM essential_cards WHERE id = :id";
    $s = $db->prepare($q);
    $s->bindParam(':id', $id, PDO::PARAM_INT);
    $s->execute();
    $card_item = $s->fetch(PDO::FETCH_ASSOC);
    if (!$card_item) {
        handle_error('Card not found', 'cards.php');
    }
}

// List
$q = "SELECT * FROM essential_cards ORDER BY sort_order ASC, id DESC";
$s = $db->prepare($q);
$s->execute();
$cards = $s->fetchAll(PDO::FETCH_ASSOC);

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
    <h1>Essential Cards Management</h1>
    <p>Manage essential information cards, key features, and important content highlights</p>
    
    <div class="stats-overview">
        <div class="stat-item">
            <div class="stat-number"><?php echo count($cards); ?></div>
            <div class="stat-label">Total Cards</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count(array_filter($cards, fn($c) => ($c['sort_order'] ?? 0) <= 10)); ?></div>
            <div class="stat-label">Priority Cards</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count(array_filter($cards, fn($c) => ($c['status'] ?? '') === 'active')); ?></div>
            <div class="stat-label">Active</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Content Coverage</div>
        </div>
    </div>
</div>

<?php if ($action === 'add' || $action === 'edit'): ?>
    <div class="page-header">
        <h1 class="page-title"><?php echo $action === 'add' ? 'Add' : 'Edit'; ?> Essential Card</h1>
        <a href="cards.php" class="btn btn-secondary">← Back to List</a>
    </div>

    <?php echo display_messages(); ?>

    <div class="form-container">
        <form method="POST" action="cards.php">
            <input type="hidden" name="action" value="<?php echo $action; ?>">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?php echo intval($card_item['id']); ?>">
            <?php endif; ?>

            <div class="form-group">
                <label class="form-label" for="title">Title *</label>
                <input class="form-control" type="text" id="title" name="title" required value="<?php echo htmlspecialchars($card_item['title'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Description *</label>
                <textarea class="form-control" id="description" name="description" required><?php echo htmlspecialchars($card_item['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="icon_class">Icon Class (optional)</label>
                    <input class="form-control" type="text" id="icon_class" name="icon_class" value="<?php echo htmlspecialchars($card_item['icon_class'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label class="form-label" for="sort_order">Sort Order</label>
                    <input class="form-control" type="number" id="sort_order" name="sort_order" value="<?php echo htmlspecialchars($card_item['sort_order'] ?? 0); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="button_text">Button Text (optional)</label>
                    <input class="form-control" type="text" id="button_text" name="button_text" value="<?php echo htmlspecialchars($card_item['button_text'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label class="form-label" for="button_url">Button URL (optional)</label>
                    <input class="form-control" type="text" id="button_url" name="button_url" value="<?php echo htmlspecialchars($card_item['button_url'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="status">Status</label>
                <select class="form-control" id="status" name="status">
                    <option value="active" <?php echo (($card_item['status'] ?? 'active') === 'active') ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo (($card_item['status'] ?? '') === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>

            <div class="form-group">
                <button type="submit" class="btn"><?php echo $action === 'add' ? 'Add' : 'Update'; ?> Card</button>
                <a href="cards.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="page-header">
        <h1 class="page-title">Essential Cards</h1>
        <a href="cards.php?action=add" class="btn">Add Card</a>
    </div>

    <?php echo display_messages(); ?>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Sort</th>
                    <th>Status</th>
                    <th>Button</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($cards)): ?>
                    <?php foreach ($cards as $c): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($c['title']); ?></strong>
                                <div style="color:#666;font-size:13px;margin-top:6px;">
                                    <?php echo htmlspecialchars(truncate_text($c['description'], 90)); ?>
                                </div>
                            </td>
                            <td><?php echo intval($c['sort_order']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo htmlspecialchars($c['status']); ?>"><?php echo htmlspecialchars(ucfirst($c['status'])); ?></span>
                            </td>
                            <td><?php echo !empty($c['button_text']) ? htmlspecialchars($c['button_text']) : '-'; ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn" href="cards.php?action=edit&id=<?php echo intval($c['id']); ?>">Edit</a>
                                    <a class="btn btn-danger" href="cards.php?action=delete&id=<?php echo intval($c['id']); ?>" onclick="return confirm('Delete this card?');">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center;padding:28px;">No cards found. <a href="cards.php?action=add">Add your first card</a>.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php';
