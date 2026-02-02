<?php
require_once '../functions.php';

$slug = isset($_GET['c']) ? strtolower(trim($_GET['c'])) : '';

$centers = [
    'rkmc' => [
        'name' => 'RKMC',
        'full' => 'Research Knowledge Management Center',
        'accent' => '#006400',
        'subtitle' => 'Centralized support for research knowledge capture, storage, and dissemination.',
        'sections' => [
            ['title' => 'Core Functions', 'items' => ['Repository management', 'Knowledge curation', 'Research documentation support', 'Dissemination and archiving']],
            ['title' => 'Key Services', 'items' => ['Research outputs cataloguing', 'Metadata & indexing assistance', 'Publication tracking', 'Knowledge sharing sessions']],
            ['title' => 'How to Engage', 'items' => ['Submit outputs for archiving', 'Request assistance for documentation', 'Coordinate dissemination activities']]
        ]
    ],
    'rrtc' => [
        'name' => 'RRTC',
        'full' => 'Research and Resource Training Center',
        'accent' => '#0f2a0f',
        'subtitle' => 'Capacity building and training programs to strengthen research competencies.',
        'sections' => [
            ['title' => 'Training Tracks', 'items' => ['Research methods & design', 'Ethics and compliance', 'Data analysis basics', 'Scientific writing']],
            ['title' => 'Programs', 'items' => ['Workshops and seminars', 'Mentoring and coaching', 'Training needs assessment']],
            ['title' => 'Participation', 'items' => ['Check schedules in announcements', 'Register through DRD coordination', 'Request customized training']]
        ]
    ],
    'ccocrabl' => [
        'name' => 'CCOCRABL',
        'full' => 'Center for Community Outreach and Collaboration - Region and Beyond Linkages',
        'accent' => '#228B22',
        'subtitle' => 'Partnerships and linkages to expand research impact through community and industry collaboration.',
        'sections' => [
            ['title' => 'Partnership Areas', 'items' => ['LGU and community partnerships', 'Industry and NGO linkages', 'Inter-agency collaboration', 'Extension integration']],
            ['title' => 'Support Services', 'items' => ['MOA/MOU coordination support', 'Project coordination guidance', 'Stakeholder engagement']],
            ['title' => 'Get Involved', 'items' => ['Propose collaboration projects', 'Connect with stakeholders', 'Coordinate outreach activities']]
        ]
    ],
    'arec' => [
        'name' => 'AREC',
        'full' => 'Applied Research and Extension Center',
        'accent' => '#2f6b2f',
        'subtitle' => 'Applied research implementation and extension translation for practical impact.',
        'sections' => [
            ['title' => 'Focus Areas', 'items' => ['Applied research projects', 'Pilot implementation', 'Extension translation', 'Impact tracking']],
            ['title' => 'Support', 'items' => ['Project implementation guidance', 'Monitoring tools', 'Field validation support']],
            ['title' => 'Coordination', 'items' => ['Align with institutional priorities', 'Coordinate with units and partners']]
        ]
    ],
    'brtc' => [
        'name' => 'BRTC',
        'full' => 'Business and Research Translation Center',
        'accent' => '#1e5631',
        'subtitle' => 'Bridging research outputs to practical adoption, innovation, and potential commercialization.',
        'sections' => [
            ['title' => 'Translation Support', 'items' => ['Prototype to pilot pathways', 'Market-ready packaging', 'Innovation documentation', 'Industry engagement']],
            ['title' => 'Innovation Pipeline', 'items' => ['Idea validation', 'Proof-of-concept guidance', 'Pitch support']],
            ['title' => 'Engagement', 'items' => ['Submit technologies for review', 'Request translation assistance']]
        ]
    ],
    'itso' => [
        'name' => 'ITSO',
        'full' => 'Innovation and Technology Support Office',
        'accent' => '#145a32',
        'subtitle' => 'Support for IP awareness, protection, and technology commercialization readiness.',
        'sections' => [
            ['title' => 'IP Services', 'items' => ['IP awareness and screening', 'Filing assistance guidance', 'Prior art search coordination']],
            ['title' => 'Technology Support', 'items' => ['Innovation documentation', 'Tech transfer readiness', 'Commercialization coordination']],
            ['title' => 'How to Start', 'items' => ['Schedule an IP consultation', 'Prepare invention disclosure']]
        ]
    ],
    'smart' => [
        'name' => 'SMART',
        'full' => 'Strategic Monitoring and Research Tracking',
        'accent' => '#0b3d2e',
        'subtitle' => 'Tracking, reporting, and performance monitoring for research programs and outputs.',
        'sections' => [
            ['title' => 'Monitoring', 'items' => ['Program progress tracking', 'KPI reporting support', 'Data dashboards and summaries']],
            ['title' => 'Reporting', 'items' => ['Annual research reports', 'Output consolidation', 'Evidence collection support']],
            ['title' => 'Coordination', 'items' => ['Coordinate with project owners', 'Standardize reporting formats']]
        ]
    ],
    'reo' => [
        'name' => 'REO',
        'full' => 'Research Ethics Office',
        'accent' => '#0f2a0f',
        'subtitle' => 'Ethical oversight and compliance guidance for research involving humans/animals/data.',
        'sections' => [
            ['title' => 'Ethics Review', 'items' => ['Protocol review guidance', 'Compliance requirements', 'Ethics clearance processing']],
            ['title' => 'Support', 'items' => ['Informed consent templates', 'Risk assessment guidance', 'Data privacy reminders']],
            ['title' => 'Best Practices', 'items' => ['Plan ethics early', 'Maintain complete documentation']]
        ]
    ],
];

