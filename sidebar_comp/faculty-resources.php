<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <a href="../research-portal.php">Research Portal</a> / <span>Faculty Resources</span>
    </div>
    <h1 class="page-title">Faculty Resources</h1>
    <p class="page-subtitle">Comprehensive support for faculty research, grants, and scholarly activities.</p>
</div>

<div class="page-card">
    <div style="display:grid;grid-template-columns:repeat(2, minmax(0, 1fr));gap:12px;margin-bottom:18px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:linear-gradient(135deg, rgba(15,122,42,.10), rgba(11,59,24,.14));">
            <div style="font-weight:900;color:#006400;font-size:18px;">Research Support</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Funding, compliance, and administrative assistance for your research.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:linear-gradient(135deg, rgba(15,122,42,.10), rgba(11,59,24,.14));">
            <div style="font-weight:900;color:#006400;font-size:18px;">Professional Development</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Workshops, training, and opportunities to enhance your research skills.</div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Grant Management</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Proposal development, budget preparation, and compliance tracking.</div>
            <div style="margin-top:12px;">
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="service-grant-writing-support.php">Get Support</a>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">IRB & Ethics</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Ethics review protocols, forms, and compliance requirements.</div>
            <div style="margin-top:12px;">
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="#">Submit Protocol</a>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Research Facilities</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Laboratories, equipment, and field research site reservations.</div>
            <div style="margin-top:12px;">
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="#">Book Facility</a>
            </div>
        </div>
    </div>

    <div style="margin-top:22px;">
        <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Research Performance Dashboard</div>
        <div style="margin-top:12px;display:grid;grid-template-columns:repeat(4, minmax(0, 1fr));gap:12px;">
            <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
                <div style="font-weight:900;color:#006400;font-size:20px;">156</div>
                <div class="muted">Active Grants</div>
            </div>
            <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
                <div style="font-weight:900;color:#006400;font-size:20px;">₱12.5M</div>
                <div class="muted">Total Funding</div>
            </div>
            <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
                <div style="font-weight:900;color:#006400;font-size:20px;">89</div>
                <div class="muted">Faculty Researchers</div>
            </div>
            <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
                <div style="font-weight:900;color:#006400;font-size:20px;">342</div>
                <div class="muted">Publications</div>
            </div>
        </div>
    </div>

    <div style="margin-top:22px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">Quick Links</div>
        <div style="margin-top:10px;display:flex;gap:20px;flex-wrap:wrap;">
            <a href="../researchers.php" style="color:#006400;">Researcher Directory</a>
            <a href="../service-grant-writing-support.php" style="color:#006400;">Grant Support</a>
            <a href="../service-technology-transfer.php" style="color:#006400;">Technology Transfer</a>
            <a href="../announcements.php" style="color:#006400;">Faculty Announcements</a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
