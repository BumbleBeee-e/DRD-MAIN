<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <a href="../services.php">Services</a> / <span>Data Analysis</span>
    </div>
    <h1 class="page-title">Data Analysis</h1>
    <p class="page-subtitle">Support for responsible data handling, statistical analysis, and evidence-based reporting.</p>
</div>

<div class="page-card">
    <div style="display:grid;grid-template-columns:repeat(2, minmax(0, 1fr));gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">Scope</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">We assist with data preparation, validation, analysis, and visualization to support research conclusions and reporting.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">Tools</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Guidance on software, statistical methods, and reproducible workflows.</div>
        </div>
    </div>

    <div style="margin-top:18px;display:grid;grid-template-columns:repeat(4, minmax(0, 1fr));gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:linear-gradient(135deg, rgba(15,122,42,.08), rgba(11,59,24,.12));">
            <div class="meta-row"><span class="meta-pill">1</span></div>
            <div style="font-weight:900;color:#006400;margin-top:10px;">Data Cleaning</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Prepare and validate datasets.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:linear-gradient(135deg, rgba(15,122,42,.08), rgba(11,59,24,.12));">
            <div class="meta-row"><span class="meta-pill">2</span></div>
            <div style="font-weight:900;color:#006400;margin-top:10px;">Statistical Tests</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Select and apply appropriate methods.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:linear-gradient(135deg, rgba(15,122,42,.08), rgba(11,59,24,.12));">
            <div class="meta-row"><span class="meta-pill">3</span></div>
            <div style="font-weight:900;color:#006400;margin-top:10px;">Visualization</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Create clear charts and tables.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:linear-gradient(135deg, rgba(15,122,42,.08), rgba(11,59,24,.12));">
            <div class="meta-row"><span class="meta-pill">4</span></div>
            <div style="font-weight:900;color:#006400;margin-top:10px;">Reporting</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Document analysis for reproducibility.</div>
        </div>
    </div>

    <div style="margin-top:22px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">Request Support</div>
        <div class="muted" style="margin-top:8px;line-height:1.7;">Provide a brief description of your data and analysis needs.</div>
        <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="mailto:drdoffice@tau.edu?subject=Data Analysis Support Request">Request Support</a>
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="/drd/search.php?q=data">Search Data Articles</a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
