<?php
require_once '../db.php';
require_once '../functions.php';

// Require admin login
require_admin_login();

$database = new Database();
$db = $database->getConnection();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'list';
    
    if ($action === 'add' || $action === 'edit') {
        $title = sanitize_input($_POST['title'] ?? '');
        $description = sanitize_input($_POST['description'] ?? '');
        $image_url = sanitize_input($_POST['image_url'] ?? '');
        $button_text = sanitize_input($_POST['button_text'] ?? '');
        $button_url = sanitize_input($_POST['button_url'] ?? '');
        $sort_order = intval($_POST['sort_order'] ?? 0);
        $status = sanitize_input($_POST['status'] ?? 'active');
        
        // Handle file upload
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $upload_result = upload_file($_FILES['image_file'], '../images/', ['jpg', 'jpeg', 'png', 'gif']);
            if ($upload_result['success']) {
                $image_url = 'images/' . $upload_result['filename'];
            } else {
                handle_error('Image upload failed: ' . $upload_result['message'], 'carousel.php?action=' . $action);
            }
        }
        
        if (empty($title) || empty($image_url)) {
            handle_error('Title and image are required fields', 'carousel.php?action=' . $action);
        }
        
        if ($action === 'add') {
            $query = "INSERT INTO carousel (title, description, image_url, button_text, button_url, sort_order, status) 
                      VALUES (:title, :description, :image_url, :button_text, :button_url, :sort_order, :status)";
            log_activity('carousel_add', "Added carousel slide: $title");
        } else {
            $carousel_id = intval($_POST['id'] ?? 0);
            $query = "UPDATE carousel SET title = :title, description = :description, image_url = :image_url, 
                      button_text = :button_text, button_url = :button_url, sort_order = :sort_order, status = :status 
                      WHERE id = :id";
            log_activity('carousel_edit', "Updated carousel slide: $title");
        }
        
        $stmt = $db->prepare($query);
        
        if ($action === 'edit') {
            $stmt->bindParam(':id', $carousel_id);
        }
        
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':image_url', $image_url);
        $stmt->bindParam(':button_text', $button_text);
        $stmt->bindParam(':button_url', $button_url);
        $stmt->bindParam(':sort_order', $sort_order);
        $stmt->bindParam(':status', $status);
        
        if ($stmt->execute()) {
            handle_success('Carousel slide saved successfully!', 'carousel.php');
        } else {
            handle_error('Failed to save carousel slide', 'carousel.php?action=' . $action);
        }
    }
    
    if ($action === 'delete' && $id) {
        $carousel_id = intval($id);
        
        // Get slide info for logging
        $query = "SELECT title FROM carousel WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $carousel_id);
        $stmt->execute();
        $slide = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($slide) {
            $query = "DELETE FROM carousel WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $carousel_id);
            
            if ($stmt->execute()) {
                log_activity('carousel_delete', "Deleted carousel slide: {$slide['title']}");
                handle_success('Carousel slide deleted successfully!', 'carousel.php');
            } else {
                handle_error('Failed to delete carousel slide', 'carousel.php');
            }
        } else {
            handle_error('Carousel slide not found', 'carousel.php');
        }
    }
}

// Get carousel data for edit
$carousel_item = null;
if ($action === 'edit' && $id) {
    $query = "SELECT * FROM carousel WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $carousel_item = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$carousel_item) {
        handle_error('Carousel slide not found', 'carousel.php');
    }
}

