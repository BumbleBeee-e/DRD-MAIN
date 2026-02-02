<?php
require_once '../db.php';
require_once '../functions.php';
require_once 'activity_functions.php';

// Require admin login
require_admin_login();

// Get current admin user
$current_admin = get_current_admin();

// Get statistics for dashboard
$database = new Database();
$db = $database->getConnection();

// Count records in each table
$stats = [
    'carousel' => 0,
    'news' => 0,
    'essential_cards' => 0,
    'milestones' => 0,
    'bulletins' => 0,
    'posters' => 0,
    'facilities' => 0,
    'centers' => 0,
    'services' => 0
];

foreach ($stats as $table => $count) {
    $query = "SELECT COUNT(*) as count FROM $table";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats[$table] = $result['count'];
}

// Get recent activity logs with undo capability
$recent_logs = get_recent_activities(15);

// Get activity statistics
$activity_stats = get_activity_stats();

$page_title = 'Dashboard';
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
    <h1>DRD Admin Dashboard</h1>
    <p>Manage digital research database, content management, and administrative operations</p>
    
    <div class="stats-overview">
        <div class="stat-item">
            <div class="stat-number"><?php echo array_sum($stats); ?></div>
            <div class="stat-label">Total Items</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo $stats['news']; ?></div>
            <div class="stat-label">News Articles</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo $stats['carousel']; ?></div>
            <div class="stat-label">Carousel Slides</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo $activity_stats['undoable_activities']; ?></div>
            <div class="stat-label">Recent Activities</div>
        </div>
    </div>
</div>

<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
    <a href="../index.php" class="btn btn-secondary" target="_blank">Open Website</a>
</div>

<?php echo display_messages(); ?>

<div class="kpi-grid" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:18px;">
    <div class="form-container" style="margin-bottom:0;padding:18px;">
        <div style="font-size:12px;color:#666;text-transform:uppercase;letter-spacing:0.4px;">Carousel</div>
        <div style="font-size:28px;font-weight:800;color:#006400;margin-top:6px;"><?php echo $stats['carousel']; ?></div>
        <div style="margin-top:10px;"><a class="btn" href="carousel.php">Manage</a></div>
    </div>
    <div class="form-container" style="margin-bottom:0;padding:18px;">
        <div style="font-size:12px;color:#666;text-transform:uppercase;letter-spacing:0.4px;">News</div>
        <div style="font-size:28px;font-weight:800;color:#006400;margin-top:6px;"><?php echo $stats['news']; ?></div>
        <div style="margin-top:10px;display:flex;gap:8px;flex-wrap:wrap;">
            <a class="btn" href="news.php">Manage</a>
            <a class="btn btn-secondary" href="news.php?action=add">Add</a>
        </div>
    </div>
    <div class="form-container" style="margin-bottom:0;padding:18px;">
        <div style="font-size:12px;color:#666;text-transform:uppercase;letter-spacing:0.4px;">Essential Cards</div>
        <div style="font-size:28px;font-weight:800;color:#006400;margin-top:6px;"><?php echo $stats['essential_cards']; ?></div>
        <div style="margin-top:10px;display:flex;gap:8px;flex-wrap:wrap;">
            <a class="btn" href="cards.php">Manage</a>
            <a class="btn btn-secondary" href="cards.php?action=add">Add</a>
        </div>
    </div>
    <div class="form-container" style="margin-bottom:0;padding:18px;">
        <div style="font-size:12px;color:#666;text-transform:uppercase;letter-spacing:0.4px;">Milestones</div>
        <div style="font-size:28px;font-weight:800;color:#006400;margin-top:6px;"><?php echo $stats['milestones']; ?></div>
        <div style="margin-top:10px;display:flex;gap:8px;flex-wrap:wrap;">
            <a class="btn" href="milestones.php">Manage</a>
            <a class="btn btn-secondary" href="milestones.php?action=add">Add</a>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:14px;align-items:start;">
    <div class="form-container" style="margin-bottom:0;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:12px;">
            <div style="font-size:16px;font-weight:800;color:#006400;">Content Management</div>
        </div>
        <div class="table-container" style="box-shadow:none;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Section</th>
                        <th style="width:120px;">Items</th>
                        <th style="width:240px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Bulletins</strong></td>
                        <td><?php echo $stats['bulletins']; ?></td>
                        <td><div class="table-actions"><a class="btn" href="bulletins.php">Manage</a><a class="btn btn-secondary" href="bulletins.php?action=add">Add</a></div></td>
                    </tr>
                    <tr>
                        <td><strong>Posters</strong></td>
                        <td><?php echo $stats['posters']; ?></td>
                        <td><div class="table-actions"><a class="btn" href="posters.php">Manage</a><a class="btn btn-secondary" href="posters.php?action=add">Add</a></div></td>
                    </tr>
                    <tr>
                        <td><strong>Facilities</strong></td>
                        <td><?php echo $stats['facilities']; ?></td>
                        <td><div class="table-actions"><a class="btn" href="facilities.php">Manage</a><a class="btn btn-secondary" href="facilities.php?action=add">Add</a></div></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="form-container" style="margin-bottom:0;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:12px;">
            <div style="font-size:16px;font-weight:800;color:#006400;">Recent Activity</div>
            <div style="display:flex;gap:8px;align-items:center;">
                <span style="font-size:12px;color:#666;">
                    <span style="color:#006400;font-weight:600;"><?php echo $activity_stats['undoable_activities']; ?></span> undoable
                </span>
                <button onclick="refreshActivity()" class="btn btn-secondary" style="padding:6px 12px;font-size:12px;">
                    Refresh
                </button>
            </div>
        </div>
        <div style="max-height:500px;overflow:auto;">
            <?php if (!empty($recent_logs)): ?>
                <?php foreach ($recent_logs as $log): ?>
                    <?php $can_undo = can_undo_activity($log['id']); ?>
                    <div style="padding:12px 0;border-bottom:1px solid #eee;<?php echo $can_undo ? 'background:#f8fff8;' : ''; ?>">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
                            <div style="flex:1;">
                                <div style="font-weight:800;color:#006400;font-size:13px;display:flex;align-items:center;gap:6px;">
                                    <?php echo htmlspecialchars(ucfirst($log['action'])); ?>
                                    <span style="font-size:11px;background:#e8f5e8;color:#006400;padding:2px 6px;border-radius:4px;text-transform:uppercase;">
                                        <?php echo htmlspecialchars($log['table_name']); ?>
                                    </span>
                                    <?php if ($log['undo_executed']): ?>
                                        <span style="font-size:11px;background:#ffe8e8;color:#d32f2f;padding:2px 6px;border-radius:4px;">
                                            Undone
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div style="color:#666;font-size:13px;margin-top:4px;">
                                    by <strong><?php echo htmlspecialchars($log['admin_username']); ?></strong>
                                    <?php if (!empty($log['details'])): ?>
                                        • <?php echo htmlspecialchars($log['details']); ?>
                                    <?php endif; ?>
                                </div>
                                <div style="color:#999;font-size:12px;margin-top:6px;">
                                    <?php echo date('M j, Y g:i A', strtotime($log['created_at'])); ?>
                                    <?php if ($log['undo_executed']): ?>
                                        • Undone by <?php echo htmlspecialchars($log['undo_executed_by']); ?> at <?php echo date('M j, Y g:i A', strtotime($log['undo_executed'])); ?>
                                    <?php elseif ($can_undo): ?>
                                        • <span style="color:#006400;font-weight:600;">Can be undone</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if ($can_undo): ?>
                                <div style="display:flex;flex-direction:column;gap:4px;">
                                    <button onclick="undoActivity(<?php echo $log['id']; ?>)" 
                                            class="btn btn-primary" 
                                            style="padding:6px 12px;font-size:11px;white-space:nowrap;"
                                            id="undo-btn-<?php echo $log['id']; ?>">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline-block;margin-right:4px;vertical-align:middle;">
                                            <path d="M3 7v6h6"></path>
                                            <path d="M21 17a9 9 0 00-9-9 9 9 0 00-6 2.3L3 13"></path>
                                            <path d="M3 13l6-6 4 4"></path>
                                        </svg>
                                        Undo
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align:center;padding:40px;color:#666;">
                    <div style="font-size:48px;margin-bottom:16px;">📋</div>
                    <div style="font-weight:600;margin-bottom:8px;">No recent activity</div>
                    <div style="font-size:14px;">Activity will appear here when you make changes</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
