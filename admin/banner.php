<?php
/**
 * Reusable Agro-Bio Banner Component
 * Include this file in any admin page to add the agro-bio banner design
 * 
 * Usage:
 * <?php
 * $banner_title = "Your Page Title";
 * $banner_description = "Your page description";
 * $banner_stats = [
 *     ['number' => $count, 'label' => 'Total Items'],
 *     ['number' => $active, 'label' => 'Active'],
 *     ['number' => $recent, 'label' => 'Recent'],
 *     ['number' => '100%', 'label' => 'Quality']
 * ];
 * include 'banner.php';
 * ?>
 */

// Default values if not provided
$banner_title = $banner_title ?? 'Management';
$banner_description = $banner_description ?? 'Manage content and settings';
$banner_stats = $banner_stats ?? [
    ['number' => '0', 'label' => 'Total Items'],
    ['number' => '0', 'label' => 'Active'],
    ['number' => '0', 'label' => 'Recent'],
    ['number' => '100%', 'label' => 'Quality']
];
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
</style>

<div class="agro-bio-header">
    <h1><?php echo htmlspecialchars($banner_title); ?></h1>
    <p><?php echo htmlspecialchars($banner_description); ?></p>
    
    <div class="stats-overview">
        <?php foreach ($banner_stats as $stat): ?>
            <div class="stat-item">
                <div class="stat-number"><?php echo htmlspecialchars($stat['number']); ?></div>
                <div class="stat-label"><?php echo htmlspecialchars($stat['label']); ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
