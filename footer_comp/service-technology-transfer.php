<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <a href="../services.php">Services</a> / <span>Technology Transfer</span>
    </div>
    <h1 class="page-title">Technology Transfer</h1>
    <p class="page-subtitle">Guidance and support for moving research outputs and innovations toward adoption, commercialization, or public use.</p>
</div>

<div class="page-card">
    <div style="border-radius:16px;padding:18px;background:linear-gradient(135deg, rgba(15,122,42,.12), rgba(11,59,24,.18));">
        <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Transfer Pathways</div>
        <div class="muted" style="margin-top:8px;line-height:1.7;">From prototype to practice, we help document, protect, and package technologies for stakeholders, partners, and end-users.</div>
    </div>

    <div style="margin-top:18px;display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">IP Readiness</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Initial screening and documentation for protection.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Pilot Testing</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Field validation with target users and feedback loops.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Packaging</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Manuals, training, and adoption guides.</div>
        </div>
    </div>

    <div style="margin-top:22px;display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">Adoption Support</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Facilitate connections with pilot users and partners for scaling.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">Commercialization</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Guidance on pathways to market or public deployment.</div>
        </div>
    </div>

    <div style="margin-top:22px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">Start a Transfer</div>
        <div class="muted" style="margin-top:8px;line-height:1.7;">Provide a brief description of your innovation and intended use.</div>
        <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="mailto:drdoffice@tau.edu?subject=Technology Transfer Inquiry">Start Transfer</a>
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="/drd/service.php?slug=itso">View ITSO</a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
