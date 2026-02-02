<?php
require_once '../db.php';
require_once '../functions.php';

require_admin_login();

$database = new Database();
$db = $database->getConnection();

$page_title = 'Accomplishments';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

// Debug: Log what action and ID we're getting
error_log("DEBUG: Action = " . $action . ", ID = " . $id);

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_action = $_POST['action'] ?? '';
    
    if ($post_action === 'add' || $post_action === 'edit') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = $_POST['category'] ?? 'Research Excellence';
        $date = $_POST['date'] ?? '';
        $impact = trim($_POST['impact'] ?? '');
        $tags = trim($_POST['tags'] ?? '');
        $featured = isset($_POST['featured']) ? 1 : 0;
        $image_url = trim($_POST['image_url'] ?? '');
        
        // Handle image upload
        if (isset($_FILES['image_upload']) && $_FILES['image_upload']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/accomplishments/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_name = time() . '_' . basename($_FILES['image_upload']['name']);
            $target_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['image_upload']['tmp_name'], $target_path)) {
                $image_url = 'uploads/accomplishments/' . $file_name;
            }
        }
        
        if (empty($title) || empty($description) || empty($date) || empty($impact)) {
            $error_msg = 'Title, description, date, and impact are required.';
        } else {
            if ($post_action === 'add') {
                $q = "INSERT INTO accomplishments (title, description, category, date, impact, image_url, tags, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $s = $db->prepare($q);
                $s->execute([$title, $description, $category, $date, $impact, $image_url, $tags, $featured]);
                $success_msg = 'Accomplishment added successfully!';
            } else {
                $record_id = intval($_POST['id']);
                $q = "UPDATE accomplishments SET title = ?, description = ?, category = ?, date = ?, impact = ?, image_url = ?, tags = ?, featured = ? WHERE id = ?";
                $s = $db->prepare($q);
                $s->execute([$title, $description, $category, $date, $impact, $image_url, $tags, $featured, $record_id]);
                $success_msg = 'Accomplishment updated successfully!';
            }
            
            header('Location: accomplishments.php?success=' . urlencode($success_msg));
            exit;
        }
    }
    
    if ($post_action === 'delete' && $id) {
        $q = "DELETE FROM accomplishments WHERE id = ?";
        $s = $db->prepare($q);
        $s->bindParam(':id', $id, PDO::PARAM_INT);
        $s->execute();
        
        header('Location: accomplishments.php?success=' . urlencode('Accomplishment deleted successfully!'));
        exit;
    }
}

// Handle edit action - fetch existing data
if ($action === 'edit' && $id) {
    try {
        $q = "SELECT * FROM accomplishments WHERE id = ?";
        $s = $db->prepare($q);
        $s->execute([$id]);
        $accomplishment_item = $s->fetch(PDO::FETCH_ASSOC);
        if (!$accomplishment_item) {
            header('Location: accomplishments.php?error=' . urlencode('Accomplishment not found'));
            exit;
        }
    } catch (Exception $e) {
        header('Location: accomplishments.php?error=' . urlencode('Database error: ' . $e->getMessage()));
        exit;
    }
}

// Fetch all accomplishments for list view
$q = "SELECT * FROM accomplishments ORDER BY date DESC, created_at DESC";
$s = $db->prepare($q);
$s->execute();
$accomplishments_list = $s->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<style>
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

.accomplishment-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.accomplishment-table th,
.accomplishment-table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.accomplishment-table th {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    font-weight: 600;
}

.accomplishment-table tr:hover {
    background: #f8f9fa;
}

.image-preview {
    max-width: 80px;
    max-height: 60px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #ddd;
}

.featured-indicator {
    background: #0f7a2a;
    color: white;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
}

/* Enhanced Table Styles */
.header-actions {
    display: flex;
    gap: 15px;
    align-items: center;
}

.btn-icon {
    margin-right: 8px;
}

