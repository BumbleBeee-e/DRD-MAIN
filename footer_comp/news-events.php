<?php
require_once '../functions.php';

$latestNews = getLatestNews(6);
$bulletins = getBulletins(6);
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>News & Events</span>
    </div>
    <h1 class="page-title">News & Events</h1>
    <p class="page-subtitle">A consolidated view of DRD updates—news posts, announcements, and relevant highlights.</p>
</div>

<div class="page-card">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:linear-gradient(135deg, rgba(15,122,42,.10), rgba(11,59,24,.14));">
            <div style="font-weight:900;color:#0f2a0f;">Navigate</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Use the dedicated pages below for detailed browsing and archives.</div>
            <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
                <a class="btn" href="news.php">Latest News</a>
                <a class="btn btn-secondary" href="archives.php">News Archives</a>
                <a class="btn btn-secondary" href="announcements.php">Announcements</a>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">Search</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Looking for a specific update or keyword? Use Search Articles to find local posts and direct web links.</div>
            <div style="margin-top:12px;"><a class="btn" href="search.php">Search Articles</a></div>
        </div>
    </div>

    <div style="margin-top:18px;display:grid;grid-template-columns:1.2fr .8fr;gap:12px;align-items:start;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="display:flex;justify-content:space-between;gap:10px;align-items:center;flex-wrap:wrap;">
                <div style="font-weight:900;color:#0f2a0f;">Recent News</div>
                <a class="btn btn-secondary" href="news.php">View All</a>
            </div>
            <?php if (!empty($latestNews)): ?>
                <div style="margin-top:12px;display:flex;flex-direction:column;gap:10px;">
                    <?php foreach ($latestNews as $n): ?>
                        <a href="news-detail.php?id=<?php echo intval($n['id']); ?>" style="text-decoration:none;">
                            <div style="border:1px solid #f0f0f0;border-radius:14px;padding:14px;">
                                <div class="meta-row">
                                    <?php if (!empty($n['published_date'])): ?>
                                        <span class="meta-pill"><?php echo htmlspecialchars(format_date($n['published_date'])); ?></span>
                                    <?php endif; ?>
                                    <span class="meta-pill">News</span>
                                </div>
                                <div style="font-weight:900;color:#006400;margin-top:8px;line-height:1.3;">
                                    <?php echo htmlspecialchars($n['title']); ?>
                                </div>
                                <div class="muted" style="margin-top:8px;line-height:1.6;">
                                    <?php echo htmlspecialchars(truncate_text(strip_tags($n['excerpt'] ?? $n['content']), 130)); ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="muted" style="margin-top:10px;">No news available at the moment.</div>
            <?php endif; ?>
        </div>

        <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:#ffffff;">
            <div style="display:flex;justify-content:space-between;gap:10px;align-items:center;flex-wrap:wrap;">
                <div style="font-weight:900;color:#0f2a0f;">Announcements</div>
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="announcements.php">View All</a>
            </div>
            <?php if (!empty($bulletins)): ?>
                <div style="margin-top:12px;display:flex;flex-direction:column;gap:10px;">
                    <?php foreach ($bulletins as $b): ?>
                        <div style="border:1px solid #f0f0f0;border-radius:14px;padding:14px;">
                            <div class="meta-row">
                                <?php if (!empty($b['published_date'])): ?>
                                    <span class="meta-pill"><?php echo htmlspecialchars(format_date($b['published_date'])); ?></span>
                                <?php endif; ?>
                                <span class="meta-pill">Announcement</span>
                            </div>
                            <div style="font-weight:900;color:#006400;margin-top:8px;line-height:1.3;">
                                <?php echo htmlspecialchars($b['title']); ?>
                            </div>
                            <div class="muted" style="margin-top:8px;line-height:1.6;">
                                <?php echo htmlspecialchars(truncate_text(strip_tags($b['content']), 120)); ?>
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
                <div class="muted" style="margin-top:10px;">No announcements available at the moment.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
