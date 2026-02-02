<?php
require_once '../functions.php';
?>

<?php
$technology_groups = [
    'Research & Innovation' => [
        [
            'title' => 'Research Outputs & Publications',
            'snippet' => 'Support for documentation, publishing, and showcasing research outputs aligned with TAU priorities.',
            'tags' => ['Research', 'Publication', 'Documentation'],
        ],
        [
            'title' => 'Technology Development & Prototyping',
            'snippet' => 'Guidance for concept validation, prototyping, iteration, and readiness for field testing.',
            'tags' => ['Prototype', 'Field Test', 'Validation'],
        ],
        [
            'title' => 'Data Collection & Analysis',
            'snippet' => 'Responsible data handling and analysis workflows to support evidence-based decisions and reporting.',
            'tags' => ['Data', 'Analytics', 'Reporting'],
        ],
    ],
    'Extension, Training & Community' => [
        [
            'title' => 'Extension Program Support',
            'snippet' => 'Tools and templates to help structure extension projects, beneficiaries tracking, and impact documentation.',
            'tags' => ['Extension', 'Impact', 'Community'],
        ],
        [
            'title' => 'Training Modules & Materials',
            'snippet' => 'Development and packaging of training resources, manuals, and knowledge products.',
            'tags' => ['Training', 'Manuals', 'Knowledge'],
        ],
        [
            'title' => 'Partnership & Linkages',
            'snippet' => 'Coordination support for collaboration, stakeholder engagement, and project alignment.',
            'tags' => ['Partnerships', 'Coordination', 'Linkages'],
        ],
    ],
    'IP, Commercialization & Services' => [
        [
            'title' => 'Intellectual Property (IP) Readiness',
            'snippet' => 'Initial screening and preparation for IP filing and documentation requirements.',
            'tags' => ['IP', 'Filing', 'Compliance'],
        ],
        [
            'title' => 'Technology Transfer & Adoption',
            'snippet' => 'Support for adoption pathways, pilot users, and feedback-driven improvements.',
            'tags' => ['Transfer', 'Adoption', 'Pilot'],
        ],
        [
            'title' => 'Service Requests & Technical Assistance',
            'snippet' => 'Structured handling of requests, scheduling, and tracking of technical assistance activities.',
            'tags' => ['Services', 'Support', 'Requests'],
        ],
    ],
];

$process_steps = [
    [
        'title' => 'Discover',
        'desc' => 'Identify the problem, target users, and expected outcomes aligned with TAU R&D priorities.',
    ],
    [
        'title' => 'Develop',
        'desc' => 'Draft the solution, prepare documentation, and develop prototypes or materials.',
    ],
    [
        'title' => 'Validate',
        'desc' => 'Pilot test, gather feedback, refine, and ensure quality and compliance requirements.',
    ],
    [
        'title' => 'Deploy',
        'desc' => 'Package outputs for release, adoption, dissemination, or implementation with partners.',
    ],
];
?>

<?php include '../header.php'; ?>

<!-- Technologies Banner -->
<style>
.agro-bio-header {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    padding: 40px;
    margin: -20px -20px 40px -20px;
    border-radius: 0 0 20px 20px;
}

.agro-bio-header h1 {
    margin: 0;
    font-size: 28px;
    font-weight: 700;
}

.agro-bio-header p {
    margin: 10px 0 0;
    opacity: 0.9;
}

.stats-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.stat-item {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    padding: 20px;
    text-align: center;
}

.stat-number {
    font-size: 24px;
    font-weight: 700;
    color: #90EE90;
}

.stat-label {
    font-size: 14px;
    opacity: 0.9;
    margin-top: 5px;
}
</style>

<div class="agro-bio-header">
    <h1>Technologies & Innovation</h1>
    <p>Comprehensive technology portfolio supporting research outputs, extension services, intellectual property management, and innovation development at Tarlac Agricultural University</p>
    
    <div class="stats-overview">
        <div class="stat-item">
            <div class="stat-number"><?php echo count($technology_groups, COUNT_RECURSIVE) - count($technology_groups); ?></div>
            <div class="stat-label">Technology Solutions</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count($technology_groups); ?></div>
            <div class="stat-label">Innovation Categories</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count($process_steps); ?></div>
            <div class="stat-label">Process Steps</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Readiness Support</div>
        </div>
    </div>
</div>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>Technologies</span>
    </div>
    <h1 class="page-title">Technologies</h1>
    <p class="page-subtitle">Explore technologies, innovations, and tools supported by the Department of Research and Development.</p>
</div>

