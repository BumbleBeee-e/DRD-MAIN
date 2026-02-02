<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>Sitemap</span>
    </div>
    <h1 class="page-title">Sitemap</h1>
    <p class="page-subtitle">A structured overview of all pages and sections on the DRD website.</p>
</div>

<div class="page-card">
    <div style="display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Main</div>
            <div style="margin-top:10px;display:flex;flex-direction:column;gap:8px;">
                <a href="/drd/index.php" style="color:#006400;">Home</a>
                <a href="/drd/search.php" style="color:#006400;">Search Articles</a>
                <a href="/drd/technologies.php" style="color:#006400;">Technologies</a>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">News & Events</div>
            <div style="margin-top:10px;display:flex;flex-direction:column;gap:8px;">
                <a href="/drd/news.php" style="color:#006400;">Latest News</a>
                <a href="/drd/news-detail.php" style="color:#006400;">News Detail</a>
                <a href="/drd/archives.php" style="color:#006400;">News Archives</a>
                <a href="/drd/announcements.php" style="color:#006400;">Announcements</a>
                <a href="/drd/news-events.php" style="color:#006400;">News & Events</a>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Quick Links</div>
            <div style="margin-top:10px;display:flex;flex-direction:column;gap:8px;">
                <a href="/drd/sidebar_comp/research-portal.php" style="color:#006400;">Research Portal</a>
                <a href="/drd/sidebar_comp/student-resources.php" style="color:#006400;">Student Resources</a>
                <a href="/drd/sidebar_comp/faculty-resources.php" style="color:#006400;">Faculty Resources</a>
                <a href="/drd/sidebar_comp/researchers.php" style="color:#006400;">Researchers</a>
                <a href="/drd/sidebar_comp/map.php" style="color:#006400;">Campus Map</a>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Services</div>
            <div style="margin-top:10px;display:flex;flex-direction:column;gap:8px;">
                <a href="/drd/service-research-consultation.php" style="color:#006400;">Research Consultation</a>
                <a href="/drd/service-data-analysis.php" style="color:#006400;">Data Analysis</a>
                <a href="/drd/service-training-programs.php" style="color:#006400;">Training Programs</a>
                <a href="/drd/service-grant-writing-support.php" style="color:#006400;">Grant Writing Support</a>
                <a href="/drd/service-technology-transfer.php" style="color:#006400;">Technology Transfer</a>
                <a href="/drd/service-collaboration.php" style="color:#006400;">Collaboration</a>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Centers</div>
            <div style="margin-top:10px;display:flex;flex-direction:column;gap:8px;">
                <a href="/drd/center.php?slug=rkmc" style="color:#006400;">RKMC</a>
                <a href="/drd/center.php?slug=rrtc" style="color:#006400;">RRTC</a>
                <a href="/drd/center.php?slug=ccocrabl" style="color:#006400;">CCOCRABL</a>
                <a href="/drd/center.php?slug=arec" style="color:#006400;">AREC</a>
                <a href="/drd/center.php?slug=brtc" style="color:#006400;">BRTC</a>
                <a href="/drd/center.php?slug=itso" style="color:#006400;">ITSO</a>
                <a href="/drd/center.php?slug=smart" style="color:#006400;">SMART</a>
                <a href="/drd/center.php?slug=reo" style="color:#006400;">REO</a>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Services (Slugs)</div>
            <div style="margin-top:10px;display:flex;flex-direction:column;gap:8px;">
                <a href="/drd/service.php?slug=itso" style="color:#006400;">ITSO</a>
                <a href="/drd/service.php?slug=reo" style="color:#006400;">REO</a>
            </div>
        </div>
    </div>

    <div style="margin-top:22px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">Policies</div>
        <div style="margin-top:10px;display:flex;gap:20px;flex-wrap:wrap;">
            <a href="/drd/footer_comp/privacy.php" style="color:#006400;">Privacy Policy</a>
            <a href="/drd/footer_comp/terms.php" style="color:#006400;">Terms of Service</a>
            <a href="/drd/footer_comp/accessibility.php" style="color:#006400;">Accessibility</a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
