<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<?php
$roles = [
    [
        'title' => 'Research Assistant (Project-Based)',
        'dept' => 'Department of Research and Development',
        'type' => 'Contract',
        'desc' => 'Supports research documentation, coordination, data preparation, and reporting under DRD projects.',
        'req' => ['Strong writing skills', 'Basic data handling', 'Coordination and documentation'],
    ],
    [
        'title' => 'Program Support Staff (R&D)',
        'dept' => 'DRD Operations',
        'type' => 'Administrative',
        'desc' => 'Assists in scheduling, records management, and internal tracking of research and extension activities.',
        'req' => ['Organized workflow', 'Office tools proficiency', 'Professional communication'],
    ],
    [
        'title' => 'Student Intern / OJT',
        'dept' => 'DRD Support',
        'type' => 'Internship',
        'desc' => 'Assists with knowledge products, event support, and content packaging for dissemination.',
        'req' => ['Willingness to learn', 'Teamwork', 'Basic design or writing is an advantage'],
    ],
];
?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>Careers</span>
    </div>
    <h1 class="page-title">Careers</h1>
    <p class="page-subtitle">Professional opportunities to contribute to TAU’s research, development, and knowledge services.</p>
</div>

<div class="page-card">
    <div style="border-radius:16px;padding:18px;background:linear-gradient(135deg, rgba(15,122,42,.12), rgba(11,59,24,.18));">
        <div style="display:flex;justify-content:space-between;gap:14px;align-items:flex-start;flex-wrap:wrap;">
            <div style="min-width:260px;flex:1;">
                <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Work with DRD</div>
                <div class="muted" style="margin-top:8px;line-height:1.7;">Join a team that supports quality research, innovation, and community impact. Opportunities may vary based on projects and institutional needs.</div>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a class="btn" href="announcements.php">View Announcements</a>
                <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="news-events.php">News & Events</a>
            </div>
        </div>
    </div>

    <div style="margin-top:18px;display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
        <?php foreach ($roles as $r): ?>
            <?php
            $modalBody = '<p><strong>' . htmlspecialchars($r['title'], ENT_QUOTES) . '</strong></p>'
                . '<p><strong>Unit:</strong> ' . htmlspecialchars($r['dept'], ENT_QUOTES) . '</p>'
                . '<p><strong>Type:</strong> ' . htmlspecialchars($r['type'], ENT_QUOTES) . '</p>'
                . '<p>' . htmlspecialchars($r['desc'], ENT_QUOTES) . '</p>'
                . '<p><strong>Requirements:</strong> ' . htmlspecialchars(implode(', ', $r['req']), ENT_QUOTES) . '</p>';
            ?>
            <div style="border:1px solid #eee;border-radius:16px;padding:16px;background:linear-gradient(180deg, rgba(255,255,255,1), rgba(11,59,24,.05));">
                <div class="meta-row">
                    <span class="meta-pill"><?php echo htmlspecialchars($r['type']); ?></span>
                    <span class="meta-pill">DRD</span>
                </div>
                <div style="font-weight:900;color:#006400;font-size:18px;margin-top:10px;line-height:1.3;">
                    <?php echo htmlspecialchars($r['title']); ?>
                </div>
                <div class="muted" style="margin-top:8px;line-height:1.6;">
                    <?php echo htmlspecialchars($r['desc']); ?>
                </div>
                <div style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;">
                    <?php foreach ($r['req'] as $req): ?>
                        <span class="meta-pill"><?php echo htmlspecialchars($req); ?></span>
                    <?php endforeach; ?>
                </div>
                <div style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap;">
                    <button type="button" class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" data-open-modal="1" data-modal-title="<?php echo htmlspecialchars($r['title'], ENT_QUOTES); ?>" data-modal-body="<?php echo htmlspecialchars($modalBody, ENT_QUOTES); ?>">View Details</button>
                    <a class="btn" href="mailto:drd@school.edu?subject=<?php echo rawurlencode('Application Inquiry: ' . $r['title']); ?>">Email DRD</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="margin-top:22px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">Application Steps</div>
        <div style="margin-top:10px;display:grid;grid-template-columns:repeat(4, minmax(0, 1fr));gap:12px;">
            <div style="border:1px solid #f0f0f0;border-radius:14px;padding:14px;">
                <div class="meta-row"><span class="meta-pill">1</span></div>
                <div class="muted" style="margin-top:8px;line-height:1.6;">Prepare your CV and a brief cover letter.</div>
            </div>
            <div style="border:1px solid #f0f0f0;border-radius:14px;padding:14px;">
                <div class="meta-row"><span class="meta-pill">2</span></div>
                <div class="muted" style="margin-top:8px;line-height:1.6;">Email your application to DRD with the role title.</div>
            </div>
            <div style="border:1px solid #f0f0f0;border-radius:14px;padding:14px;">
                <div class="meta-row"><span class="meta-pill">3</span></div>
                <div class="muted" style="margin-top:8px;line-height:1.6;">Await screening and interview scheduling.</div>
            </div>
            <div style="border:1px solid #f0f0f0;border-radius:14px;padding:14px;">
                <div class="meta-row"><span class="meta-pill">4</span></div>
                <div class="muted" style="margin-top:8px;line-height:1.6;">Onboarding and deployment based on requirements.</div>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
