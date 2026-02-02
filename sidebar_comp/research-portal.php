<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>Research Portal</span>
    </div>
    <h1 class="page-title">Research Portal</h1>
    <p class="page-subtitle">Central hub for research activities, collaboration, outputs, and innovation at TAU.</p>
</div>

<div class="page-card">
    <div style="display:grid;grid-template-columns:repeat(4, minmax(0, 1fr));gap:12px;margin-bottom:18px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:linear-gradient(135deg, rgba(15,122,42,.10), rgba(11,59,24,.14));">
            <div style="font-weight:900;color:#006400;font-size:24px;">127</div>
            <div class="muted">Active Projects</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:linear-gradient(135deg, rgba(15,122,42,.10), rgba(11,59,24,.14));">
            <div style="font-weight:900;color:#006400;font-size:24px;">342</div>
            <div class="muted">Publications</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:linear-gradient(135deg, rgba(15,122,42,.10), rgba(11,59,24,.14));">
            <div style="font-weight:900;color:#006400;font-size:24px;">89</div>
            <div class="muted">Researchers</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:linear-gradient(135deg, rgba(15,122,42,.10), rgba(11,59,24,.14));">
            <div style="font-weight:900;color:#006400;font-size:24px;">45</div>
            <div class="muted">Partners</div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1.2fr .8fr;gap:12px;align-items:start;">
        <div>
            <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Quick Actions</div>
            <div style="margin-top:12px;display:grid;grid-template-columns:repeat(2, minmax(0, 1fr));gap:12px;">
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="researchers.php">Browse Researchers</a>
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="search.php?q=research">Search Projects</a>
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="publications.php">View Publications</a>
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="service-collaboration.php">Start Collaboration</a>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">SDG Focus Areas</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Explore research aligned with Sustainable Development Goals.</div>
            <div style="margin-top:12px;">
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="researchers.php?sdg=all">View by SDG</a>
            </div>
        </div>
    </div>

    <div style="margin-top:22px;">
        <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Featured Research</div>
        <div style="margin-top:12px;display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
            <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
                <div class="meta-row"><span class="meta-pill">Agriculture</span> <span class="meta-pill">SDG 2</span></div>
                <div style="font-weight:900;color:#006400;margin-top:10px;">Climate-Resilient Rice Varieties</div>
                <div class="muted" style="margin-top:8px;line-height:1.6;">Development of flood-tolerant rice cultivars for Tarlac region.</div>
                <div style="margin-top:12px;">
                    <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="../researchers.php">View Project</a>
                </div>
            </div>
            <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
                <div class="meta-row"><span class="meta-pill">Technology</span> <span class="meta-pill">SDG 9</span></div>
                <div style="font-weight:900;color:#006400;margin-top:10px;">IoT for Smart Farming</div>
                <div class="muted" style="margin-top:8px;line-height:1.6;">Sensor networks for precision agriculture and water management.</div>
                <div style="margin-top:12px;">
                    <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="../researchers.php">View Project</a>
                </div>
            </div>
            <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
                <div class="meta-row"><span class="meta-pill">Health</span> <span class="meta-pill">SDG 3</span></div>
                <div style="font-weight:900;color:#006400;margin-top:10px;">Nutritional Enhancement of Local Crops</div>
                <div class="muted" style="margin-top:8px;line-height:1.6;">Biofortification strategies for staple foods in the region.</div>
                <div style="margin-top:12px;">
                    <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="../researchers.php">View Project</a>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top:22px;display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">Resources</div>
            <div style="margin-top:10px;display:flex;flex-direction:column;gap:8px;">
                <a href="../student-resources.php" style="color:#006400;">Student Resources</a>
                <a href="../faculty-resources.php" style="color:#006400;">Faculty Resources</a>
                <a href="../technologies.php" style="color:#006400;">Technologies</a>
                <a href="../service-grant-writing-support.php" style="color:#006400;">Grant Support</a>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">Announcements</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Stay updated with calls for proposals, training schedules, and research opportunities.</div>
            <div style="margin-top:12px;">
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="../announcements.php">View Announcements</a>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