.search-section {
    background: white;
    padding: 20px;
    border-radius: 12px;
    border: 1px solid #e1e5e9;
    margin-bottom: 25px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.search-container {
    display: flex;
    gap: 15px;
    align-items: center;
    flex-wrap: wrap;
}

.search-box {
    position: relative;
    flex: 1;
    min-width: 300px;
}

.search-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
    font-size: 18px;
}

.search-box input {
    width: 100%;
    padding: 12px 15px 12px 45px;
    border: 2px solid #e1e5e9;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.search-box input:focus {
    outline: none;
    border-color: #0f7a2a;
    box-shadow: 0 0 0 3px rgba(15, 122, 42, 0.1);
}

.filter-dropdown {
    min-width: 200px;
}

.filter-dropdown select {
    padding: 12px 15px;
    border: 2px solid #e1e5e9;
    border-radius: 8px;
    font-size: 14px;
    background: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.filter-dropdown select:focus {
    outline: none;
    border-color: #0f7a2a;
    box-shadow: 0 0 0 3px rgba(15, 122, 42, 0.1);
}

.enhanced-table-container {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
}

.enhanced-accomplishment-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

.enhanced-accomplishment-table th {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    font-weight: 600;
    text-align: left;
    padding: 18px 15px;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: none;
}

.enhanced-accomplishment-table td {
    padding: 20px 15px;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: top;
}

.enhanced-accomplishment-table tr:hover {
    background: #f8f9fa;
}

.enhanced-accomplishment-table tr:last-child td {
    border-bottom: none;
}

/* Column Specific Styles */
.col-id {
    width: 80px;
    text-align: center;
}

.col-image {
    width: 100px;
    text-align: center;
}

.col-title {
    min-width: 300px;
}

.col-category {
    width: 180px;
}

.col-date {
    width: 120px;
}

.col-impact {
    min-width: 200px;
}

.col-featured {
    width: 120px;
    text-align: center;
}

.col-actions {
    width: 150px;
    text-align: center;
}

/* ID Badge */
.id-badge {
    display: inline-block;
    background: #f0f0f0;
    color: #666;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

/* Thumbnail Styles */
.accomplishment-thumbnail {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #e1e5e9;
}

.no-image {
    width: 60px;
    height: 60px;
    background: #f8f9fa;
    border: 2px dashed #ddd;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #999;
}

/* Title Section */
.title-section {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.accomplishment-title {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #0f2a0f;
    line-height: 1.3;
}

.description-preview {
    color: #666;
    font-size: 13px;
    line-height: 1.4;
}

/* Tags */
.tags-container {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 8px;
}

.tag {
    background: #e3f2fd;
    color: #1976d2;
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 500;
}

/* Category Badges */
.category-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.category-research-excellence {
    background: #e8f5e8;
    color: #2e7d32;
}

.category-technology-transfer {
    background: #fff3cd;
    color: #856404;
}

.category-extension-services {
    background: #e1f5fe;
    color: #0277bd;
}

.category-international-collaboration {
    background: #f3e5f5;
    color: #7b1fa2;
}

.category-student-achievement {
    background: #fce4ec;
    color: #2e7d32;
}

.category-sdg-alignment {
    background: #e8f5e8;
    color: #2e7d32;
}

/* Date Display */
.date-display {
    display: inline-block;
    background: #f8f9fa;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    color: #666;
    font-weight: 500;
}

/* Impact Badge */
.impact-badge {
    display: inline-block;
    background: #fff3cd;
    color: #856404;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
}

/* Featured/Regular Badges */
.featured-badge {
    background: #0f7a2a;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.regular-badge {
    background: #f8f9fa;
    color: #666;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 500;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 8px;
    justify-content: center;
}

.btn-action {
    width: 36px;
    height: 36px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.btn-view {
    background: #e3f2fd;
    color: #1976d2;
}

.btn-view:hover {
    background: #1976d2;
    color: white;
    transform: translateY(-2px);
}

.btn-edit {
    background: #fff3cd;
    color: #856404;
    text-decoration: none;
}

.btn-edit:hover {
    background: #856404;
    color: white;
    transform: translateY(-2px);
}

.btn-delete {
    background: #f8d7da;
    color: #721c24;
}

.btn-delete:hover {
    background: #721c24;
    color: white;
    transform: translateY(-2px);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.empty-icon {
    font-size: 64px;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-state h3 {
    margin: 0 0 10px 0;
    color: #333;
    font-size: 24px;
}

.empty-state p {
    margin: 0 0 20px 0;
    font-size: 16px;
}

/* Stats Summary */
.stats-summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    gap: 15px;
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-icon {
    font-size: 32px;
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 24px;
    font-weight: 700;
    color: #0f2a0f;
    line-height: 1;
}

.stat-label {
    font-size: 14px;
    color: #666;
    margin-top: 5px;
}

/* Alert Styles */
.alert {
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 500;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .search-container {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-dropdown {
        min-width: 100%;
    }
    
    .enhanced-table-container {
        overflow-x: auto;
    }
    
    .enhanced-accomplishment-table {
        min-width: 800px;
    }
}

@media (max-width: 768px) {
    .header-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .stats-summary {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 5px;
    }
    
    .btn-action {
        width: 100%;
    }
}
</style>

<?php if ($action === 'add' || $action === 'edit'): ?>
    <div class="page-header">
        <h1 class="page-title"><?php echo $action === 'add' ? 'Add' : 'Edit'; ?> Accomplishment</h1>
        <a href="accomplishments.php" class="btn btn-secondary">← Back to List</a>
    </div>

    <?php if (isset($error_msg)): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" enctype="multipart/form-data" class="modern-form">
            <input type="hidden" name="action" value="<?php echo $action; ?>">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?php echo $id; ?>">
            <?php endif; ?>
            
            <!-- Form Header -->
            <div class="form-header">
                <div class="form-icon">🏆</div>
                <div class="form-title">
                    <h2><?php echo $action === 'add' ? 'Create New' : 'Edit'; ?> Accomplishment</h2>
                    <p>Share DRD's achievements and impact stories with the community</p>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="form-grid">
                <!-- Left Column -->
                <div class="form-column">
                    <div class="form-section">
                        <h3>📝 Basic Information</h3>
                        
                        <div class="form-group">
                            <label for="title">Accomplishment Title *</label>
                            <input type="text" name="title" id="title" required 
                                   value="<?php echo htmlspecialchars($accomplishment_item['title'] ?? ''); ?>"
                                   placeholder="Enter a compelling title for the accomplishment">
                            <small>Make it descriptive and impactful</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select name="category" id="category" required>
                                <option value="">Select a category</option>
                                <option value="Research Excellence" <?php echo ($accomplishment_item['category'] ?? '') === 'Research Excellence' ? 'selected' : ''; ?>>🔬 Research Excellence</option>
                                <option value="Technology Transfer" <?php echo ($accomplishment_item['category'] ?? '') === 'Technology Transfer' ? 'selected' : ''; ?>>💡 Technology Transfer</option>
                                <option value="Extension Services" <?php echo ($accomplishment_item['category'] ?? '') === 'Extension Services' ? 'selected' : ''; ?>>🌱 Extension Services</option>
                                <option value="International Collaboration" <?php echo ($accomplishment_item['category'] ?? '') === 'International Collaboration' ? 'selected' : ''; ?>>🌍 International Collaboration</option>
                                <option value="Student Achievement" <?php echo ($accomplishment_item['category'] ?? '') === 'Student Achievement' ? 'selected' : ''; ?>>🎓 Student Achievement</option>
                                <option value="SDG Alignment" <?php echo ($accomplishment_item['category'] ?? '') === 'SDG Alignment' ? 'selected' : ''; ?>>🌍 SDG Alignment</option>
                            </select>
                            <small>Choose the most appropriate category</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="date">Achievement Date *</label>
                            <input type="date" name="date" id="date" required 
                                   value="<?php echo htmlspecialchars($accomplishment_item['date'] ?? ''); ?>">
                            <small>When was this accomplishment achieved?</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="impact">Impact Statement *</label>
                            <input type="text" name="impact" id="impact" required 
                                   value="<?php echo htmlspecialchars($accomplishment_item['impact'] ?? ''); ?>"
                                   placeholder="e.g., 10,000+ farmers benefited, ₱5M revenue generated">
                            <small>Quantify the impact in measurable terms</small>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="form-column">
                    <div class="form-section">
                        <h3>📖 Details & Media</h3>
                        
                        <div class="form-group">
                            <label for="description">Description *</label>
                            <textarea name="description" id="description" required rows="6" 
                                      placeholder="Provide a detailed description of the accomplishment..."><?php echo htmlspecialchars($accomplishment_item['description'] ?? ''); ?></textarea>
                            <small>Tell the full story behind this achievement</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="tags">Tags</label>
                            <input type="text" name="tags" id="tags" 
                                   value="<?php echo htmlspecialchars($accomplishment_item['tags'] ?? ''); ?>"
                                   placeholder="Agriculture, Innovation, Sustainability">
                            <small>Separate tags with commas</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="image_url">Image URL</label>
                            <input type="text" name="image_url" id="image_url" 
                                   value="<?php echo htmlspecialchars($accomplishment_item['image_url'] ?? ''); ?>"
                                   placeholder="uploads/accomplishments/image.jpg">
                            <small>Or upload an image below</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="image_upload">📷 Upload Image</label>
                            <div class="file-upload">
                                <input type="file" name="image_upload" id="image_upload" accept="image/*" onchange="previewImage(this)">
                                <div class="file-upload-label">
                                    <span class="upload-icon">📤</span>
                                    <span class="upload-text">Choose image or drag and drop</span>
                                    <span class="upload-subtext">PNG, JPG, GIF up to 10MB</span>
                                </div>
                            </div>
                            <div id="imagePreview" class="image-preview-container" style="display: none;">
                                <img id="previewImg" src="" alt="Preview" class="image-preview">
                                <button type="button" class="remove-image" onclick="removeImage()">✕ Remove</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Featured Section -->
            <div class="form-section featured-section">
                <div class="featured-toggle">
                    <label class="toggle-switch">
                        <input type="checkbox" name="featured" id="featured" <?php echo ($accomplishment_item['featured'] ?? 0) ? 'checked' : ''; ?>>
                        <span class="toggle-slider"></span>
                    </label>
                    <div class="featured-info">
                        <h4>⭐ Featured Accomplishment</h4>
                        <p>Highlight this achievement on the homepage and in special showcases</p>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-large">
                    <?php echo $action === 'add' ? '🚀 Create Accomplishment' : '💾 Update Accomplishment'; ?>
                </button>
                <a href="accomplishments.php" class="btn btn-secondary btn-large">❌ Cancel</a>
            </div>
        </form>
    </div>

    <style>
    .modern-form {
        max-width: 1000px;
        margin: 0 auto;
    }

    .form-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
        padding: 30px;
        background: linear-gradient(135deg, #0f7a2a, #0b3b18);
        border-radius: 16px;
        color: white;
    }

    .form-icon {
        font-size: 48px;
        background: rgba(255, 255, 255, 0.2);
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .form-title h2 {
        margin: 0 0 5px 0;
        font-size: 28px;
        font-weight: 700;
    }

    .form-title p {
        margin: 0;
        opacity: 0.9;
        font-size: 16px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-bottom: 30px;
    }

    .form-column {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .form-section {
        background: white;
        padding: 25px;
        border-radius: 12px;
        border: 1px solid #e1e5e9;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .form-section h3 {
        margin: 0 0 20px 0;
        color: #0f2a0f;
        font-size: 18px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #0f2a0f;
        font-size: 14px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e1e5e9;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #0f7a2a;
        background: white;
        box-shadow: 0 0 0 3px rgba(15, 122, 42, 0.1);
    }

    .form-group small {
        display: block;
        margin-top: 5px;
        color: #666;
        font-size: 12px;
    }

    .file-upload {
        position: relative;
        border: 2px dashed #ddd;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        background: #f8f9fa;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .file-upload:hover {
        border-color: #0f7a2a;
        background: #f0f8f0;
    }

    .file-upload input[type="file"] {
        position: absolute;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .file-upload-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }

    .upload-icon {
        font-size: 24px;
        color: #0f7a2a;
    }

    .upload-text {
        font-weight: 600;
        color: #333;
    }

    .upload-subtext {
        font-size: 12px;
        color: #666;
    }

    .image-preview-container {
        margin-top: 15px;
        position: relative;
        text-align: center;
    }

    .image-preview {
        max-width: 100%;
        max-height: 200px;
        border-radius: 8px;
        border: 2px solid #ddd;
    }

    .remove-image {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        cursor: pointer;
        font-size: 16px;
    }

    .featured-section {
        background: linear-gradient(135deg, rgba(15, 122, 42, 0.1), rgba(11, 59, 24, 0.1));
        border: 1px solid rgba(15, 122, 42, 0.3);
    }

    .featured-toggle {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 30px;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 30px;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 22px;
        width: 22px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked + .toggle-slider {
        background-color: #0f7a2a;
    }

    input:checked + .toggle-slider:before {
        transform: translateX(30px);
    }

    .featured-info h4 {
        margin: 0 0 5px 0;
        color: #0f2a0f;
        font-size: 16px;
    }

    .featured-info p {
        margin: 0;
        color: #666;
        font-size: 14px;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: center;
        padding: 30px 0;
    }

    .btn-large {
        padding: 15px 30px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 8px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: linear-gradient(135deg, #0f7a2a, #0b3b18);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 122, 42, 0.3);
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background: #5a6268;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .form-header {
            flex-direction: column;
            text-align: center;
        }
        
        .form-actions {
            flex-direction: column;
        }
    }
    </style>

    <script>
    // Filter accomplishments based on search and filters
    function filterAccomplishments() {
        const searchValue = document.getElementById('searchInput').value.toLowerCase();
        const categoryFilter = document.getElementById('categoryFilter').value;
        const featuredFilter = document.getElementById('featuredFilter').value;
        const rows = document.querySelectorAll('.accomplishment-row');
        
        rows.forEach(row => {
            const title = row.querySelector('.accomplishment-title').textContent.toLowerCase();
            const category = row.dataset.category;
            const featured = row.dataset.featured;
            
            let showRow = true;
            
            // Search filter
            if (searchValue && !title.includes(searchValue)) {
                showRow = false;
            }
            
            // Category filter
            if (categoryFilter && category !== category) {
                showRow = false;
            }
            
            // Featured filter
            if (featuredFilter && featured !== featuredFilter) {
                showRow = false;
            }
            
            row.style.display = showRow ? '' : 'none';
        });
    }
    
    // View accomplishment details
    function viewAccomplishment(id) {
        // Open modal or navigate to view page
        window.open('../header_comp/accomplishments.php#accomplishment-' + id, '_blank');
    }
    
    // Delete accomplishment with confirmation
    function deleteAccomplishment(id) {
        if (confirm('⚠️ Are you sure you want to delete this accomplishment? This action cannot be undone.')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'accomplishments.php';
            
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = 'delete';
            
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'id';
            idInput.value = id;
            
            form.appendChild(actionInput);
            form.appendChild(idInput);
            document.body.appendChild(form);
            form.submit();
        }
    }
    
    // Export data to CSV
    function exportData() {
        const accomplishments = <?php echo json_encode($accomplishments_list); ?>;
        let csvContent = "data:text/csv;charset=utf-8," 
            + "ID,Title,Category,Date,Impact,Featured,Description\n";
        
        accomplishments.forEach(acc => {
            csvContent += [
                acc.id,
                '"' + acc.title.replace(/"/g, '""') + '"',
                '"' + acc.category.replace(/"/g, '""') + '"',
                acc.date,
                '"' + acc.impact.replace(/"/g, '""') + '"',
                acc.featured ? 'Yes' : 'No',
                '"' + acc.description.replace(/"/g, '""') . '"'
            ].join(',') + '\n';
        });
        
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "accomplishments.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
    
    // Refresh data
    function refreshData() {
        location.reload();
    }
    
    // Initialize filters on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Add input event listeners
        document.getElementById('searchInput').addEventListener('input', filterAccomplishments);
        document.getElementById('categoryFilter').addEventListener('change', filterAccplishments);
        document.getElementById('featuredFilter').addEventListener('change', filterAccomplishments);
    });
    </script>
<?php else: ?>
    <div class="agro-bio-header">
        <h1>Accomplishments Management</h1>
        <p>Manage DRD achievements, awards, and impact stories through this comprehensive admin interface</p>
        
        <div class="stats-overview">
            <div class="stat-item">
                <div class="stat-number"><?php echo count($accomplishments_list); ?></div>
                <div class="stat-label">Total Achievements</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo count(array_filter($accomplishments_list, fn($a) => $a['featured'])); ?></div>
                <div class="stat-label">Featured</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">6</div>
                <div class="stat-label">Categories</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">100%</div>
                <div class="stat-label">Coverage</div>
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
        <h1 class="page-title">🏆 All Accomplishments</h1>
        <div class="header-actions">
            <a href="accomplishments.php?action=add" class="btn btn-primary">
                <span class="btn-icon">➕</span>
                Add New Accomplishment
            </a>
            <button onclick="exportData()" class="btn btn-secondary">
                <span class="btn-icon">📊</span>
                Export Data
            </button>
            <button onclick="refreshData()" class="btn btn-secondary">
                <span class="btn-icon">🔄</span>
                Refresh
            </button>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="search-section">
        <div class="search-container">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="Search accomplishments..." onkeyup="filterAccomplishments()">
            </div>
            <div class="filter-dropdown">
                <select id="categoryFilter" onchange="filterAccomplishments()">
                    <option value="">All Categories</option>
                    <option value="Research Excellence">🔬 Research Excellence</option>
                    <option value="Technology Transfer">💡 Technology Transfer</option>
                    <option value="Extension Services">🌱 Extension Services</option>
                    <option value="International Collaboration">🌍 International Collaboration</option>
                    <option value="Student Achievement">🎓 Student Achievement</option>
                    <option value="SDG Alignment">🌍 SDG Alignment</option>
                </select>
            </div>
            <div class="filter-dropdown">
                <select id="featuredFilter" onchange="filterAccomplishments()">
                    <option value="">All Items</option>
                    <option value="featured">⭐ Featured Only</option>
                    <option value="regular">Regular Only</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Enhanced Table -->
    <div class="enhanced-table-container">
        <table class="enhanced-accomplishment-table" id="accomplishmentsTable">
            <thead>
                <tr>
                    <th class="col-id">ID</th>
                    <th class="col-image">Image</th>
                    <th class="col-title">Title & Description</th>
                    <th class="col-category">Category</th>
                    <th class="col-date">Date</th>
                    <th class="col-impact">Impact</th>
                    <th class="col-featured">Featured</th>
                    <th class="col-actions">Actions</th>
                </tr>
            </thead>
            <tbody id="accomplishmentsTableBody">
                <?php foreach ($accomplishments_list as $accomplishment): ?>
                    <tr class="accomplishment-row" data-category="<?php echo strtolower(str_replace(' ', '-', $accomplishment['category'])); ?>" data-featured="<?php echo $accomplishment['featured']; ?>">
                        <td class="col-id">
                            <span class="id-badge">#<?php echo $accomplishment['id']; ?></span>
                        </td>
                        <td class="col-image">
                            <?php if ($accomplishment['image_url']): ?>
                                <img src="../<?php echo htmlspecialchars($accomplishment['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($accomplishment['title']); ?>" 
                                     class="accomplishment-thumbnail"
                                     loading="lazy">
                            <?php else: ?>
                                <div class="no-image">
                                    <span>📷</span>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="col-title">
                            <div class="title-section">
                                <h3 class="accomplishment-title"><?php echo htmlspecialchars($accomplishment['title']); ?></h3>
                                <div class="description-preview">
                                    <?php echo htmlspecialchars(substr($accomplishment['description'], 0, 150)) . '...'; ?>
                                </div>
                                <?php if ($accomplishment['tags']): ?>
                                    <div class="tags-container">
                                        <?php 
                                        $tags = explode(',', $accomplishment['tags']);
                                        foreach ($tags as $tag): 
                                            $tag = trim($tag);
                                            if ($tag): ?>
                                                <span class="tag"><?php echo htmlspecialchars($tag); ?></span>
                                            <?php endif; 
                                        endforeach; 
                                        ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="col-category">
                            <span class="category-badge category-<?php echo strtolower(str_replace(' ', '-', $accomplishment['category'])); ?>">
                                <?php echo htmlspecialchars($accomplishment['category']); ?>
                            </span>
                        </td>
                        <td class="col-date">
                            <span class="date-display">
                                <?php echo date('M j, Y', strtotime($accomplishment['date'])); ?>
                            </span>
                        </td>
                        <td class="col-impact">
                            <span class="impact-badge">
                                <?php echo htmlspecialchars($accomplishment['impact']); ?>
                            </span>
                        </td>
                        <td class="col-featured">
                            <?php if ($accomplishment['featured']): ?>
                                <span class="featured-badge">⭐ Featured</span>
                            <?php else: ?>
                                <span class="regular-badge">Regular</span>
                            <?php endif; ?>
                        </td>
                        <td class="col-actions">
                            <div class="action-buttons">
                                <button onclick="viewAccomplishment(<?php echo $accomplishment['id']; ?>)" class="btn-action btn-view" title="View Details">
                                    👁️
                                </button>
                                <a href="accomplishments.php?action=edit&id=<?php echo $accomplishment['id']; ?>" class="btn-action btn-edit" title="Edit">
                                    ✏️
                                </a>
                                <button onclick="deleteAccomplishment(<?php echo $accomplishment['id']; ?>)" class="btn-action btn-delete" title="Delete">
                                    🗑️
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if (empty($accomplishments_list)): ?>
            <div class="empty-state">
                <div class="empty-icon">🏆</div>
                <h3>No Accomplishments Yet</h3>
                <p>Start showcasing DRD's achievements by adding your first accomplishment!</p>
                <a href="accomplishments.php?action=add" class="btn btn-primary">
                    <span class="btn-icon">➕</span>
                    Add First Accomplishment
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Statistics Summary -->
    <div class="stats-summary">
        <div class="stat-card">
            <div class="stat-icon">📊</div>
            <div class="stat-content">
                <div class="stat-number"><?php echo count($accomplishments_list); ?></div>
                <div class="stat-label">Total Achievements</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">⭐</div>
            <div class="stat-content">
                <div class="stat-number"><?php echo count(array_filter($accomplishments_list, fn($a) => $a['featured'])); ?></div>
                <div class="stat-label">Featured Items</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🏷️</div>
                <div class="stat-content">
                <div class="stat-number"><?php echo count(array_unique(array_column($accomplishments_list, 'category'))); ?></div>
                <div class="stat-label">Categories</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📈</div>
            <div class="stat-content">
                <div class="stat-number">100%</div>
                <div class="stat-label">Coverage</div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
