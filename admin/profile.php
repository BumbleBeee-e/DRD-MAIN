<?php
require_once '../db.php';
require_once '../functions.php';

require_admin_login();

$page_title = 'Profile';

$database = new Database();
$db = $database->getConnection();

$admin_id = intval($_SESSION['admin_id'] ?? 0);

if ($admin_id <= 0) {
    handle_error('Invalid session. Please login again.', 'login.php');
}

// Load current admin
$q = "SELECT id, username, email, full_name, role FROM admin_users WHERE id = :id AND status = 'active'";
$s = $db->prepare($q);
$s->bindParam(':id', $admin_id, PDO::PARAM_INT);
$s->execute();
$admin = $s->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    session_destroy();
    handle_error('Account not found. Please login again.', 'login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = $_POST['form'] ?? '';

    if ($form === 'profile') {
        $full_name = sanitize_input($_POST['full_name'] ?? '');
        $email = sanitize_input($_POST['email'] ?? '');
        $username = sanitize_input($_POST['username'] ?? '');

        if (empty($full_name) || empty($email) || empty($username)) {
            handle_error('Full name, email, and username are required.', 'profile.php');
        }

        // Check uniqueness for username/email
        $q = "SELECT COUNT(*) FROM admin_users WHERE (username = :username OR email = :email) AND id <> :id";
        $s = $db->prepare($q);
        $s->bindParam(':username', $username);
        $s->bindParam(':email', $email);
        $s->bindParam(':id', $admin_id, PDO::PARAM_INT);
        $s->execute();
        $exists = intval($s->fetchColumn());

        if ($exists > 0) {
            handle_error('Username or email is already in use.', 'profile.php');
        }

        $q = "UPDATE admin_users SET full_name = :full_name, email = :email, username = :username WHERE id = :id";
        $s = $db->prepare($q);
        $s->bindParam(':full_name', $full_name);
        $s->bindParam(':email', $email);
        $s->bindParam(':username', $username);
        $s->bindParam(':id', $admin_id, PDO::PARAM_INT);

        if ($s->execute()) {
            $_SESSION['admin_name'] = $full_name;
            $_SESSION['admin_username'] = $username;
            log_activity('admin_profile_update', 'Updated profile information', $admin_id);
            handle_success('Profile updated successfully.', 'profile.php');
        }

        handle_error('Failed to update profile.', 'profile.php');
    }

    if ($form === 'password') {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            handle_error('All password fields are required.', 'profile.php');
        }

        if ($new_password !== $confirm_password) {
            handle_error('New password and confirmation do not match.', 'profile.php');
        }

        if (strlen($new_password) < 6) {
            handle_error('New password must be at least 6 characters.', 'profile.php');
        }

        // Load password hash
        $q = "SELECT password FROM admin_users WHERE id = :id";
        $s = $db->prepare($q);
        $s->bindParam(':id', $admin_id, PDO::PARAM_INT);
        $s->execute();
        $hash = $s->fetchColumn();

        if (!$hash || !password_verify($current_password, $hash)) {
            handle_error('Current password is incorrect.', 'profile.php');
        }

        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $q = "UPDATE admin_users SET password = :password WHERE id = :id";
        $s = $db->prepare($q);
        $s->bindParam(':password', $new_hash);
        $s->bindParam(':id', $admin_id, PDO::PARAM_INT);

        if ($s->execute()) {
            log_activity('admin_password_change', 'Changed account password', $admin_id);
            handle_success('Password changed successfully.', 'profile.php');
        }

        handle_error('Failed to change password.', 'profile.php');
    }
}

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
    <h1>Admin Profile</h1>
    <p>Manage your admin account settings, personal information, and security preferences</p>
    
    <div class="stats-overview">
        <div class="stat-item">
            <div class="stat-number"><?php echo htmlspecialchars($admin['full_name']); ?></div>
            <div class="stat-label">Administrator</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo htmlspecialchars($admin['username']); ?></div>
            <div class="stat-label">Username</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">Active</div>
            <div class="stat-label">Account Status</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Security Level</div>
        </div>
    </div>
</div>

<div class="page-header">
    <h1 class="page-title">Profile</h1>
    <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
</div>

<?php echo display_messages(); ?>

<div class="profile-grid" style="display:grid;grid-template-columns:1.5fr 1fr;gap:14px;align-items:start;">
    <div class="form-container" style="margin-bottom:0;">
        <div style="font-size:16px;font-weight:800;color:#006400;margin-bottom:12px;">Account Information</div>
        <form method="POST" action="profile.php">
            <input type="hidden" name="form" value="profile">

            <div class="form-group">
                <label class="form-label" for="full_name">Full Name</label>
                <input class="form-control" type="text" id="full_name" name="full_name" required value="<?php echo htmlspecialchars($admin['full_name']); ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email" required value="<?php echo htmlspecialchars($admin['email']); ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="username">Username</label>
                <input class="form-control" type="text" id="username" name="username" required value="<?php echo htmlspecialchars($admin['username']); ?>">
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <button type="submit" class="btn">Save Changes</button>
                <a class="btn btn-secondary" href="dashboard.php">Cancel</a>
            </div>
        </form>
    </div>

    <div class="form-container" style="margin-bottom:0;">
        <div style="font-size:16px;font-weight:800;color:#006400;margin-bottom:12px;">Change Password</div>
        <form method="POST" action="profile.php">
            <input type="hidden" name="form" value="password">

            <div class="form-group">
                <label class="form-label" for="current_password">Current Password</label>
                <input class="form-control" type="password" id="current_password" name="current_password" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="new_password">New Password</label>
                <input class="form-control" type="password" id="new_password" name="new_password" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="confirm_password">Confirm New Password</label>
                <input class="form-control" type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <button type="submit" class="btn">Update Password</button>
        </form>
        <div style="color:#666;font-size:12px;margin-top:10px;line-height:1.6;">
            For security, you must enter your current password to set a new password.
        </div>
    </div>
</div>

<style>
@media (max-width: 900px) {
    .profile-grid { grid-template-columns: 1fr !important; }
}
</style>

<?php include 'includes/footer.php';
