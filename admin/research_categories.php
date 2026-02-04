<?php
require_once '../db.php';
require_once '../functions.php';
require_once 'activity_functions.php';

// Require admin login
require_admin_login();

// Get current admin user
$current_admin = get_current_admin();

// Initialize variables
$success_message = '';
$error_message = '';

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $title = $_POST['title'] ?? '';
                $author = $_POST['author'] ?? '';
                $abstract = $_POST['abstract'] ?? '';
                $category = $_POST['category'] ?? '';
                $status = $_POST['status'] ?? 'ongoing';
                $confidence = $_POST['confidence'] ?? 'medium';
                
                if (!empty($title) && !empty($author)) {
                    $database = new Database();
                    $db = $database->getConnection();
                    
                    $query = "INSERT INTO theses (title, author, abstract, assigned_category, status, confidence, created_at) 
                             VALUES (:title, :author, :abstract, :category, :status, :confidence, NOW())";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':title', $title);
                    $stmt->bindParam(':author', $author);
                    $stmt->bindParam(':abstract', $abstract);
                    $stmt->bindParam(':category', $category);
                    $stmt->bindParam(':status', $status);
                    $stmt->bindParam(':confidence', $confidence);
                    
                    if ($stmt->execute()) {
                        $success_message = "Thesis added successfully!";
                        log_activity($current_admin['id'], 'add', 'thesis', $title, "Added new thesis: {$title}");
                    } else {
                        $error_message = "Error adding thesis.";
                    }
                } else {
                    $error_message = "Title and author are required.";
                }
                break;
                
            case 'edit':
                $id = $_POST['id'] ?? '';
                $title = $_POST['title'] ?? '';
                $author = $_POST['author'] ?? '';
                $abstract = $_POST['abstract'] ?? '';
                $category = $_POST['category'] ?? '';
                $status = $_POST['status'] ?? 'ongoing';
                $confidence = $_POST['confidence'] ?? 'medium';
                
                if (!empty($id) && !empty($title) && !empty($author)) {
                    $database = new Database();
                    $db = $database->getConnection();
                    
                    $query = "UPDATE theses SET title = :title, author = :author, abstract = :abstract, 
                             assigned_category = :category, status = :status, confidence = :confidence 
                             WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':id', $id);
                    $stmt->bindParam(':title', $title);
                    $stmt->bindParam(':author', $author);
                    $stmt->bindParam(':abstract', $abstract);
                    $stmt->bindParam(':category', $category);
                    $stmt->bindParam(':status', $status);
                    $stmt->bindParam(':confidence', $confidence);
                    
                    if ($stmt->execute()) {
                        $success_message = "Thesis updated successfully!";
                        log_activity($current_admin['id'], 'edit', 'thesis', $title, "Updated thesis: {$title}");
                    } else {
                        $error_message = "Error updating thesis.";
                    }
                } else {
                    $error_message = "ID, title and author are required.";
                }
                break;
                
            case 'delete':
                $id = $_POST['id'] ?? '';
                
                if (!empty($id)) {
                    $database = new Database();
                    $db = $database->getConnection();
                    
                    // Get thesis title for logging
                    $query = "SELECT title FROM theses WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':id', $id);
                    $stmt->execute();
                    $thesis = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    // Delete thesis
                    $query = "DELETE FROM theses WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':id', $id);
                    
                    if ($stmt->execute()) {
                        $success_message = "Thesis deleted successfully!";
                        log_activity($current_admin['id'], 'delete', 'thesis', $thesis['title'] ?? 'Unknown', "Deleted thesis: {$thesis['title']}");
                    } else {
                        $error_message = "Error deleting thesis.";
                    }
                } else {
                    $error_message = "ID is required.";
                }
                break;
        }
    }
}

// Get all theses
$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM theses ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$theses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate statistics
$total_theses = count($theses);
$completed_theses = count(array_filter($theses, fn($t) => $t['status'] === 'completed'));
$ongoing_theses = count(array_filter($theses, fn($t) => $t['status'] === 'ongoing'));
$published_theses = count(array_filter($theses, fn($t) => $t['status'] === 'published'));

// Set banner data
$banner_title = "Research Management";
$banner_description = "Manage thesis papers, research publications, and academic categorization";
$banner_stats = [
    ['number' => $total_theses, 'label' => 'Total Theses'],
    ['number' => $completed_theses, 'label' => 'Completed'],
    ['number' => $ongoing_theses, 'label' => 'Ongoing'],
    ['number' => $published_theses, 'label' => 'Published']
];

$page_title = 'Research Management';
include 'includes/header.php';
?>

