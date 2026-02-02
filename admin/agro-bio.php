<?php
require_once '../db.php';
require_once '../functions.php';

require_admin_login();

$database = new Database();
$db = $database->getConnection();

$page_title = 'Agro-Biosystem';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_action = $_POST['action'] ?? '';
    
    if ($post_action === 'add' || $post_action === 'edit') {
        $title = trim($_POST['title'] ?? '');
        $subtitle = trim($_POST['subtitle'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = $_POST['category'] ?? 'laboratory';
        $capacity = trim($_POST['capacity'] ?? '');
        $equipment = trim($_POST['equipment'] ?? '');
        $sort_order = intval($_POST['sort_order'] ?? 0);
        $status = $_POST['status'] ?? 'active';
        $image_url = trim($_POST['image_url'] ?? '');
        
        // Handle image upload
        if (isset($_FILES['image_upload']) && $_FILES['image_upload']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/agro-bio/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_name = time() . '_' . basename($_FILES['image_upload']['name']);
            $target_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['image_upload']['tmp_name'], $target_path)) {
                $image_url = 'uploads/agro-bio/' . $file_name;
            }
        }
        
        if (empty($title) || empty($description)) {
            $error_msg = 'Title and description are required.';
        } else {
            if ($post_action === 'add') {
                $q = "INSERT INTO facilities (title, subtitle, description, image_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?)";
                $s = $db->prepare($q);
                $s->execute([$title, $subtitle, $description, $image_url, $sort_order, $status]);
                $success_msg = 'Agro-Biosystem facility added successfully!';
            } else {
                $record_id = intval($_POST['id']);
                $q = "UPDATE facilities SET title = ?, subtitle = ?, description = ?, image_url = ?, sort_order = ?, status = ? WHERE id = ?";
                $s = $db->prepare($q);
                $s->execute([$title, $subtitle, $description, $image_url, $sort_order, $status, $record_id]);
                $success_msg = 'Agro-Biosystem facility updated successfully!';
            }
            
            header('Location: agro-bio.php?success=' . urlencode($success_msg));
            exit;
        }
    }
    
    if ($post_action === 'delete' && $id) {
        $q = "DELETE FROM facilities WHERE id = ?";
        $s = $db->prepare($q);
        $s->bindParam(':id', $id, PDO::PARAM_INT);
        $s->execute();
        
        header('Location: agro-bio.php?success=' . urlencode('Agro-Biosystem facility deleted successfully!'));
        exit;
    }
}

// Handle POST actions for facilities
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_action = $_POST['action'] ?? '';
    
    if ($post_action === 'add' || $post_action === 'edit') {
        $title = trim($_POST['title'] ?? '');
        $subtitle = trim($_POST['subtitle'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $sort_order = intval($_POST['sort_order'] ?? 0);
        $status = $_POST['status'] ?? 'active';
        $image_url = trim($_POST['image_url'] ?? '');
        
        // Handle image upload
        if (isset($_FILES['image_upload']) && $_FILES['image_upload']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/facilities/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_name = time() . '_' . basename($_FILES['image_upload']['name']);
            $target_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['image_upload']['tmp_name'], $target_path)) {
                $image_url = 'uploads/facilities/' . $file_name;
            }
        }
        
        if (empty($title) || empty($description)) {
            $error_msg = 'Title and description are required.';
        } else {
            if ($post_action === 'add') {
                $q = "INSERT INTO facilities (title, subtitle, description, image_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?)";
                $s = $db->prepare($q);
                $s->execute([$title, $subtitle, $description, $image_url, $sort_order, $status]);
                $success_msg = 'Facility added successfully!';
            } else {
                $record_id = intval($_POST['id']);
                $q = "UPDATE facilities SET title = ?, subtitle = ?, description = ?, image_url = ?, sort_order = ?, status = ? WHERE id = ?";
                $s = $db->prepare($q);
                $s->execute([$title, $subtitle, $description, $image_url, $sort_order, $status, $record_id]);
                $success_msg = 'Facility updated successfully!';
            }
            
            header('Location: agro-bio.php?success=' . urlencode($success_msg));
            exit;
        }
    }
    
    if ($post_action === 'delete' && $id) {
        $q = "DELETE FROM facilities WHERE id = ?";
        $s = $db->prepare($q);
        $s->bindParam(':id', $id, PDO::PARAM_INT);
        $s->execute();
        
        header('Location: agro-bio.php?success=' . urlencode('Facility deleted successfully!'));
        exit;
    }
}