<div class="page-card">
    <div style="display:flex;justify-content:space-between;gap:14px;align-items:flex-start;flex-wrap:wrap;">
        <div style="min-width:260px;flex:1;">
            <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Technology Portfolio Overview</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">
                The DRD supports technology development, research outputs, extension-ready knowledge products, and structured services that help transform ideas into usable solutions.
                Browse categories below and open a detailed preview from each card.
            </div>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <span class="meta-pill">Formal</span>
            <span class="meta-pill">Research-Driven</span>
            <span class="meta-pill">Impact-Oriented</span>
        </div>
    </div>

    <div style="margin-top:18px;display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
        <div style="border:1px solid #eee;border-radius:14px;padding:14px;">
            <div class="muted" style="font-size:12px;">Focus</div>
            <div style="font-weight:900;color:#006400;margin-top:6px;">Innovation</div>
            <div class="muted" style="margin-top:6px;">From concept to prototype and publishable outputs.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:14px;padding:14px;">
            <div class="muted" style="font-size:12px;">Focus</div>
            <div style="font-weight:900;color:#006400;margin-top:6px;">Extension</div>
            <div class="muted" style="margin-top:6px;">Knowledge products designed for adoption and training.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:14px;padding:14px;">
            <div class="muted" style="font-size:12px;">Focus</div>
            <div style="font-weight:900;color:#006400;margin-top:6px;">IP & Transfer</div>
            <div class="muted" style="margin-top:6px;">Readiness support and pathways to deployment.</div>
        </div>
    </div>

    <div style="margin-top:22px;">
        <?php foreach ($technology_groups as $groupTitle => $items): ?>
            <div style="margin-top:18px;">
                <div style="font-weight:900;color:#0f2a0f;margin-bottom:10px;font-size:14px;letter-spacing:.3px;text-transform:uppercase;">
                    <?php echo htmlspecialchars($groupTitle); ?>
                </div>
                <div style="display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
                    <?php foreach ($items as $it): ?>
                        <?php
                        $title = $it['title'];
                        $snippet = $it['snippet'];
                        $tags = $it['tags'];
                        $modalBody = '<p><strong>' . htmlspecialchars($title, ENT_QUOTES) . '</strong></p>'
                            . '<p>' . htmlspecialchars($snippet, ENT_QUOTES) . '</p>'
                            . '<p><strong>Category:</strong> ' . htmlspecialchars($groupTitle, ENT_QUOTES) . '</p>';
                        ?>
                        <div class="card" data-modal-title="<?php echo htmlspecialchars($title, ENT_QUOTES); ?>" data-modal-body="<?php echo htmlspecialchars($modalBody, ENT_QUOTES); ?>">
                            <div class="meta-row">
                                <span class="meta-pill">Technology</span>
                                <span class="meta-pill">DRD</span>
                            </div>
                            <div style="font-weight:900;color:#006400;font-size:16px;margin-top:8px;">
                                <?php echo htmlspecialchars($title); ?>
                            </div>
                            <div class="muted" style="margin-top:8px;line-height:1.55;">
                                <?php echo htmlspecialchars($snippet); ?>
                            </div>
                            <div style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;">
                                <?php foreach ($tags as $t): ?>
                                    <span class="meta-pill"><?php echo htmlspecialchars($t); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div style="margin-top:14px;">
                                <button type="button" class="btn btn-secondary" data-open-modal="1">View Details</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="margin-top:26px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">Process</div>
        <div class="muted" style="margin-top:8px;line-height:1.6;">A simple workflow used to structure technology development and ensure quality and readiness.</div>
        <div style="margin-top:12px;display:grid;grid-template-columns:repeat(4, minmax(0, 1fr));gap:12px;">
            <?php foreach ($process_steps as $step): ?>
                <div style="border:1px solid #f0f0f0;border-radius:14px;padding:14px;background:#fff;">
                    <div class="meta-row"><span class="meta-pill"><?php echo htmlspecialchars($step['title']); ?></span></div>
                    <div class="muted" style="margin-top:8px;line-height:1.55;">
                        <?php echo htmlspecialchars($step['desc']); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div style="margin-top:22px;border-radius:16px;padding:18px;background:linear-gradient(135deg, rgba(15,122,42,.10), rgba(11,59,24,.14));border:1px solid rgba(0,0,0,.06);">
        <div style="display:flex;justify-content:space-between;gap:14px;align-items:flex-start;flex-wrap:wrap;">
            <div style="min-width:260px;flex:1;">
                <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Request Technology Support</div>
                <div class="muted" style="margin-top:8px;line-height:1.6;">For proposals, prototyping, documentation, extension materials, and IP readiness support, contact the Department of Research and Development.</div>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a class="btn" href="/drd/header_comp/service.php?slug=itso">View ITSO Services</a>
                <a class="btn btn-secondary" href="/drd/header_comp/center.php?slug=reo">View Research Office</a>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>Technologies</span>
    </div>
    <h1 class="page-title">Technologies</h1>
    <p class="page-subtitle">Explore technologies, innovations, and tools supported by the Department of Research and Development.</p>
</div>

