<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <a href="../research-portal.php">Research Portal</a> / <span>Researchers</span>
    </div>
    <h1 class="page-title">Researchers</h1>
    <p class="page-subtitle">Meet our researchers, explore their profiles, publications, and SDG-aligned work.</p>
</div>

<div class="page-card">
    <div style="display:flex;justify-content:space-between;gap:14px;align-items:center;flex-wrap:wrap;margin-bottom:18px;">
        <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Directory</div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="../researchers.php?sdg=all">Filter by SDG</a>
            <a class="btn" href="../search.php">Search</a>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:12px;">
        <?php
        $researchers = [
            [
                'name' => 'Dr. Maria Santos',
                'title' => 'Professor of Agronomy',
                'dept' => 'College of Agriculture',
                'email' => 'msantos@tau.edu',
                'sdgs' => [2, 13, 15],
                'publications' => 24,
                'projects' => 8,
                'bio' => 'Specializes in sustainable agriculture and climate-resilient crop varieties.'
            ],
            [
                'name' => 'Dr. Jose Reyes',
                'title' => 'Associate Professor of Engineering',
                'dept' => 'College of Engineering',
                'email' => 'jreyes@tau.edu',
                'sdgs' => [9, 11, 7],
                'publications' => 18,
                'projects' => 5,
                'bio' => 'Focuses on IoT applications for smart farming and renewable energy systems.'
            ],
            [
                'name' => 'Dr. Ana Cruz',
                'title' => 'Assistant Professor of Nutrition',
                'dept' => 'College of Home Science',
                'email' => 'acruz@tau.edu',
                'sdgs' => [2, 3, 12],
                'publications' => 15,
                'projects' => 4,
                'bio' => 'Researches biofortification and nutritional enhancement of local crops.'
            ],
            [
                'name' => 'Dr. Carlos Mendoza',
                'title' => 'Professor of Environmental Science',
                'dept' => 'College of Arts and Sciences',
                'email' => 'cmendoza@tau.edu',
                'sdgs' => [13, 14, 15],
                'publications' => 32,
                'projects' => 10,
                'bio' => 'Expert in biodiversity conservation and ecosystem services.'
            ],
            [
                'name' => 'Dr. Liza Fernandez',
                'title' => 'Associate Professor of Economics',
                'dept' => 'College of Economics',
                'email' => 'lfernandez@tau.edu',
                'sdgs' => [1, 8, 10],
                'publications' => 21,
                'projects' => 6,
                'bio' => 'Studies rural development, agricultural economics, and food security.'
            ],
            [
                'name' => 'Dr. Roberto Lim',
                'title' => 'Professor of Biotechnology',
                'dept' => 'College of Science',
                'email' => 'rlim@tau.edu',
                'sdgs' => [2, 3, 9],
                'publications' => 28,
                'projects' => 9,
                'bio' => 'Works on genetic improvement and biotechnological applications in agriculture.'
            ]
        ];

        $sdgColors = [
            1 => '#E5243B', 2 => '#DDA63A', 3 => '#4C9F38', 4 => '#C5192D', 5 => '#FF3A21',
            6 => '#26BDE2', 7 => '#FCC30B', 8 => '#A21942', 9 => '#FD6925', 10 => '#DD1367',
            11 => '#FD9D24', 12 => '#BF8B2E', 13 => '#3F7E44', 14 => '#0A97D9', 15 => '#56C02B',
            16 => '#00689D', 17 => '#19486A'
        ];

        foreach ($researchers as $r):
        ?>
            <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                    <div style="width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg, #0f7a2a, #0b3b18);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;font-size:18px;">
                        <?php echo substr($r['name'], 0, 2); ?>
                    </div>
                    <div style="flex:1;">
                        <div style="font-weight:900;color:#0f2a0f;"><?php echo htmlspecialchars($r['name']); ?></div>
                        <div class="muted" style="font-size:13px;"><?php echo htmlspecialchars($r['title']); ?></div>
                    </div>
                </div>
                <div class="muted" style="margin-bottom:10px;line-height:1.6;"><?php echo htmlspecialchars($r['bio']); ?></div>
                <div style="margin-bottom:10px;">
                    <div class="meta-row">
                        <span class="meta-pill"><?php echo htmlspecialchars($r['publications']); ?> Publications</span>
                        <span class="meta-pill"><?php echo htmlspecialchars($r['projects']); ?> Projects</span>
                    </div>
                </div>
                <div style="margin-bottom:12px;">
                    <div style="font-weight:900;color:#0f2a0f;font-size:13px;">SDG Focus:</div>
                    <div style="margin-top:6px;display:flex;gap:6px;flex-wrap:wrap;">
                        <?php foreach ($r['sdgs'] as $sdg): ?>
                            <span class="meta-pill" style="background:<?php echo $sdgColors[$sdg] ?? '#666'; ?>;color:#fff;">SDG <?php echo $sdg; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="mailto:<?php echo htmlspecialchars($r['email']); ?>">Contact</a>
                    <a class="btn" href="search.php?q=<?php echo urlencode($r['name']); ?>">View Work</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="margin-top:22px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">SDG Overview</div>
        <div class="muted" style="margin-top:8px;line-height:1.7;">Our research contributes to multiple Sustainable Development Goals. Click to filter researchers by SDG focus.</div>
        <div style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;">
            <?php for ($i = 1; $i <= 17; $i++): ?>
                <a class="btn" href="../researchers.php?sdg=<?php echo $i; ?>" style="background:<?php echo $sdgColors[$i] ?? '#666'; ?>;color:#fff;padding:6px 12px;font-size:12px;">SDG <?php echo $i; ?></a>
            <?php endfor; ?>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
