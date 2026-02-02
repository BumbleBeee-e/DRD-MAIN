<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <a href="../services.php">Services</a> / <span>Collaboration</span>
    </div>
    <h1 class="page-title">Collaboration</h1>
    <p class="page-subtitle">Facilitating partnerships and coordination for joint research, extension, and innovation projects.</p>
</div>

<div class="page-card">
    <div style="display:grid;grid-template-columns:1.2fr .8fr;gap:12px;align-items:start;">
        <div>
            <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Partnership Types</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">We connect TAU units with external partners, agencies, and communities to implement collaborative projects aligned with institutional goals.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">Coordination</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Supports MOUs, joint proposals, and project management across partners.</div>
        </div>
    </div>

    <div style="margin-top:18px;display:grid;grid-template-columns:repeat(4, minmax(0, 1fr));gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div class="meta-row"><span class="meta-pill">1</span></div>
            <div style="font-weight:900;color:#006400;margin-top:10px;">Partner Identification</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Map stakeholders and align interests.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div class="meta-row"><span class="meta-pill">2</span></div>
            <div style="font-weight:900;color:#006400;margin-top:10px;">Joint Planning</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Co-design activities and deliverables.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div class="meta-row"><span class="meta-pill">3</span></div>
            <div style="font-weight:900;color:#006400;margin-top:10px;">Implementation</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Coordinate execution and monitoring.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div class="meta-row"><span class="meta-pill">4</span></div>
            <div style="font-weight:900;color:#006400;margin-top:10px;">Reporting</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Document outcomes and lessons.</div>
        </div>
    </div>

    <div style="margin-top:22px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">Propose a Collaboration</div>
        <div class="muted" style="margin-top:8px;line-height:1.7;">Share your idea, potential partners, and intended impact.</div>
        <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="mailto:drdoffice@tau.edu?subject=Collaboration Proposal">Propose Collaboration</a>
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="/drd/footer_comp/centers.php">View Centers</a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
