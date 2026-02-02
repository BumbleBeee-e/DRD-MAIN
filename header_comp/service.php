<?php
require_once '../functions.php';

$slug = isset($_GET['s']) ? strtolower(trim($_GET['s'])) : '';

$services = [
    'rkmc' => [
        'name' => 'RKMC',
        'title' => 'Knowledge Management Service Desk',
        'accent' => '#006400',
        'subtitle' => 'Support for archiving, cataloguing, and managing research outputs.',
        'highlights' => ['Repository submission assistance', 'Document formatting guidance', 'Output cataloguing and indexing']
    ],
    'rrtc' => [
        'name' => 'RRTC',
        'title' => 'Research Training & Coaching',
        'accent' => '#0f2a0f',
        'subtitle' => 'Workshops and coaching for research capability development.',
        'highlights' => ['Training programs', 'Mentoring sessions', 'Workshop facilitation']
    ],
    'ccocrabl' => [
        'name' => 'CCOCRABL',
        'title' => 'Partnership & Linkages Support',
        'accent' => '#228B22',
        'subtitle' => 'Facilitating collaborations and external partnerships for projects.',
        'highlights' => ['Stakeholder coordination', 'Partnership documentation support', 'Community engagement']
    ],
    'arec' => [
        'name' => 'AREC',
        'title' => 'Applied Research Implementation Support',
        'accent' => '#2f6b2f',
        'subtitle' => 'Guidance for implementing, monitoring, and evaluating applied research.',
        'highlights' => ['Implementation guidance', 'Monitoring and evaluation', 'Field validation']
    ],
    'brtc' => [
        'name' => 'BRTC',
        'title' => 'Research Translation & Innovation Support',
        'accent' => '#1e5631',
        'subtitle' => 'Support to translate research outputs into usable innovations.',
        'highlights' => ['Innovation packaging', 'Pilot deployment guidance', 'Industry engagement support']
    ],
    'itso' => [
        'name' => 'ITSO',
        'title' => 'IP & Technology Support',
        'accent' => '#145a32',
        'subtitle' => 'Assistance for IP awareness, documentation, and commercialization readiness.',
        'highlights' => ['IP consultation', 'Documentation support', 'Tech transfer readiness']
    ],
    'smart' => [
        'name' => 'SMART',
        'title' => 'Monitoring & Reporting Assistance',
        'accent' => '#0b3d2e',
        'subtitle' => 'Support for monitoring deliverables, metrics, and research reporting.',
        'highlights' => ['KPI tracking support', 'Report consolidation', 'Data summaries']
    ],
    'reo' => [
        'name' => 'REO',
        'title' => 'Ethics Review Guidance',
        'accent' => '#0f2a0f',
        'subtitle' => 'Guidance on ethics submission, compliance, and documentation.',
        'highlights' => ['Ethics submission guidance', 'Consent and privacy templates', 'Compliance reminders']
    ],
];

$service = $services[$slug] ?? null;
if (!$service) {
    $slug = 'rkmc';
    $service = $services[$slug];
}

$page_title = $service['name'] . ' - Services';
?>
<?php include '../header.php'; ?>

<div class="page-hero" style="border-left:6px solid <?php echo htmlspecialchars($service['accent']); ?>;">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>Services</span> / <span><?php echo htmlspecialchars($service['name']); ?></span>
    </div>
    <h1 class="page-title"><?php echo htmlspecialchars($service['title']); ?></h1>
    <p class="page-subtitle"><?php echo htmlspecialchars($service['subtitle']); ?></p>
</div>

<div class="page-grid">
    <div class="page-card">
        <div class="meta-row">
            <span class="meta-pill">Service</span>
            <span class="meta-pill"><?php echo htmlspecialchars($service['name']); ?></span>
        </div>

        <div class="list-grid" style="margin-top:14px;">
            <div class="list-item">
                <div class="list-item-body">
                    <div style="font-weight:900;color:<?php echo htmlspecialchars($service['accent']); ?>;margin-bottom:8px;">Service Highlights</div>
                    <ul style="margin-left:18px;line-height:1.9;">
                        <?php foreach ($service['highlights'] as $h): ?>
                            <li><?php echo htmlspecialchars($h); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <div class="list-item">
                <div class="list-item-body">
                    <div style="font-weight:900;color:<?php echo htmlspecialchars($service['accent']); ?>;margin-bottom:8px;">How to Request</div>
                    <ol style="margin-left:18px;line-height:1.9;">
                        <li>Prepare your request details and supporting documents.</li>
                        <li>Coordinate with DRD for scheduling and requirements.</li>
                        <li>Receive guidance and follow recommended action steps.</li>
                    </ol>
                </div>
            </div>
            <div class="list-item">
                <div class="list-item-body">
                    <div style="font-weight:900;color:<?php echo htmlspecialchars($service['accent']); ?>;margin-bottom:8px;">Expected Outputs</div>
                    <ul style="margin-left:18px;line-height:1.9;">
                        <li>Clear action plan and guidance notes</li>
                        <li>Templates/checklists where applicable</li>
                        <li>Next-step recommendations for compliance/quality</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <aside class="page-card">
        <div style="font-size:16px;font-weight:900;color:#006400;margin-bottom:10px;">Services</div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            <?php foreach ($services as $key => $s): ?>
                <a href="service.php?s=<?php echo htmlspecialchars($key); ?>" style="text-decoration:none;">
                    <div style="padding:12px;border:1px solid #eee;border-radius:12px;<?php echo $key === $slug ? 'background:#F0F8F0;border-color:#cfe7cf;' : ''; ?>">
                        <div style="font-weight:900;color:#006400;">
                            <?php echo htmlspecialchars($s['name']); ?>
                        </div>
                        <div class="muted" style="font-size:12px;margin-top:4px;">
                            <?php echo htmlspecialchars(truncate_text($s['title'], 52)); ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </aside>
</div>

<?php include '../footer.php'; ?>
