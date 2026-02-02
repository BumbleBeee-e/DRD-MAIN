<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<?php
$centers = [
    ['slug' => 'rkmc', 'title' => 'RKMC', 'desc' => 'Knowledge management and research support coordination.'],
    ['slug' => 'rrtc', 'title' => 'RRTC', 'desc' => 'Research readiness, tracking, and technical coordination.'],
    ['slug' => 'ccocrabl', 'title' => 'CCOCRABL', 'desc' => 'Center coordination for collaborative research and learning initiatives.'],
    ['slug' => 'arec', 'title' => 'AREC', 'desc' => 'Applied research and extension coordination for field adoption.'],
    ['slug' => 'brtc', 'title' => 'BRTC', 'desc' => 'Business and resource technology initiatives and capacity building.'],
    ['slug' => 'itso', 'title' => 'ITSO', 'desc' => 'Intellectual property and technology transfer support services.'],
    ['slug' => 'smart', 'title' => 'SMART', 'desc' => 'Strategic monitoring, analytics, and reporting for projects and outputs.'],
    ['slug' => 'reo', 'title' => 'REO', 'desc' => 'Research ethics and operational guidance for compliance and quality.'],
];
?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>Research Centers</span>
    </div>
    <h1 class="page-title">Research Centers</h1>
    <p class="page-subtitle">Explore centers and offices that support TAU research, development, extension, and knowledge transfer.</p>
</div>

<div class="page-card">
    <div style="display:flex;justify-content:space-between;gap:14px;align-items:flex-start;flex-wrap:wrap;">
        <div style="min-width:260px;flex:1;">
            <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Directory</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Select a center to view its dedicated page with key functions, highlights, and navigation.</div>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="services.php">View Services</a>
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="search.php">Search Articles</a>
        </div>
    </div>

    <div style="margin-top:16px;display:grid;grid-template-columns:repeat(4, minmax(0, 1fr));gap:12px;">
        <?php foreach ($centers as $c): ?>
            <?php
            $modalBody = '<p><strong>' . htmlspecialchars($c['title'], ENT_QUOTES) . '</strong></p>'
                . '<p>' . htmlspecialchars($c['desc'], ENT_QUOTES) . '</p>'
                . '<p><strong>Open:</strong> center.php?slug=' . htmlspecialchars($c['slug'], ENT_QUOTES) . '</p>';
            ?>
            <a href="center.php?slug=<?php echo htmlspecialchars($c['slug']); ?>" style="text-decoration:none;">
                <div style="border:1px solid #eee;border-radius:16px;padding:16px;height:100%;background:linear-gradient(180deg, rgba(255,255,255,1), rgba(15,122,42,.04));">
                    <div class="meta-row">
                        <span class="meta-pill">Center</span>
                        <span class="meta-pill"><?php echo htmlspecialchars(strtoupper($c['slug'])); ?></span>
                    </div>
                    <div style="font-weight:900;color:#006400;font-size:18px;margin-top:10px;">
                        <?php echo htmlspecialchars($c['title']); ?>
                    </div>
                    <div class="muted" style="margin-top:8px;line-height:1.6;">
                        <?php echo htmlspecialchars($c['desc']); ?>
                    </div>
                    <div style="margin-top:12px;display:flex;justify-content:space-between;gap:10px;align-items:center;">
                        <span class="muted" style="font-size:12px;">View center page</span>
                        <span class="meta-pill">Open</span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

    <div style="margin-top:22px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">Need help selecting a center?</div>
        <div class="muted" style="margin-top:8px;line-height:1.7;">Use the Search page and open Direct Links for your keyword. You may also browse Services for structured support.</div>
        <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="/drd/search.php">Search</a>
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="/drd/services.php">Services</a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
