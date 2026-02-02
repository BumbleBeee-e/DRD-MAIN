<?php
if (!isset($page_title)) {
    $page_title = 'Admin';
}

$current_page = basename($_SERVER['PHP_SELF'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - DRD Admin</title>
    <link rel="icon" href="../uploads/LOGO/drd-logo.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../uploads/LOGO/drd-logo.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../uploads/LOGO/drd-logo.png">
    <link rel="apple-touch-icon" sizes="180x180" href="../uploads/LOGO/drd-logo.png">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #F8F8F8; color: #333; }
        .admin-header { background: linear-gradient(135deg, #006400 0%, #228B22 45%, #0f2a0f 100%); color: white; padding: 14px 0; box-shadow: 0 2px 14px rgba(0,0,0,0.25); position: sticky; top: 0; z-index: 2100; }
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; }
        .admin-brand { display: flex; align-items: center; gap: 12px; }
        .admin-brand img { width: 44px; height: 44px; object-fit: contain; }
        .admin-logo { font-size: 18px; font-weight: 700; color: #90EE90; letter-spacing: 0.2px; }
        .admin-user { display: flex; align-items: center; gap: 12px; }
        .admin-user a.btn { padding: 10px 14px; }
        .profile-icon {
            width: 40px;
            height: 40px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            box-shadow: none;
            border-radius: 0;
            color: #ffffff;
            text-decoration: none;
        }
        .profile-icon:hover { opacity: 0.9; }
        .profile-icon svg { width: 20px; height: 20px; display: block; }
        .admin-nav { background: #FFFFFF; border-bottom: 1px solid #ddd; position: sticky; top: 72px; z-index: 2090; }
        .admin-nav ul { list-style: none; display: flex; margin: 0; padding: 0; flex-wrap: wrap; }
        .admin-nav li { border-right: 1px solid #ddd; }
        .admin-nav a { display: block; padding: 12px 16px; color: #333; text-decoration: none; transition: background-color 0.2s ease; font-size: 14px; }
        .admin-nav a:hover { background: #F0F8F0; color: #006400; }
        .admin-nav a.active { background: #F0F8F0; color: #006400; font-weight: 800; border-bottom: 2px solid #228B22; }
        .admin-content { max-width: 1200px; margin: 18px auto; padding: 0 20px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; }
        .page-title { font-size: 28px; color: #006400; }
        .btn { display: inline-block; padding: 10px 16px; background: #228B22; color: white; text-decoration: none; border-radius: 6px; transition: background-color 0.2s ease; border: none; cursor: pointer; font-size: 14px; }
        .btn:hover { background: #006400; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #5a6268; }
        .alert { padding: 12px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .form-container { background: white; padding: 22px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); margin-bottom: 18px; }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; margin-bottom: 7px; font-weight: 600; color: #333; font-size: 13px; }
        .form-control { width: 100%; padding: 10px 12px; border: 2px solid #ddd; border-radius: 6px; font-size: 14px; transition: border-color 0.2s ease; }
        .form-control:focus { outline: none; border-color: #228B22; box-shadow: 0 0 0 3px rgba(34,139,34,0.10); }
        textarea.form-control { resize: vertical; min-height: 110px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .table-container { background: white; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); overflow: hidden; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 12px 12px; text-align: left; border-bottom: 1px solid #eee; vertical-align: top; font-size: 14px; }
        .table th { background: #F8F8F8; font-weight: 700; color: #333; font-size: 13px; text-transform: uppercase; letter-spacing: 0.4px; }
        .table tr:hover { background: #FAFAFA; }
        .table-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .status-badge { padding: 4px 8px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .status-active { background: #d4edda; color: #155724; }
        .status-inactive { background: #f8d7da; color: #721c24; }
        .status-published { background: #d4edda; color: #155724; }
        .status-draft { background: #fff3cd; color: #856404; }
        .image-preview { max-width: 100px; max-height: 60px; object-fit: cover; border-radius: 6px; border: 1px solid #eee; }
        @media (max-width: 768px) {
            .admin-container { flex-direction: column; gap: 12px; }
            .admin-nav ul { flex-direction: column; }
            .admin-nav li { border-right: none; border-bottom: 1px solid #ddd; }
            .page-header { flex-direction: column; align-items: flex-start; }
            .form-row { grid-template-columns: 1fr; }
            .table-container { overflow-x: auto; }
        }
    </style>
</head>
<body>
<header class="admin-header">
    <div class="admin-container">
        <div class="admin-brand">
            <img src="../uploads/LOGO/drd-logo.png" alt="DRD" onerror="this.style.display='none';">
            <div class="admin-logo">DRD Admin Panel</div>
        </div>
        <div class="admin-user">
            <span><?php echo isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : ''; ?></span>
            <a href="logout.php" class="btn btn-danger">Logout</a>
            <a href="profile.php" class="profile-icon" title="Profile" aria-label="Profile">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
    </div>
</header>
<nav class="admin-nav">
    <div class="admin-container">
        <ul>
            <li><a href="dashboard.php" class="<?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a></li>
            <li><a href="carousel.php" class="<?php echo $current_page === 'carousel.php' ? 'active' : ''; ?>">Carousel</a></li>
            <li><a href="news.php" class="<?php echo $current_page === 'news.php' ? 'active' : ''; ?>">News</a></li>
            <li><a href="cards.php" class="<?php echo $current_page === 'cards.php' ? 'active' : ''; ?>">Essential Cards</a></li>
            <li><a href="milestones.php" class="<?php echo $current_page === 'milestones.php' ? 'active' : ''; ?>">Milestones</a></li>
            <li><a href="bulletins.php" class="<?php echo $current_page === 'bulletins.php' ? 'active' : ''; ?>">Announcements</a></li>
            <li><a href="posters.php" class="<?php echo $current_page === 'posters.php' ? 'active' : ''; ?>">Posters</a></li>
            <li><a href="accomplishments.php" class="<?php echo $current_page === 'accomplishments.php' ? 'active' : ''; ?>">Accomplishments</a></li>
            <li><a href="agro-bio.php" class="<?php echo $current_page === 'agro-bio.php' ? 'active' : ''; ?>">Agro-Biosystem</a></li>
            <li><a href="research_categories.php" class="<?php echo $current_page === 'research_categories.php' ? 'active' : ''; ?>">Researches</a></li>
        </ul>
    </div>
</nav>
<div class="admin-content">
