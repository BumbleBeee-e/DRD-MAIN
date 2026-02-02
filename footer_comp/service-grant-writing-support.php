<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <a href="../services.php">Services</a> / <span>Grant Writing Support</span>
    </div>
    <h1 class="page-title">Grant Writing Support</h1>
    <p class="page-subtitle">Assistance in preparing competitive proposals, budgets, and compliance documentation for funding opportunities.</p>
</div>

<div class="page-card">
    <div style="display:grid;grid-template-columns:1.2fr .8fr;gap:12px;align-items:start;">
        <div>
            <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Support Areas</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">We help with proposal structuring, narrative drafting, budget preparation, and compliance requirements to improve competitiveness and alignment with funding agency guidelines.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">Eligibility</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Open to TAU faculty, researchers, and partners preparing external or internal grant applications.</div>
        </div>
    </div>

    <div style="margin-top:18px;display:grid;grid-template-columns:repeat(4, minmax(0, 1fr));gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div class="meta-row"><span class="meta-pill">1</span></div>
            <div style="font-weight:900;color:#006400;margin-top:10px;">Concept Review</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Align idea with funding priorities.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div class="meta-row"><span class="meta-pill">2</span></div>
            <div style="font-weight:900;color:#006400;margin-top:10px;">Narrative Draft</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Structure and write the proposal.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div class="meta-row"><span class="meta-pill">3</span></div>
            <div style="font-weight:900;color:#006400;margin-top:10px;">Budget Prep</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Prepare and justify costs.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div class="meta-row"><span class="meta-pill">4</span></div>
            <div style="font-weight:900;color:#006400;margin-top:10px;">Compliance</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Check forms and requirements.</div>
        </div>
    </div>

    <div style="margin-top:22px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">Request Support</div>
        <div class="muted" style="margin-top:8px;line-height:1.7;">Share your funding opportunity details and timeline.</div>
        <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="mailto:drdoffice@tau.edu?subject=Grant Writing Support Request">Request Support</a>
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="/drd/search.php?q=grant">Search Grant Articles</a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
