<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <a href="../research-portal.php">Research Portal</a> / <span>Student Resources</span>
    </div>
    <h1 class="page-title">Student Resources</h1>
    <p class="page-subtitle">Tools, guidelines, and opportunities for students engaged in research at TAU.</p>
</div>

<div class="page-card">
    <div style="display:grid;grid-template-columns:repeat(2, minmax(0, 1fr));gap:12px;margin-bottom:18px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:linear-gradient(135deg, rgba(15,122,42,.10), rgba(11,59,24,.14));">
            <div style="font-weight:900;color:#006400;font-size:18px;">Get Started</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Everything you need to begin your research journey at TAU.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:linear-gradient(135deg, rgba(15,122,42,.10), rgba(11,59,24,.14));">
            <div style="font-weight:900;color:#006400;font-size:18px;">Opportunities</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Funding, internships, and programs to support your research.</div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Research Guidelines</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Templates, ethics protocols, and formatting standards.</div>
            <div style="margin-top:12px;">
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="#">Download Templates</a>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Thesis Support</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Advising, writing workshops, and defense preparation.</div>
            <div style="margin-top:12px;">
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="service-research-consultation.php">Get Consultation</a>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Data Analysis Tools</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Software access, tutorials, and statistical support.</div>
            <div style="margin-top:12px;">
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="service-data-analysis.php">Access Tools</a>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Funding Opportunities</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Grants, scholarships, and research assistant positions.</div>
            <div style="margin-top:12px;">
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="announcements.php">View Opportunities</a>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Training Programs</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Workshops on methods, writing, and presentation skills.</div>
            <div style="margin-top:12px;">
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="service-training-programs.php">Join Training</a>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Publication Support</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Journal selection, writing assistance, and submission help.</div>
            <div style="margin-top:12px;">
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="publications.php">Publish Research</a>
            </div>
        </div>
    </div>

    <div style="margin-top:22px;display:grid;grid-template-columns:1.2fr .8fr;gap:12px;">
        <div>
            <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Research Process</div>
            <div style="margin-top:12px;display:grid;grid-template-columns:repeat(4, minmax(0, 1fr));gap:12px;">
                <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
                    <div class="meta-row"><span class="meta-pill">1</span></div>
                    <div style="font-weight:900;color:#006400;margin-top:10px;">Proposal</div>
                    <div class="muted" style="margin-top:8px;line-height:1.6;">Develop your research idea and submit proposal.</div>
                </div>
                <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
                    <div class="meta-row"><span class="meta-pill">2</span></div>
                    <div style="font-weight:900;color:#006400;margin-top:10px;">Ethics Review</div>
                    <div class="muted" style="margin-top:8px;line-height:1.6;">Submit to Institutional Review Board.</div>
                </div>
                <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
                    <div class="meta-row"><span class="meta-pill">3</span></div>
                    <div style="font-weight:900;color:#006400;margin-top:10px;">Research</div>
                    <div class="muted" style="margin-top:8px;line-height:1.6;">Conduct your study with faculty guidance.</div>
                </div>
                <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
                    <div class="meta-row"><span class="meta-pill">4</span></div>
                    <div style="font-weight:900;color:#006400;margin-top:10px;">Publication</div>
                    <div class="muted" style="margin-top:8px;line-height:1.6;">Write and submit your findings.</div>
                </div>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">Quick Links</div>
            <div style="margin-top:10px;display:flex;flex-direction:column;gap:8px;">
                <a href="../researchers.php" style="color:#006400;">Find a Mentor</a>
                <a href="../service-research-consultation.php" style="color:#006400;">Schedule Consultation</a>
                <a href="../technologies.php" style="color:#006400;">Browse Technologies</a>
                <a href="../announcements.php" style="color:#006400;">Student Announcements</a>
            </div>
        </div>
    </div>

    <div style="margin-top:22px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">Student Research Showcase</div>
        <div class="muted" style="margin-top:8px;line-height:1.7;">Outstanding student research projects and achievements.</div>
        <div style="margin-top:12px;">
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="../achievements.php">View Showcase</a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
