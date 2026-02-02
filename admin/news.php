<?php
require_once '../db.php';
require_once '../functions.php';
require_once 'activity_helper.php';

require_admin_login();

$database = new Database();
$db = $database->getConnection();

$page_title = 'News';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

// Delete (GET)
if ($action === 'delete' && $id) {
    $q = "SELECT * FROM news WHERE id = :id";
    $s = $db->prepare($q);
    $s->bindParam(':id', $id, PDO::PARAM_INT);
    $s->execute();
    $row = $s->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $q = "DELETE FROM news WHERE id = :id";
        $s = $db->prepare($q);
        $s->bindParam(':id', $id, PDO::PARAM_INT);
        $s->execute();
        
        // Use enhanced activity logging
        log_delete('news', $row, "Deleted news: {$row['title']}");
        
        handle_success('News deleted successfully!', 'news.php');
    }

    handle_error('News item not found', 'news.php');
}

// Add/Edit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_action = $_POST['action'] ?? 'list';

    if ($post_action === 'add' || $post_action === 'edit') {
        $title = sanitize_input($_POST['title'] ?? '');
        $content = $_POST['content'] ?? '';
        $excerpt = sanitize_input($_POST['excerpt'] ?? '');
        $image_url = sanitize_input($_POST['image_url'] ?? '');
        $author = sanitize_input($_POST['author'] ?? '');
        $published_date = sanitize_input($_POST['published_date'] ?? '');
        $status = sanitize_input($_POST['status'] ?? 'published');
        $featured = isset($_POST['featured']) ? 1 : 0;

        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $upload_result = upload_file($_FILES['image_file'], '../images/', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
            if ($upload_result['success']) {
                $image_url = 'images/' . $upload_result['filename'];
            } else {
                handle_error('Image upload failed: ' . $upload_result['message'], 'news.php?action=' . $post_action);
            }
        }

        if (empty($title) || empty(trim($content))) {
            handle_error('Title and content are required fields', 'news.php?action=' . $post_action);
        }

        if (empty($excerpt)) {
            $excerpt = truncate_text(strip_tags($content), 200);
        }

        if ($post_action === 'add') {
            $q = "INSERT INTO news (title, content, excerpt, image_url, author, published_date, status, featured)
                  VALUES (:title, :content, :excerpt, :image_url, :author, :published_date, :status, :featured)";
            $s = $db->prepare($q);
        } else {
            $news_id = intval($_POST['id'] ?? 0);
            $q = "UPDATE news SET title = :title, content = :content, excerpt = :excerpt, image_url = :image_url,
                  author = :author, published_date = :published_date, status = :status, featured = :featured
                  WHERE id = :id";
            $s = $db->prepare($q);
            $s->bindParam(':id', $news_id, PDO::PARAM_INT);
        }

        $s->bindParam(':title', $title);
        $s->bindParam(':content', $content);
        $s->bindParam(':excerpt', $excerpt);
        $s->bindParam(':image_url', $image_url);
        $s->bindParam(':author', $author);
        $s->bindParam(':published_date', $published_date);
        $s->bindParam(':status', $status);
        $s->bindParam(':featured', $featured, PDO::PARAM_INT);

        if ($s->execute()) {
            // Get the record data for logging
            $record_id = ($post_action === 'add') ? $db->lastInsertId() : intval($_POST['id'] ?? 0);
            $record_data = [
                'title' => $title,
                'content' => $content,
                'excerpt' => $excerpt,
                'image_url' => $image_url,
                'author' => $author,
                'published_date' => $post_action === 'add' ? $published_date : get_old_record('news', $record_id)['published_date'],
                'status' => $status,
                'featured' => $featured
            ];
            
            // Use enhanced activity logging
            if ($post_action === 'add') {
                log_create('news', $record_id, "Created news: $title");
            } else {
                $old_data = get_old_record('news', $record_id);
                log_update('news', $record_id, $old_data, $record_data, "Updated news: $title");
            }
            
            handle_success('News saved successfully!', 'news.php');
        }

        handle_error('Failed to save news', 'news.php?action=' . $post_action);
    }
}

// Load single item for edit
$news_item = null;
if ($action === 'edit' && $id) {
    $q = "SELECT * FROM news WHERE id = :id";
    $s = $db->prepare($q);
    $s->bindParam(':id', $id, PDO::PARAM_INT);
    $s->execute();
    $news_item = $s->fetch(PDO::FETCH_ASSOC);
    if (!$news_item) {
        handle_error('News item not found', 'news.php');
    }
}

