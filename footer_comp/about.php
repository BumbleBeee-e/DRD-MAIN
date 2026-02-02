<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>About DRD</span>
    </div>
    <h1 class="page-title">About DRD</h1>
    <p class="page-subtitle">A formal overview of the Department of Research and Development—our mandate, priorities, and commitment to service.</p>
</div>

<div class="page-card">
    <div style="display:grid;grid-template-columns:1.2fr .8fr;gap:18px;align-items:start;">
        <div>
            <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Mandate</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">
                The Department of Research and Development (DRD) supports the planning, implementation, and monitoring of research, innovation, and knowledge products aligned with Tarlac Agricultural University’s priorities. We promote quality assurance, ethical practice, and responsible dissemination to strengthen institutional impact.
            </div>

            <div style="margin-top:16px;display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
                <div style="border:1px solid #eee;border-radius:14px;padding:14px;background:linear-gradient(135deg, rgba(15,122,42,.08), rgba(11,59,24,.12));">
                    <div class="muted" style="font-size:12px;">Focus</div>
                    <div style="font-weight:900;color:#006400;margin-top:6px;">Research Quality</div>
                    <div class="muted" style="margin-top:8px;">Strengthen rigor, ethics, and documentation.</div>
                </div>
                <div style="border:1px solid #eee;border-radius:14px;padding:14px;background:linear-gradient(135deg, rgba(0,100,0,.06), rgba(34,139,34,.12));">
                    <div class="muted" style="font-size:12px;">Focus</div>
                    <div style="font-weight:900;color:#006400;margin-top:6px;">Innovation</div>
                    <div class="muted" style="margin-top:8px;">Enable prototypes and adoption pathways.</div>
                </div>
                <div style="border:1px solid #eee;border-radius:14px;padding:14px;background:linear-gradient(135deg, rgba(11,59,24,.10), rgba(15,122,42,.06));">
                    <div class="muted" style="font-size:12px;">Focus</div>
                    <div style="font-weight:900;color:#006400;margin-top:6px;">Extension Linkage</div>
                    <div class="muted" style="margin-top:8px;">Translate knowledge into community value.</div>
                </div>
            </div>
        </div>

        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">At a Glance</div>
            <div style="margin-top:10px;display:flex;flex-direction:column;gap:10px;">
                <div style="display:flex;justify-content:space-between;gap:10px;"><span class="muted">Service Window</span><span style="font-weight:900;">Mon–Fri</span></div>
                <div style="display:flex;justify-content:space-between;gap:10px;"><span class="muted">Core Areas</span><span style="font-weight:900;">R&D, Extension</span></div>
                <div style="display:flex;justify-content:space-between;gap:10px;"><span class="muted">Outputs</span><span style="font-weight:900;">Research, IP, Training</span></div>
            </div>
            <div style="margin-top:14px;">
                <a class="btn" href="search.php">Search Articles</a>
            </div>
        </div>
    </div>

    <div style="margin-top:22px;display:grid;grid-template-columns:repeat(2, minmax(0, 1fr));gap:12px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">Vision</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">A trusted university department that advances research excellence and innovation for sustainable development and community impact.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#0f2a0f;">Mission</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">To provide responsive support and governance for research, development, knowledge products, and partnerships that strengthen TAU’s contributions to society.</div>
        </div>
    </div>

    <div style="margin-top:22px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="display:flex;justify-content:space-between;gap:14px;align-items:flex-start;flex-wrap:wrap;">
            <div style="min-width:260px;flex:1;">
                <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Key Services</div>
                <div class="muted" style="margin-top:8px;line-height:1.7;">Structured assistance to support researchers, implementers, and partners throughout the research lifecycle.</div>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="service.php?slug=itso">IP & Technology Transfer</a>
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="center.php?slug=reo">Research Office</a>
            </div>
        </div>
        <div style="margin-top:14px;display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
            <div style="border:1px solid #f0f0f0;border-radius:14px;padding:14px;">
                <div class="meta-row"><span class="meta-pill">Governance</span></div>
                <div class="muted" style="margin-top:8px;line-height:1.6;">Policy guidance, documentation standards, and monitoring support.</div>
            </div>
            <div style="border:1px solid #f0f0f0;border-radius:14px;padding:14px;">
                <div class="meta-row"><span class="meta-pill">Capacity</span></div>
                <div class="muted" style="margin-top:8px;line-height:1.6;">Training modules and knowledge products for adoption and practice.</div>
            </div>
            <div style="border:1px solid #f0f0f0;border-radius:14px;padding:14px;">
                <div class="meta-row"><span class="meta-pill">Partnerships</span></div>
                <div class="muted" style="margin-top:8px;line-height:1.6;">Linkages and coordination for projects with stakeholders.</div>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