function undoActivity(activityId) {
    if (!confirm('Are you sure you want to undo this action? This will restore the previous state.')) {
        return;
    }
    
    const btn = document.getElementById('undo-btn-' + activityId);
    const originalText = btn.innerHTML;
    
    // Show loading state
    btn.disabled = true;
    btn.innerHTML = '<span style="display:inline-block;width:12px;height:12px;border:2px solid #fff;border-top:2px solid transparent;border-radius:50%;animation:spin 1s linear infinite;"></span> Undoing...';
    
    // Send AJAX request
    fetch('undo_action.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            activity_id: activityId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success
            btn.innerHTML = '✓ ' + data.message;
            btn.className = 'btn';
            btn.style.background = '#4caf50';
            btn.style.color = 'white';
            
            // Refresh activity after a short delay
            setTimeout(() => {
                refreshActivity();
            }, 2000);
        } else {
            // Show error
            btn.innerHTML = '✗ ' + data.message;
            btn.className = 'btn';
            btn.style.background = '#f44336';
            btn.style.color = 'white';
            
            // Restore button after error
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = originalText;
                btn.className = 'btn btn-primary';
                btn.style.background = '';
                btn.style.color = '';
            }, 3000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        btn.innerHTML = '✗ Error occurred';
        btn.className = 'btn';
        btn.style.background = '#f44336';
        btn.style.color = 'white';
        
        // Restore button after error
        setTimeout(() => {
            btn.disabled = false;
            btn.innerHTML = originalText;
            btn.className = 'btn btn-primary';
            btn.style.background = '';
            btn.style.color = '';
        }, 3000);
    });
}

function refreshActivity() {
    // Reload the page to refresh activity
    window.location.reload();
}

// Add CSS animation for loading spinner
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
`;
document.head.appendChild(style);
</script>