// List
$q = "SELECT * FROM news ORDER BY published_date DESC, id DESC";
$s = $db->prepare($q);
$s->execute();
$news_list = $s->fetchAll(PDO::FETCH_ASSOC);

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
    <h1>News Management</h1>
    <p>Manage news articles, announcements, and content updates for the DRD website</p>
    
    <div class="stats-overview">
        <div class="stat-item">
            <div class="stat-number"><?php echo count($news_list); ?></div>
            <div class="stat-label">Total Articles</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count(array_filter($news_list, fn($n) => !empty($n['published_date']))); ?></div>
            <div class="stat-label">Published</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count(array_filter($news_list, fn($n) => strtotime($n['published_date'] ?? '') > strtotime('-30 days'))); ?></div>
            <div class="stat-label">This Month</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Content Quality</div>
        </div>
    </div>
</div>

<?php if ($action === 'add' || $action === 'edit'): ?>
    <div class="page-header">
        <h1 class="page-title"><?php echo $action === 'add' ? 'Add' : 'Edit'; ?> News</h1>
        <a href="news.php" class="btn btn-secondary">← Back to List</a>
    </div>

    <?php echo display_messages(); ?>

    <div class="form-container">
        <form method="POST" action="news.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo $action; ?>">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?php echo intval($news_item['id']); ?>">
            <?php endif; ?>

            <div class="form-group">
                <label class="form-label" for="title">Title *</label>
                <input class="form-control" type="text" id="title" name="title" required value="<?php echo htmlspecialchars($news_item['title'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="content">Content *</label>
                <textarea class="form-control" id="content" name="content" required><?php echo htmlspecialchars($news_item['content'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="excerpt">Excerpt (optional)</label>
                <textarea class="form-control" id="excerpt" name="excerpt"><?php echo htmlspecialchars($news_item['excerpt'] ?? ''); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="author">Author</label>
                    <input class="form-control" type="text" id="author" name="author" value="<?php echo htmlspecialchars($news_item['author'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="published_date">Published Date</label>
                    <input class="form-control" type="date" id="published_date" name="published_date" value="<?php echo htmlspecialchars($news_item['published_date'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="published" <?php echo (($news_item['status'] ?? 'published') === 'published') ? 'selected' : ''; ?>>Published</option>
                        <option value="draft" <?php echo (($news_item['status'] ?? '') === 'draft') ? 'selected' : ''; ?>>Draft</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="featured">Featured</label>
                    <div style="padding-top: 8px;">
                        <label style="display:flex;gap:8px;align-items:center;">
                            <input type="checkbox" id="featured" name="featured" <?php echo !empty($news_item['featured']) ? 'checked' : ''; ?>>
                            <span>Show as featured</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="image_url">Image URL (optional)</label>
                <input class="form-control" type="text" id="image_url" name="image_url" value="<?php echo htmlspecialchars($news_item['image_url'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="image_file">Or Upload Image</label>
                <input class="form-control" type="file" id="image_file" name="image_file" accept="image/*">
            </div>

            <div class="form-group">
                <button type="submit" class="btn"><?php echo $action === 'add' ? 'Add' : 'Update'; ?> News</button>
                <a href="news.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="page-header">
        <h1 class="page-title">News</h1>
        <a href="news.php?action=add" class="btn">Add News</a>
    </div>

    <?php echo display_messages(); ?>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Published</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($news_list)): ?>
                    <?php foreach ($news_list as $n): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($n['title']); ?></strong>
                                <?php if (!empty($n['excerpt'])): ?>
                                    <div style="color:#666;font-size:13px;margin-top:6px;">
                                        <?php echo htmlspecialchars(truncate_text($n['excerpt'], 90)); ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo !empty($n['published_date']) ? htmlspecialchars($n['published_date']) : '-'; ?></td>
                            <td>
                                <span class="status-badge status-<?php echo htmlspecialchars($n['status']); ?>"><?php echo htmlspecialchars(ucfirst($n['status'])); ?></span>
                            </td>
                            <td><?php echo !empty($n['featured']) ? 'Yes' : 'No'; ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn" href="news.php?action=edit&id=<?php echo intval($n['id']); ?>">Edit</a>
                                    <a class="btn btn-danger" href="news.php?action=delete&id=<?php echo intval($n['id']); ?>" onclick="return confirm('Delete this news item?');">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center;padding:28px;">No news found. <a href="news.php?action=add">Add your first news</a>.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
