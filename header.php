<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department of Research and Development - DRD</title>
    <link rel="stylesheet" href="/drd/css/style.css">
    <link rel="icon" href="/drd/uploads/LOGO/drd-logo.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/drd/uploads/LOGO/drd-logo.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/drd/uploads/LOGO/drd-logo.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/drd/uploads/LOGO/drd-logo.png">
</head>
<body style="background-image: url('/drd/uploads/WEB-BG/BG4.jpg') !important; background-repeat: no-repeat !important; background-position: center center !important; background-attachment: fixed !important; background-size: cover !important;">
    <!-- Header -->
    <header class="header">
        <div class="header-container">
            <div class="header-left">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
                <a href="/drd/index.php" class="logo" style="text-decoration:none;">
                    <img src="/drd/uploads/LOGO/drd-logo.png" alt="Department of Research and Development" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                    <span class="logo-text" style="display:none;">TAU</span>
                    <div class="logo-title">
                        <div class="logo-title-main">Tarlac Agricultural University</div>
                        <div class="logo-title-sub">Department of Research and Development</div>
                    </div>
                </a>
            </div>
            
            <div class="header-right">
                <nav class="main-nav">
                    <ul class="nav-menu">
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle">News Feeds</a>
                            <ul class="dropdown-menu">
                                <li><a href="/drd/header_comp/news.php">Latest News</a></li>
                                <li><a href="/drd/header_comp/archives.php">News Archives</a></li>
                                <li><a href="/drd/header_comp/announcements.php">Announcements</a></li>
                            </ul>
                        </li>
                        
                        <li class="nav-item">
                            <a href="/drd/search.php" class="nav-link">Search Articles</a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="/drd/header_comp/technologies.php" class="nav-link">Technologies</a>
                        </li>
                        
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle">Highlights</a>
                            <ul class="dropdown-menu">
                                <li><a href="/drd/header_comp/accomplishments.php">Accomplishments</a></li>
                                <li><a href="/drd/header_comp/quick-stats.php">Quick Stats</a></li>
                                <li><a href="/drd/header_comp/achievements.php">Achievements</a></li>
                            </ul>
                        </li>
                        
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle">Centers</a>
                            <ul class="dropdown-menu">
                                <li><a href="/drd/header_comp/center.php?c=rkmc">RKMC</a></li>
                                <li><a href="/drd/header_comp/center.php?c=rrtc">RRTC</a></li>
                                <li><a href="/drd/header_comp/center.php?c=ccocrabl">CCOCRABL</a></li>
                                <li><a href="/drd/header_comp/center.php?c=arec">AREC</a></li>
                                <li><a href="/drd/header_comp/center.php?c=brtc">BRTC</a></li>
                                <li><a href="/drd/header_comp/center.php?c=itso">ITSO</a></li>
                                <li><a href="/drd/header_comp/center.php?c=smart">SMART</a></li>
                                <li><a href="/drd/header_comp/center.php?c=reo">REO</a></li>
                            </ul>
                        </li>
                        
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle">Services</a>
                            <ul class="dropdown-menu">
                                <li><a href="/drd/header_comp/service.php?s=rkmc">RKMC</a></li>
                                <li><a href="/drd/header_comp/service.php?s=rrtc">RRTC</a></li>
                                <li><a href="/drd/header_comp/service.php?s=ccocrabl">CCOCRABL</a></li>
                                <li><a href="/drd/header_comp/service.php?s=arec">AREC</a></li>
                                <li><a href="/drd/header_comp/service.php?s=brtc">BRTC</a></li>
                                <li><a href="/drd/header_comp/service.php?s=itso">ITSO</a></li>
                                <li><a href="/drd/header_comp/service.php?s=smart">SMART</a></li>
                                <li><a href="/drd/header_comp/service.php?s=reo">REO</a></li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <div class="content-wrapper">