<div class="page-card">
    <div style="display:flex;justify-content:space-between;gap:14px;align-items:flex-start;flex-wrap:wrap;">
        <div style="min-width:260px;flex:1;">
            <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Technology Portfolio Overview</div>
            <div class="muted" style="margin-top:8px;line-height:1.6;">
                The DRD supports technology development, research outputs, extension-ready knowledge products, and structured services that help transform ideas into usable solutions.
                Browse categories below and open a detailed preview from each card.
            </div>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <span class="meta-pill">Formal</span>
            <span class="meta-pill">Research-Driven</span>
            <span class="meta-pill">Impact-Oriented</span>
        </div>
    </div>

    <div style="margin-top:18px;display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
        <div style="border:1px solid #eee;border-radius:14px;padding:14px;">
            <div class="muted" style="font-size:12px;">Focus</div>
            <div style="font-weight:900;color:#006400;margin-top:6px;">Innovation</div>
            <div class="muted" style="margin-top:6px;">From concept to prototype and publishable outputs.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:14px;padding:14px;">
            <div class="muted" style="font-size:12px;">Focus</div>
            <div style="font-weight:900;color:#006400;margin-top:6px;">Extension</div>
            <div class="muted" style="margin-top:6px;">Knowledge products designed for adoption and training.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:14px;padding:14px;">
            <div class="muted" style="font-size:12px;">Focus</div>
            <div style="font-weight:900;color:#006400;margin-top:6px;">IP & Transfer</div>
            <div class="muted" style="margin-top:6px;">Readiness support and pathways to deployment.</div>
        </div>
    </div>

    <div style="margin-top:22px;">
        <?php foreach ($technology_groups as $groupTitle => $items): ?>
            <div style="margin-top:18px;">
                <div style="font-weight:900;color:#0f2a0f;margin-bottom:10px;font-size:14px;letter-spacing:.3px;text-transform:uppercase;">
                    <?php echo htmlspecialchars($groupTitle); ?>
                </div>
                <div style="display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
                    <?php foreach ($items as $it): ?>
                        <?php
                        $title = $it['title'];
                        $snippet = $it['snippet'];
                        $tags = $it['tags'];
                        $modalBody = '<p><strong>' . htmlspecialchars($title, ENT_QUOTES) . '</strong></p>'
                            . '<p>' . htmlspecialchars($snippet, ENT_QUOTES) . '</p>'
                            . '<p><strong>Category:</strong> ' . htmlspecialchars($groupTitle, ENT_QUOTES) . '</p>';
                        ?>
                        <div class="card" data-modal-title="<?php echo htmlspecialchars($title, ENT_QUOTES); ?>" data-modal-body="<?php echo htmlspecialchars($modalBody, ENT_QUOTES); ?>">
                            <div class="meta-row">
                                <span class="meta-pill">Technology</span>
                                <span class="meta-pill">DRD</span>
                            </div>
                            <div style="font-weight:900;color:#006400;font-size:16px;margin-top:8px;">
                                <?php echo htmlspecialchars($title); ?>
                            </div>
                            <div class="muted" style="margin-top:8px;line-height:1.55;">
                                <?php echo htmlspecialchars($snippet); ?>
                            </div>
                            <div style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;">
                                <?php foreach ($tags as $t): ?>
                                    <span class="meta-pill"><?php echo htmlspecialchars($t); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div style="margin-top:14px;">
                                <button type="button" class="btn btn-secondary" data-open-modal="1">View Details</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="margin-top:26px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">Process</div>
        <div class="muted" style="margin-top:8px;line-height:1.6;">A simple workflow used to structure technology development and ensure quality and readiness.</div>
        <div style="margin-top:12px;display:grid;grid-template-columns:repeat(4, minmax(0, 1fr));gap:12px;">
            <?php foreach ($process_steps as $step): ?>
                <div style="border:1px solid #f0f0f0;border-radius:14px;padding:14px;background:#fff;">
                    <div class="meta-row"><span class="meta-pill"><?php echo htmlspecialchars($step['title']); ?></span></div>
                    <div class="muted" style="margin-top:8px;line-height:1.55;">
                        <?php echo htmlspecialchars($step['desc']); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div style="margin-top:22px;border-radius:16px;padding:18px;background:linear-gradient(135deg, rgba(15,122,42,.10), rgba(11,59,24,.14));border:1px solid rgba(0,0,0,.06);">
        <div style="display:flex;justify-content:space-between;gap:14px;align-items:flex-start;flex-wrap:wrap;">
            <div style="min-width:260px;flex:1;">
                <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Request Technology Support</div>
                <div class="muted" style="margin-top:8px;line-height:1.6;">For proposals, prototyping, documentation, extension materials, and IP readiness support, contact the Department of Research and Development.</div>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a class="btn" href="/drd/header_comp/service.php?slug=itso">View ITSO Services</a>
                <a class="btn btn-secondary" href="/drd/header_comp/center.php?slug=reo">View Research Office</a>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
