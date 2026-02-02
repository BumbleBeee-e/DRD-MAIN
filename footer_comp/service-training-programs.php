<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <a href="../services.php">Services</a> / <span>Training Programs</span>
    </div>
    <h1 class="page-title">Training Programs</h1>
    <p class="page-subtitle">Capacity-building sessions, workshops, and knowledge products to strengthen research and extension skills.</p>
</div>

<div class="page-card">
    <div style="border-radius:16px;padding:18px;background:linear-gradient(135deg, rgba(15,122,42,.12), rgba(11,59,24,.18));">
        <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Program Types</div>
        <div class="muted" style="margin-top:8px;line-height:1.7;">We design and deliver training modules for researchers, faculty, students, and partners. Topics include research methods, data handling, documentation, and extension delivery.</div>
    </div>

    <div style="margin-top:18px;display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Research Methods</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Design, sampling, and ethical practices.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Data Skills</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Collection, analysis, and visualization basics.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Extension Delivery</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Packaging knowledge for community use.</div>
        </div>
    </div>

    <div style="margin-top:22px;display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">Delivery Modes</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">In-person workshops, webinars, and packaged modules for self-paced learning.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">Certification</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Participants receive certificates of completion and access to materials.</div>
        </div>
    </div>

    <div style="margin-top:22px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">Request a Training</div>
        <div class="muted" style="margin-top:8px;line-height:1.7;">Specify your audience, preferred topics, and schedule.</div>
        <div style="margin-top:12px;">
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="mailto:drdoffice@tau.edu?subject=Training Program Request">Request Training</a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
