<?php
require_once '../functions.php';

$newsList = getLatestNews(200);
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <a href="../header_comp/news.php">News</a> / <span>Archives</span>
    </div>
    <h1 class="page-title">News Archives</h1>
    <p class="page-subtitle">Browse older news posts in one place.</p>
</div>

<div class="page-card">
    <?php if (!empty($newsList)): ?>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <?php foreach ($newsList as $news): ?>
                <a href="../header_comp/news-detail.php?id=<?php echo intval($news['id']); ?>" style="text-decoration:none;">
                    <div style="padding:14px;border:1px solid #eee;border-radius:12px;display:flex;justify-content:space-between;gap:12px;align-items:flex-start;">
                        <div>
                            <div style="font-weight:900;color:#006400;">
                                <?php echo htmlspecialchars($news['title']); ?>
                            </div>
                            <div class="muted" style="margin-top:6px;">
                                <?php
                                $excerpt = !empty($news['excerpt']) ? $news['excerpt'] : truncate_text(strip_tags($news['content']), 140);
                                echo htmlspecialchars($excerpt);
                                ?>
                            </div>
                        </div>
                        <div style="min-width:160px;text-align:right;">
                            <?php if (!empty($news['published_date'])): ?>
                                <span class="meta-pill"><?php echo htmlspecialchars(format_date($news['published_date'])); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="muted">No archived news available yet.</div>
    <?php endif; ?>
</div>

<?php include '../footer.php'; ?>
