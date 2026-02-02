<?php
require_once '../functions.php';

$bulletins = getBulletins(50);
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>Announcements</span>
    </div>
    <h1 class="page-title">Announcements</h1>
    <p class="page-subtitle">Official updates and public notices from the Department of Research and Development.</p>
</div>

<div class="page-card">
    <?php if (!empty($bulletins)): ?>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <?php foreach ($bulletins as $b): ?>
                <div style="padding:14px;border:1px solid #eee;border-radius:12px;">
                    <div class="meta-row">
                        <?php if (!empty($b['published_date'])): ?>
                            <span class="meta-pill"><?php echo htmlspecialchars(format_date($b['published_date'])); ?></span>
                        <?php endif; ?>
                        <span class="meta-pill">Announcement</span>
                    </div>
                    <div style="font-weight:900;color:#006400;font-size:16px;">
                        <?php echo htmlspecialchars($b['title']); ?>
                    </div>
                    <div class="muted" style="margin-top:6px;">
                        <?php echo htmlspecialchars(truncate_text(strip_tags($b['content']), 250)); ?>
                    </div>
                    <?php if (!empty($b['file_url'])): ?>
                        <div style="margin-top:12px;">
                            <a class="btn btn-secondary" href="<?php echo htmlspecialchars(upload_url($b['file_url'])); ?>" target="_blank">Download</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="muted">No announcements available at the moment.</div>
    <?php endif; ?>
</div>

<?php include '../footer.php'; ?>