<!-- Include Banner Design -->
<?php include 'banner.php'; ?>

<!-- Analytics Link -->
<div style="text-align: center; margin-bottom: 20px;">
    <a href="../header_comp/research-categories-analytics.php" 
       style="background: linear-gradient(135deg, #2E7D32, #1B5E20); color: white; padding: 12px 24px; 
              text-decoration: none; border-radius: 8px; display: inline-flex; align-items: center; gap: 8px; 
              font-weight: bold; transition: all 0.3s ease;">
        📊 View Research Analytics Dashboard
    </a>
</div>

<!-- Thesis Management Section -->
<div class="form-container">
    <div class="page-header">
        <h2 class="page-title">📝 Thesis Management & Categorization</h2>
        <button class="btn" onclick="showAddThesisModal()">➕ Add New Thesis</button>
    </div>
    
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
    <?php endif; ?>
    
    <?php if ($error_message): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>
    
    <!-- Search and Filter -->
    <div class="form-row" style="grid-template-columns: 2fr 1fr 1fr;">
        <div class="form-group">
            <label class="form-label">Search Theses</label>
            <input type="text" id="thesisSearch" placeholder="Search by title, author, or category..." class="form-control" onkeyup="filterTheses()">
        </div>
        <div class="form-group">
            <label class="form-label">Filter by Category</label>
            <select id="categoryFilter" class="form-control" onchange="filterTheses()">
                <option value="">All Categories</option>
                <option value="food-security">Food Security</option>
                <option value="water-resources">Water Resources</option>
                <option value="climate-change">Climate Change</option>
                <option value="renewable-energy">Renewable Energy</option>
                <option value="biodiversity">Biodiversity</option>
                <option value="agriculture">Agriculture</option>
                <option value="forestry">Forestry</option>
                <option value="fisheries">Fisheries</option>
                <option value="livestock">Livestock</option>
                <option value="soil-science">Soil Science</option>
                <option value="plant-science">Plant Science</option>
                <option value="animal-science">Animal Science</option>
                <option value="environmental-science">Environmental Science</option>
                <option value="food-technology">Food Technology</option>
                <option value="rural-development">Rural Development</option>
                <option value="agri-business">Agri-Business</option>
                <option value="sustainable-development">Sustainable Development</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Filter by Status</label>
            <select id="statusFilter" class="form-control" onchange="filterTheses()">
                <option value="">All Status</option>
                <option value="completed">Completed</option>
                <option value="ongoing">Ongoing</option>
                <option value="published">Published</option>
                <option value="in-review">In Review</option>
            </select>
        </div>
    </div>
    
    <!-- Thesis Table -->
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Confidence</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="thesisTableBody">
                <?php foreach ($theses as $thesis): ?>
                    <tr class="thesis-row" data-status="<?php echo htmlspecialchars($thesis['status']); ?>" 
                        data-title="<?php echo htmlspecialchars(strtolower($thesis['title'])); ?>"
                        data-author="<?php echo htmlspecialchars(strtolower($thesis['author'])); ?>"
                        data-category="<?php echo htmlspecialchars(strtolower($thesis['assigned_category'] ?? '')); ?>">
                        <td>
                            <strong><?php echo htmlspecialchars($thesis['title']); ?></strong>
                            <?php if (!empty($thesis['abstract'])): ?>
                                <br><small class="text-muted"><?php echo htmlspecialchars(substr($thesis['abstract'], 0, 100)) . '...'; ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($thesis['author']); ?></td>
                        <td>
                            <span class="status-badge status-active">
                                <?php echo htmlspecialchars($thesis['assigned_category'] ?? 'Uncategorized'); ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-badge <?php echo $thesis['status'] === 'completed' ? 'status-published' : 'status-draft'; ?>">
                                <?php echo htmlspecialchars(ucfirst($thesis['status'])); ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-badge <?php echo $thesis['confidence'] === 'high' ? 'status-published' : 'status-draft'; ?>">
                                <?php echo htmlspecialchars(ucfirst($thesis['confidence'] ?? 'Medium')); ?>
                            </span>
                        </td>
                        <td><?php echo date('M j, Y', strtotime($thesis['created_at'])); ?></td>
                        <td>
                            <div class="table-actions">
                                <button class="btn btn-secondary" onclick="editThesis(<?php echo $thesis['id']; ?>)">✏️ Edit</button>
                                <button class="btn btn-danger" onclick="deleteThesis(<?php echo $thesis['id']; ?>)">🗑️ Delete</button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Thesis Modal -->
