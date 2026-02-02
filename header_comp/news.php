<?php
require_once '../functions.php';

$newsList = getLatestNews(60);
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>Latest News</span>
    </div>
    <h1 class="page-title">Latest News</h1>
    <p class="page-subtitle">Stay updated with our latest research activities, announcements, and achievements.</p>
</div>

<div class="page-card">
    <?php if (!empty($newsList)): ?>
        <div class="list-grid">
            <?php foreach ($newsList as $news): ?>
                <div class="list-item">
                    <a href="news-detail.php?id=<?php echo intval($news['id']); ?>" style="display:block;">
                        <?php if (!empty($news['image_url'])): ?>
                            <img src="<?php echo asset_url($news['image_url']); ?>" alt="<?php echo htmlspecialchars($news['title']); ?>" style="width:100%;height:180px;object-fit:cover;display:block;" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <div style="width:100%;height:180px;background:#F0F8F0;display:none;">
                                <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#999;font-size:12px;">Image Failed to Load</div>
                            </div>
                        <?php else: ?>
                            <div style="width:100%;height:180px;background:#F0F8F0;">
                                <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#999;font-size:12px;">No Image Available</div>
                            </div>
                        <?php endif; ?>
                    </a>
                    <div class="list-item-body">
                        <div class="meta-row">
                            <?php if (!empty($news['published_date'])): ?>
                                <span class="meta-pill"><?php echo htmlspecialchars(format_date($news['published_date'])); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($news['author'])): ?>
                                <span class="muted" style="font-size:13px;">By <?php echo htmlspecialchars($news['author']); ?></span>
                            <?php endif; ?>
                        </div>
                        <h2 class="list-item-title">
                            <a href="news-detail.php?id=<?php echo intval($news['id']); ?>"><?php echo htmlspecialchars($news['title']); ?></a>
                        </h2>
                        <div class="muted" style="font-size:14px;">
                            <?php
                            $excerpt = !empty($news['excerpt']) ? $news['excerpt'] : truncate_text(strip_tags($news['content']), 160);
                            echo htmlspecialchars($excerpt);
                            ?>
                        </div>
                        <div style="margin-top:14px;">
                            <a class="btn btn-primary" href="news-detail.php?id=<?php echo intval($news['id']); ?>">Read More</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="muted">No news articles are available at the moment.</div>
    <?php endif; ?>
</div>

<?php include '../footer.php'; ?>