// Get all carousel slides
$query = "SELECT * FROM carousel ORDER BY sort_order ASC, id DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$carousel_slides = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Carousel Management';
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
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #333;
    }
    
    .form-control {
        width: 100%;
        padding: 10px 15px;
        border: 2px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
        transition: border-color 0.3s ease;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #228B22;
        box-shadow: 0 0 0 3px rgba(34, 139, 34, 0.1);
    }
    
    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    
    .table-container {
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    
    .table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .table th,
    .table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }
    
    .table th {
        background: #F8F8F8;
        font-weight: 600;
        color: #333;
    }
    
    .table tr:hover {
        background: #F8F8F8;
    }
    
    .table-actions {
        display: flex;
        gap: 10px;
    }
    
    .status-badge {
        padding: 4px 8px;
        border-radius: 3px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .status-active {
        background: #d4edda;
        color: #155724;
    }
    
    .status-inactive {
        background: #f8d7da;
        color: #721c24;
    }
    
    .image-preview {
        max-width: 100px;
        max-height: 60px;
        object-fit: cover;
        border-radius: 4px;
    }
    
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
        
        .page-header {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
        }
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
    <h1>Carousel Management</h1>
    <p>Manage homepage carousel slides, hero banners, and featured content presentations</p>
    
    <div class="stats-overview">
        <div class="stat-item">
            <div class="stat-number"><?php echo count($carousel_slides); ?></div>
            <div class="stat-label">Total Slides</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count(array_filter($carousel_slides, fn($s) => ($s['status'] ?? '') === 'active')); ?></div>
            <div class="stat-label">Active</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count(array_filter($carousel_slides, fn($s) => !empty($s['image_url']))); ?></div>
            <div class="stat-label">With Images</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Visual Impact</div>
        </div>
    </div>
</div>

<?php if ($action === 'add' || $action === 'edit'): ?>
            <div class="page-header">
                <h1 class="page-title"><?php echo $action === 'add' ? 'Add' : 'Edit'; ?> Carousel Slide</h1>
                <a href="carousel.php" class="btn btn-secondary">← Back to List</a>
            </div>
            
            <?php echo display_messages(); ?>
            
            <div class="form-container">
                <form method="POST" action="carousel.php" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $action; ?>">
                    <?php if ($action === 'edit'): ?>
                        <input type="hidden" name="id" value="<?php echo $carousel_item['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="title" class="form-label">Title *</label>
                        <input type="text" id="title" name="title" class="form-control" required
                               value="<?php echo $carousel_item['title'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" class="form-control"><?php echo $carousel_item['description'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="image_url" class="form-label">Image URL *</label>
                        <input type="text" id="image_url" name="image_url" class="form-control" required
                               value="<?php echo $carousel_item['image_url'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="image_file" class="form-label">Or Upload Image</label>
                        <input type="file" id="image_file" name="image_file" accept="image/*" class="form-control">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="button_text" class="form-label">Button Text</label>
                            <input type="text" id="button_text" name="button_text" class="form-control"
                                   value="<?php echo $carousel_item['button_text'] ?? ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="button_url" class="form-label">Button URL</label>
                            <input type="text" id="button_url" name="button_url" class="form-control"
                                   value="<?php echo $carousel_item['button_url'] ?? ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="sort_order" class="form-label">Sort Order</label>
                            <input type="number" id="sort_order" name="sort_order" class="form-control"
                                   value="<?php echo $carousel_item['sort_order'] ?? 0; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="active" <?php echo ($carousel_item['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo ($carousel_item['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn"><?php echo $action === 'add' ? 'Add' : 'Update'; ?> Carousel Slide</button>
                        <a href="carousel.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
    <?php else: ?>
            <!-- List View -->
            <div class="page-header">
                <h1 class="page-title">Carousel Management</h1>
                <a href="carousel.php?action=add" class="btn">Add New Slide</a>
            </div>
            
            <?php echo display_messages(); ?>
            
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Sort Order</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($carousel_slides)): ?>
                            <?php foreach ($carousel_slides as $slide): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($slide['image_url'])): ?>
                                            <img src="<?php echo asset_url($slide['image_url']); ?>" alt="<?php echo htmlspecialchars($slide['title']); ?>" class="image-preview">
                                        <?php else: ?>
                                            <span>No image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($slide['title']); ?></td>
                                    <td><?php echo truncate_text(htmlspecialchars($slide['description']), 50); ?></td>
                                    <td><?php echo $slide['sort_order']; ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $slide['status']; ?>">
                                            <?php echo ucfirst($slide['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="carousel.php?action=edit&id=<?php echo $slide['id']; ?>" class="btn">Edit</a>
                                            <a href="carousel.php?action=delete&id=<?php echo $slide['id']; ?>" 
                                               class="btn btn-danger" 
                                               onclick="return confirm('Are you sure you want to delete this carousel slide?')">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 30px;">
                                    No carousel slides found. <a href="carousel.php?action=add">Add your first slide</a>.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

<?php include 'includes/footer.php'; ?>