<div id="thesisModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 600px;">
        <h3 id="modalTitle">Add New Thesis</h3>
        <form id="thesisForm" method="POST">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="thesisId">
            
            <div class="form-group">
                <label class="form-label">Title *</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Author *</label>
                <input type="text" name="author" id="author" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Abstract</label>
                <textarea name="abstract" id="abstract" class="form-control" rows="4"></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Category</label>
                <select name="category" id="category" class="form-control">
                    <option value="">Select Category</option>
                    <option value="food-security">Food Security</option>
                    <option value="water-resources">Water Resources</option>
                    <option value="climate-change">Climate Change</option>
                    <option value="renewable-energy">Renewable Energy</option>
                    <option value="biodiversity">Biodiversity</option>
                    <option value="agriculture">Agriculture</option>
                    <option value="forestry">Forestry</option>
                    <option value="fisheries">Fisheries</option>
                    <option value="livestock">Livestock</option>
                    <option value="soil-science">Soil Science</option>
                    <option value="plant-science">Plant Science</option>
                    <option value="animal-science">Animal Science</option>
                    <option value="environmental-science">Environmental Science</option>
                    <option value="food-technology">Food Technology</option>
                    <option value="rural-development">Rural Development</option>
                    <option value="agri-business">Agri-Business</option>
                    <option value="sustainable-development">Sustainable Development</option>
                </select>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="ongoing">Ongoing</option>
                        <option value="completed">Completed</option>
                        <option value="published">Published</option>
                        <option value="in-review">In Review</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Confidence</label>
                    <select name="confidence" id="confidence" class="form-control">
                        <option value="high">High</option>
                        <option value="medium">Medium</option>
                        <option value="low">Low</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn">Save Thesis</button>
                <button type="button" class="btn btn-secondary" onclick="closeThesisModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<style>
.text-muted {
    color: #666;
    font-size: 12px;
}

.thesis-row {
    display: table-row;
}

.thesis-row.hidden {
    display: none;
}
</style>

<script>
function filterTheses() {
    const searchTerm = document.getElementById('thesisSearch').value.toLowerCase();
    const categoryFilter = document.getElementById('categoryFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('.thesis-row');
    
    rows.forEach(row => {
        const title = row.dataset.title;
        const author = row.dataset.author;
        const category = row.dataset.category;
        const status = row.dataset.status;
        
        const matchesSearch = !searchTerm || 
            title.includes(searchTerm) || 
            author.includes(searchTerm) || 
            category.includes(searchTerm);
        
        const matchesCategory = !categoryFilter || category === categoryFilter;
        const matchesStatus = !statusFilter || status === statusFilter;
        
        if (matchesSearch && matchesCategory && matchesStatus) {
            row.classList.remove('hidden');
        } else {
            row.classList.add('hidden');
        }
    });
}

function showAddThesisModal() {
    document.getElementById('modalTitle').textContent = 'Add New Thesis';
    document.getElementById('formAction').value = 'add';
    document.getElementById('thesisForm').reset();
    document.getElementById('thesisModal').style.display = 'block';
}

function editThesis(id) {
    // Find thesis data from the table
    const rows = document.querySelectorAll('.thesis-row');
    let thesisData = null;
    
    rows.forEach(row => {
        const editBtn = row.querySelector('button[onclick*="editThesis(' + id + ')"]');
        if (editBtn) {
            const cells = row.querySelectorAll('td');
            thesisData = {
                id: id,
                title: cells[0].querySelector('strong').textContent,
                author: cells[1].textContent,
                category: cells[2].textContent.trim(),
                status: cells[3].textContent.trim().toLowerCase(),
                confidence: cells[4].textContent.trim().toLowerCase()
            };
        }
    });
    
    if (thesisData) {
        document.getElementById('modalTitle').textContent = 'Edit Thesis';
        document.getElementById('formAction').value = 'edit';
        document.getElementById('thesisId').value = thesisData.id;
        document.getElementById('title').value = thesisData.title;
        document.getElementById('author').value = thesisData.author;
        document.getElementById('status').value = thesisData.status;
        document.getElementById('confidence').value = thesisData.confidence;
        
        // Set category (remove badge text)
        const categoryText = thesisData.category.replace('Uncategorized', '').trim();
        document.getElementById('category').value = categoryText.toLowerCase().replace(/\s+/g, '-');
        
        document.getElementById('thesisModal').style.display = 'block';
    }
}

function closeThesisModal() {
    document.getElementById('thesisModal').style.display = 'none';
}

function deleteThesis(id) {
    if (confirm('Are you sure you want to delete this thesis?')) {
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

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('thesisModal');
    if (event.target === modal) {
        closeThesisModal();
    }
}
</script>

<?php include 'includes/footer.php'; ?>
