<?php
require_once '../db.php';
require_once '../functions.php';

// Log the logout activity if user was logged in
if (is_admin_logged_in()) {
    $current_admin = get_current_admin();
    log_activity('admin_logout', "User {$current_admin['username']} logged out", $current_admin['id']);
}

// Destroy session
session_destroy();

// Redirect to login page
header('Location: login.php');
exit();
?>
