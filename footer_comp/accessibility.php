<?php
require_once '../functions.php';
?>
<?php include '../header.php'; ?>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>Accessibility</span>
    </div>
    <h1 class="page-title">Accessibility</h1>
    <p class="page-subtitle">Our commitment to making the DRD website accessible to all users.</p>
</div>

<div class="page-card">
    <div style="border-radius:16px;padding:18px;background:linear-gradient(135deg, rgba(15,122,42,.12), rgba(11,59,24,.18));">
        <div style="font-weight:900;color:#0f2a0f;font-size:18px;">Goal</div>
        <div class="muted" style="margin-top:8px;line-height:1.7;">We strive to provide an inclusive experience for all visitors, including those with disabilities, by following best practices for web accessibility.</div>
    </div>

    <div style="margin-top:18px;display:flex;flex-direction:column;gap:16px;">
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">What We Do</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">We use semantic HTML, provide alternative text for images, ensure keyboard navigation, and maintain sufficient color contrast. We also aim for responsive design across devices.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Known Limitations</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">Some older documents or third-party content may not fully meet current accessibility standards. We are working to improve these areas.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Feedback</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">If you encounter accessibility barriers or have suggestions, please contact us. Your feedback helps us improve.</div>
        </div>
        <div style="border:1px solid #eee;border-radius:16px;padding:16px;">
            <div style="font-weight:900;color:#006400;">Standards</div>
            <div class="muted" style="margin-top:8px;line-height:1.7;">We aim to conform to WCAG 2.1 Level AA guidelines and relevant local regulations for digital accessibility.</div>
        </div>
    </div>

    <div style="margin-top:22px;border:1px solid #eee;border-radius:16px;padding:16px;">
        <div style="font-weight:900;color:#0f2a0f;">Contact Us</div>
        <div class="muted" style="margin-top:8px;line-height:1.7;">For accessibility-related questions or requests, please reach out.</div>
        <div style="margin-top:12px;">
            <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="mailto:drdoffice@tau.edu?subject=Accessibility Feedback">Send Feedback</a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
