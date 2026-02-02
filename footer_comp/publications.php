<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>Publications</span>
    </div>
    <h1 class="page-title">Publications</h1>
    <p class="page-subtitle">A curated presentation of research outputs and knowledge products supported by TAU-DRD.</p>
</div>

<div class="page-card">
    <div style="display:grid;grid-template-columns:.95fr 1.05fr;gap:18px;align-items:start;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:linear-gradient(135deg, rgba(15,122,42,.10), rgba(11,59,24,.14));">
            <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Publication Types</div>
            <div style="margin-top:10px;display:flex;flex-direction:column;gap:10px;">
                <div style="padding:12px;border:1px solid #eee;border-radius:14px;background:#fff;">
                    <div style="font-weight:900;color:#006400;">Journal Articles</div>
                    <div class="muted" style="margin-top:6px;line-height:1.6;">Peer-reviewed research outputs and institutional publications.</div>
                </div>
                <div style="padding:12px;border:1px solid #eee;border-radius:14px;background:#fff;">
                    <div style="font-weight:900;color:#006400;">Conference Papers</div>
                    <div class="muted" style="margin-top:6px;line-height:1.6;">Presented works, abstracts, and proceedings contributions.</div>
                </div>
                <div style="padding:12px;border:1px solid #eee;border-radius:14px;background:#fff;">
                    <div style="font-weight:900;color:#006400;">Knowledge Products</div>
                    <div class="muted" style="margin-top:6px;line-height:1.6;">Manuals, primers, and extension-ready materials.</div>
                </div>
            </div>
        </div>

        <div>
            <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Find Publications</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Use the Search Articles page to locate TAU-related publications, reports, and web references. Direct Links provide fast access to official and verified sources.</div>
            <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
                <a class="btn" href="search.php">Search Publications</a>
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="research.php">Research Programs</a>
            </div>

            <div style="margin-top:18px;display:grid;grid-template-columns:repeat(2, minmax(0, 1fr));gap:12px;">
                <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
                    <div class="meta-row"><span class="meta-pill">Governance</span></div>
                    <div style="font-weight:900;color:#006400;margin-top:10px;">Quality & Documentation</div>
                    <div class="muted" style="margin-top:8px;line-height:1.7;">Standardized documentation supports transparency, reproducibility, and alignment to institutional requirements.</div>
                </div>
                <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
                    <div class="meta-row"><span class="meta-pill">Visibility</span></div>
                    <div style="font-weight:900;color:#006400;margin-top:10px;">Dissemination</div>
                    <div class="muted" style="margin-top:8px;line-height:1.7;">Outputs may be shared through announcements, events, and external sources for broader adoption.</div>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top:22px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">Suggested Queries</div>
        <div class="muted" style="margin-top:8px;line-height:1.7;">Try searching keywords such as “extension”, “research”, “technology”, “training”, or specific project titles.</div>
        <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="/drd/search.php?q=research">research</a>
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="/drd/search.php?q=extension">extension</a>
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="/drd/search.php?q=technology">technology</a>
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="/drd/search.php?q=training">training</a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
