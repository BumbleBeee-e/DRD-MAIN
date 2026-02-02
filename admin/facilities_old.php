<?php
require_once '../db.php';
require_once '../functions.php';

// Require admin login
require_admin_login();

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Handle CRUD operations
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                // Handle image upload
                $image_url = $_POST['image_url'] ?? '';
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
                
                $stmt = $db->prepare("INSERT INTO facilities (title, subtitle, description, image_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $_POST['title'],
                    $_POST['subtitle'],
                    $_POST['description'],
                    $image_url,
                    $_POST['sort_order'] ?? 0,
                    $_POST['status'] ?? 'active'
                ]);
                $message = 'Facility added successfully!';
                break;
                
            case 'edit':
                // Handle image upload for edit
                $image_url = $_POST['image_url'] ?? '';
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
                
                $stmt = $db->prepare("UPDATE facilities SET title = ?, subtitle = ?, description = ?, image_url = ?, sort_order = ?, status = ? WHERE id = ?");
                $stmt->execute([
                    $_POST['title'],
                    $_POST['subtitle'],
                    $_POST['description'],
                    $image_url,
                    $_POST['sort_order'] ?? 0,
                    $_POST['status'] ?? 'active',
                    $_POST['id']
                ]);
                $message = 'Facility updated successfully!';
                break;
                
            case 'delete':
                $stmt = $db->prepare("DELETE FROM facilities WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                $message = 'Facility deleted successfully!';
                break;
        }
    }
}

// Get all facilities
$facilities = getFacilities();
$page_title = 'Manage Facilities';
include 'includes/header.php';
?>

<?php if ($message): ?>
    <div class="message"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<!-- Add New Facility Form -->
<div class="form-container">
    <h2 style="margin-bottom: 20px; color: #0f2a0f;">
        <i class="fas fa-plus-circle"></i> Add New Facility
    </h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                
                <div class="form-group">
                    <label for="title">Title *</label>
                    <input type="text" id="title" name="title" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="subtitle">Subtitle</label>
                    <input type="text" id="subtitle" name="subtitle" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" class="form-control" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="image_upload">Upload Image *</label>
                    <input type="file" id="image_upload" name="image_upload" class="form-control" accept="image/*" onchange="previewImage(this)">
                    <input type="hidden" id="image_url" name="image_url" class="form-control" placeholder="images/facility-name.jpg">
                    <div id="image_preview" style="margin-top: 10px; display: none;">
                        <img id="preview_img" src="" alt="Preview" style="max-width: 200px; max-height: 150px; border-radius: 8px; border: 2px solid #e9ecef;">
                        <p style="margin-top: 5px; font-size: 12px; color: #666;">Preview of uploaded image</p>
                    </div>
                    <p style="margin-top: 5px; font-size: 12px; color: #666;">Or enter image URL manually above</p>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="sort_order">Sort Order</label>
                        <input type="number" id="sort_order" name="sort_order" class="form-control" min="0" value="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn">
                    <i class="fas fa-save"></i> Add Facility
                </button>
            </form>
        </div>
        
        <!-- Existing Facilities -->
        <div class="facilities-table">
            <h2 style="padding: 20px; margin: 0; color: #0f2a0f;">
                <i class="fas fa-list"></i> Existing Facilities
            </h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Subtitle</th>
                        <th>Description</th>
                        <th>Sort Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($facilities as $facility): ?>
                    <tr>
                        <td><?php echo $facility['id']; ?></td>
                        <td>
                            <img src="<?php echo asset_url($facility['image_url']); ?>" alt="<?php echo htmlspecialchars($facility['title']); ?>" class="facility-image">
                        </td>
                        <td><?php echo htmlspecialchars($facility['title']); ?></td>
                        <td><?php echo htmlspecialchars($facility['subtitle'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars(substr($facility['description'], 0, 100)) . '...'; ?></td>
                        <td><?php echo $facility['sort_order']; ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $facility['status']; ?>">
                                <?php echo $facility['status']; ?>
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <button class="btn btn-secondary" onclick="editFacility(<?php echo $facility['id']; ?>)">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-danger" onclick="deleteFacility(<?php echo $facility['id']; ?>)">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        function editFacility(id) {
            // You can implement inline editing or redirect to edit page
            if (confirm('Edit functionality would be implemented here. For now, this is a placeholder.')) {
                console.log('Edit facility ID:', id);
            }
        }
        
        function deleteFacility(id) {
            if (confirm('Are you sure you want to delete this facility? This action cannot be undone.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        function previewImage(input) {
            const preview = document.getElementById('image_preview');
            const previewImg = document.getElementById('preview_img');
            const imageUrl = document.getElementById('image_url');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                    // Set the image URL to a temporary value
                    imageUrl.value = 'temp_preview_' + Date.now();
                };
                
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
                imageUrl.value = '';
            }
        }
    </script>
</div>
<?php include 'includes/footer.php'; ?>
