<?php
require_once '../functions.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$news = $id > 0 ? getNewsById($id) : null;

if (!$news) {
    http_response_code(404);
}
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <a href="../header_comp/news.php">News</a> / <span><?php echo $news ? htmlspecialchars(truncate_text($news['title'], 60)) : 'Not Found'; ?></span>
    </div>
    <h1 class="page-title"><?php echo $news ? htmlspecialchars($news['title']) : 'News Article Not Found'; ?></h1>
    <?php if ($news): ?>
        <p class="page-subtitle">
            <?php if (!empty($news['published_date'])): ?>
                <?php echo htmlspecialchars(format_date($news['published_date'])); ?>
            <?php endif; ?>
            <?php if (!empty($news['author'])): ?>
                <span class="muted">&nbsp;•&nbsp;<?php echo htmlspecialchars($news['author']); ?></span>
            <?php endif; ?>
        </p>
    <?php endif; ?>
</div>

<?php if ($news): ?>
    <div class="page-grid">
        <article class="page-card">
            <?php if (!empty($news['image_url'])): ?>
                <img src="<?php echo asset_url($news['image_url']); ?>" alt="<?php echo htmlspecialchars($news['title']); ?>" style="width:100%;max-height:420px;object-fit:cover;border-radius:10px;display:block;margin-bottom:16px;" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <div style="width:100%;max-height:420px;background:#F0F8F0;border-radius:10px;display:none;margin-bottom:16px;">
                    <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#999;font-size:14px;">Image Failed to Load</div>
                </div>
            <?php else: ?>
                <div style="width:100%;max-height:420px;background:#F0F8F0;border-radius:10px;margin-bottom:16px;">
                    <div style="display:flex;align-items:center;justify-content-center;height:100%;color:#999;font-size:14px;">No Image Available</div>
                </div>
            <?php endif; ?>

            <div style="font-size:15px;line-height:1.9;">
                <?php echo nl2br(htmlspecialchars($news['content'])); ?>
            </div>
        </article>

        <aside class="page-card">
            <div style="font-size:16px;font-weight:800;color:#006400;margin-bottom:12px;">More News</div>
            <?php $more = getLatestNews(8); ?>
            <?php if (!empty($more)): ?>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <?php foreach ($more as $item): ?>
                        <?php if (intval($item['id']) === intval($news['id'])) continue; ?>
                        <a href="news-detail.php?id=<?php echo intval($item['id']); ?>" style="text-decoration:none;">
                            <div style="padding:12px;border:1px solid #eee;border-radius:10px;">
                                <div style="font-weight:800;color:#006400;">
                                    <?php echo htmlspecialchars(truncate_text($item['title'], 60)); ?>
                                </div>
                                <?php if (!empty($item['published_date'])): ?>
                                    <div class="muted" style="font-size:12px;margin-top:6px;">
                                        <?php echo htmlspecialchars(format_date($item['published_date'])); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="muted">No additional news available.</div>
            <?php endif; ?>

            <div style="margin-top:14px;">
                <a class="btn btn-secondary" href="../header_comp/news.php">Back to News</a>
            </div>
        </aside>
    </div>
<?php else: ?>
    <div class="page-card">
        <div class="muted">The requested article does not exist or may have been unpublished.</div>
        <div style="margin-top:14px;">
            <a class="btn btn-secondary" href="../header_comp/news.php">Back to News</a>
        </div>
    </div>
<?php endif; ?>

<?php include '../footer.php'; ?>
