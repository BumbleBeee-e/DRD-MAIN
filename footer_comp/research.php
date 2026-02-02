<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>Research Programs</span>
    </div>
    <h1 class="page-title">Research Programs</h1>
    <p class="page-subtitle">A structured view of research priorities, program areas, and engagement pathways supported by DRD.</p>
</div>

<div class="page-card">
    <div style="border:1px solid rgba(0,0,0,.06);border-radius:16px;padding:16px;background:linear-gradient(135deg, rgba(15,122,42,.10), rgba(11,59,24,.16));">
        <div style="display:flex;justify-content:space-between;gap:14px;align-items:flex-start;flex-wrap:wrap;">
            <div style="min-width:260px;flex:1;">
                <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Program Framework</div>
                <div class="muted" style="margin-top:8px;line-height:1.7;">Programs are organized by thematic focus areas and implemented through research proposals, projects, and validated knowledge products. The framework emphasizes relevance, quality, and measurable outcomes.</div>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a class="btn" href="search.php">Browse Related Articles</a>
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="announcements.php">View Announcements</a>
            </div>
        </div>
    </div>

    <div style="margin-top:18px;display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Agriculture & Food Systems</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Research in sustainable production, value chains, post-harvest innovation, and food quality.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Education & Learning Innovation</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Evidence-based learning practices, instructional design, and academic service improvements.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Environment & Sustainability</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">Climate adaptation, resource management, biodiversity, and sustainability reporting.</div>
        </div>
    </div>

    <div style="margin-top:18px;display:grid;grid-template-columns:repeat(2, minmax(0, 1fr));gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">How to Engage</div>
            <div style="margin-top:10px;display:flex;flex-direction:column;gap:10px;">
                <div style="display:flex;gap:10px;align-items:flex-start;">
                    <span class="meta-pill">1</span>
                    <div class="muted" style="line-height:1.6;">Identify a program area aligned with institutional priorities.</div>
                </div>
                <div style="display:flex;gap:10px;align-items:flex-start;">
                    <span class="meta-pill">2</span>
                    <div class="muted" style="line-height:1.6;">Prepare a proposal with objectives, methodology, and expected outputs.</div>
                </div>
                <div style="display:flex;gap:10px;align-items:flex-start;">
                    <span class="meta-pill">3</span>
                    <div class="muted" style="line-height:1.6;">Coordinate for review, implementation, monitoring, and dissemination.</div>
                </div>
            </div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">Deliverables</div>
            <div class="muted" style="margin-top:10px;line-height:1.7;">Typical outputs include research reports, knowledge products, training materials, prototypes, and publications supported by documentation and quality assurance processes.</div>
            <div style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap;">
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="search.php?q=research">research</a>
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="search.php?q=extension">extension</a>
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="search.php?q=technology">technology</a>
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="search.php?q=training">training</a>
                <span class="meta-pill">Extension</span>
            </div>
        </div>
    </div>

    <div style="margin-top:22px;border:1px dashed rgba(0,0,0,.18);border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">Looking for a specific topic?</div>
        <div class="muted" style="margin-top:8px;line-height:1.7;">Use the search page to locate TAU-related articles and direct links for your keyword.</div>
        <div style="margin-top:12px;"><a class="btn" href="/drd/search.php">Go to Search</a></div>
    </div>
</div>

<?php include '../footer.php'; ?>