$center = $centers[$slug] ?? null;
if (!$center) {
    $slug = 'rkmc';
    $center = $centers[$slug];
}

$page_title = $center['name'] . ' - Centers';
?>
<?php include '../header.php'; ?>

<div class="page-hero" style="border-left:6px solid <?php echo htmlspecialchars($center['accent']); ?>;">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>Centers</span> / <span><?php echo htmlspecialchars($center['name']); ?></span>
    </div>
    <h1 class="page-title"><?php echo htmlspecialchars($center['full']); ?></h1>
    <p class="page-subtitle"><?php echo htmlspecialchars($center['subtitle']); ?></p>
</div>

<div class="page-grid">
    <div class="page-card">
        <div class="meta-row">
            <span class="meta-pill">Center</span>
            <span class="meta-pill"><?php echo htmlspecialchars($center['name']); ?></span>
        </div>
        <div style="font-size:15px;line-height:1.9;" class="muted">
            This page presents an overview of the center’s role, key focus areas, and how stakeholders can engage.
        </div>

        <div style="margin-top:16px;" class="list-grid">
            <?php foreach ($center['sections'] as $sec): ?>
                <div class="list-item">
                    <div class="list-item-body">
                        <div style="font-weight:900;color:<?php echo htmlspecialchars($center['accent']); ?>;margin-bottom:8px;">
                            <?php echo htmlspecialchars($sec['title']); ?>
                        </div>
                        <ul style="margin-left:18px;color:#333;line-height:1.9;">
                            <?php foreach ($sec['items'] as $it): ?>
                                <li><?php echo htmlspecialchars($it); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <aside class="page-card">
        <div style="font-size:16px;font-weight:900;color:#006400;margin-bottom:10px;">Centers</div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            <?php foreach ($centers as $key => $c): ?>
                <a href="center.php?c=<?php echo htmlspecialchars($key); ?>" style="text-decoration:none;">
                    <div style="padding:12px;border:1px solid #eee;border-radius:12px;<?php echo $key === $slug ? 'background:#F0F8F0;border-color:#cfe7cf;' : ''; ?>">
                        <div style="font-weight:900;color:#006400;">
                            <?php echo htmlspecialchars($c['name']); ?>
                        </div>
                        <div class="muted" style="font-size:12px;margin-top:4px;">
                            <?php echo htmlspecialchars(truncate_text($c['full'], 52)); ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </aside>
</div>

<?php include '../footer.php'; ?>