// Load single item for edit
$facility_item = null;
if ($action === 'edit' && $id) {
    $q = "SELECT * FROM facilities WHERE id = :id";
    $s = $db->prepare($q);
    $s->bindParam(':id', $id, PDO::PARAM_INT);
    $s->execute();
    $facility_item = $s->fetch(PDO::FETCH_ASSOC);
    if (!$facility_item) {
        header('Location: agro-bio.php?error=' . urlencode('Facility not found'));
        exit;
    }
}

// Get all facilities
$q = "SELECT * FROM facilities ORDER BY sort_order ASC, id DESC";
$s = $db->prepare($q);
$s->execute();
$facilities_list = $s->fetchAll(PDO::FETCH_ASSOC);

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

.category-filter {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.category-btn {
    padding: 8px 16px;
    border: 1px solid #ddd;
    background: white;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 14px;
}

.category-btn.active {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    border-color: #0f7a2a;
}

.category-btn:hover {
    border-color: #0f7a2a;
    color: #0f7a2a;
}

.facility-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.facility-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.facility-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.facility-image {
    height: 180px;
    overflow: hidden;
    position: relative;
}

.facility-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.facility-category {
    position: absolute;
    top: 10px;
    right: 10px;
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.facility-content {
    padding: 20px;
}

.facility-title {
    font-size: 16px;
    font-weight: 600;
    color: #0f2a0f;
    margin-bottom: 8px;
}

.facility-subtitle {
    font-size: 13px;
    color: #666;
    margin-bottom: 10px;
    font-style: italic;
}

.facility-description {
    font-size: 13px;
    color: #555;
    line-height: 1.5;
    margin-bottom: 15px;
}

.facility-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 15px;
    border-top: 1px solid #eee;
    font-size: 12px;
}

.facility-status {
    display: flex;
    align-items: center;
    gap: 5px;
}

.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
}

.status-active .status-dot {
    background: #28a745;
}

.status-inactive .status-dot {
    background: #dc3545;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
    font-size: 13px;
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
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

select.form-control {
    cursor: pointer;
}

.image-preview {
    margin-top: 10px;
    max-width: 200px;
    max-height: 150px;
    border-radius: 6px;
    border: 2px solid #ddd;
}
</style>

<?php if ($action === 'add' || $action === 'edit'): ?>
    <div class="page-header">
        <h1 class="page-title"><?php echo $action === 'add' ? 'Add' : 'Edit'; ?> Agro-Biosystem Facility</h1>
        <a href="agro-bio.php" class="btn btn-secondary">← Back to List</a>
    </div>

    <?php if (isset($error_msg)): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" action="agro-bio.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo $action; ?>">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?php echo intval($facility_item['id']); ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="title">Title *</label>
                    <input class="form-control" type="text" id="title" name="title" required value="<?php echo htmlspecialchars($facility_item['title'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="subtitle">Subtitle</label>
                    <input class="form-control" type="text" id="subtitle" name="subtitle" value="<?php echo htmlspecialchars($facility_item['subtitle'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Description *</label>
                <textarea class="form-control" id="description" name="description" required rows="4"><?php echo htmlspecialchars($facility_item['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="image_url">Image URL</label>
                    <input class="form-control" type="text" id="image_url" name="image_url" value="<?php echo htmlspecialchars($facility_item['image_url'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="image_upload">Or Upload Image</label>
                    <input class="form-control" type="file" id="image_upload" name="image_upload" accept="image/*" onchange="previewImage(this)">
                    <div id="image_preview" style="display: none;">
                        <img id="preview_img" src="" alt="Preview" class="image-preview">
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="sort_order">Sort Order</label>
                    <input class="form-control" type="number" id="sort_order" name="sort_order" value="<?php echo htmlspecialchars($facility_item['sort_order'] ?? 0); ?>" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="active" <?php echo (($facility_item['status'] ?? 'active') === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo (($facility_item['status'] ?? '') === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn"><?php echo $action === 'add' ? 'Add' : 'Update'; ?> Facility</button>
                <a href="agro-bio.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('image_preview');
            const previewImg = document.getElementById('preview_img');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                };
                
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }
    </script>
<?php else: ?>
    <div class="agro-bio-header">
        <h1>Agro-Biosystem Management</h1>
        <p>Manage agricultural research facilities, laboratories, gardens, and sustainable farming infrastructure</p>
        
        <div class="stats-overview">
            <div class="stat-item">
                <div class="stat-number"><?php echo count($facilities_list); ?></div>
                <div class="stat-label">Total Facilities</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo count(array_filter($facilities_list, fn($f) => $f['status'] === 'active')); ?></div>
                <div class="stat-label">Active</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo count(array_filter($facilities_list, fn($f) => $f['status'] === 'inactive')); ?></div>
                <div class="stat-label">Inactive</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">100%</div>
                <div class="stat-label">Sustainable</div>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <div class="page-header">
        <h1 class="page-title">Agro-Biosystem Facilities</h1>
        <a href="agro-bio.php?action=add" class="btn">Add New Facility</a>
    </div>

    <div class="table-container">
        <div class="facility-grid">
            <?php if (!empty($facilities_list)): ?>
                <?php foreach ($facilities_list as $facility): ?>
                    <div class="facility-card">
                        <div class="facility-image">
                            <img src="<?php echo asset_url($facility['image_url']); ?>" alt="<?php echo htmlspecialchars($facility['title']); ?>">
                            <div class="facility-category"><?php echo htmlspecialchars($facility['subtitle'] ?? 'Facility'); ?></div>
                        </div>
                        <div class="facility-content">
                            <h3 class="facility-title"><?php echo htmlspecialchars($facility['title']); ?></h3>
                            <p class="facility-subtitle"><?php echo htmlspecialchars($facility['subtitle'] ?? 'Advanced Research Facility'); ?></p>
                            <p class="facility-description"><?php echo htmlspecialchars(substr($facility['description'], 0, 120)) . '...'; ?></p>
                            
                            <div class="facility-meta">
                                <div class="facility-status status-<?php echo htmlspecialchars($facility['status']); ?>">
                                    <div class="status-dot"></div>
                                    <span><?php echo ucfirst($facility['status']); ?></span>
                                </div>
                                <div>
                                    Sort: <?php echo $facility['sort_order']; ?>
                                </div>
                            </div>
                            <div class="facility-actions" style="margin-top: 15px; display: flex; gap: 8px;">
                                <a href="agro-bio.php?action=edit&id=<?php echo intval($facility['id']); ?>" class="btn" style="padding: 6px 12px; font-size: 12px;">Edit</a>
                                <a href="agro-bio.php?action=delete&id=<?php echo intval($facility['id']); ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 12px;" onclick="return confirm('Delete this facility? This action cannot be undone.');">Delete</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 60px; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);">
                    <div style="font-size: 48px; margin-bottom: 20px;">🌱</div>
                    <h3 style="color: #0f2a0f; margin-bottom: 15px;">No Agro-Biosystem Facilities</h3>
                    <p style="color: #666;">Start adding facilities to build your agro-biosystem infrastructure.</p>
                    <a href="agro-bio.php?action=add" class="btn" style="margin-top: 20px;">Add Your First Facility</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
