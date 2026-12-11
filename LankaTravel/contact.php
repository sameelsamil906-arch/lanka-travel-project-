<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Contact Us';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && validateCsrfToken($_POST[CSRF_TOKEN_NAME] ?? null)) {
    // In production: store in complaints/contact table or send email
    $message = 'Thank you! Your message has been received. We will respond within 24 hours.';
}
include INCLUDES_PATH . '/header.php';
?>
<section class="page-hero page-hero--contact text-white">
    <div class="container py-5">
        <span class="eyebrow">We are here to help</span>
        <h1 class="fw-bold mt-2">Contact us</h1>
        <p class="mb-0 opacity-90">We're here to help 24/7</p>
    </div>
</section>
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <h4 class="fw-bold mb-4">Get in Touch</h4>
                <div class="d-flex gap-3 mb-4">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-geo-alt"></i></div>
                    <div>
                        <h6 class="fw-semibold mb-1">Address</h6>
                        <p class="text-muted mb-0">Colombo, Western Province, Sri Lanka</p>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-4">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-telephone"></i></div>
                    <div>
                        <h6 class="fw-semibold mb-1">Phone</h6>
                        <p class="text-muted mb-0">+94 11 234 5678</p>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-4">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-envelope"></i></div>
                    <div>
                        <h6 class="fw-semibold mb-1">Email</h6>
                        <p class="text-muted mb-0">support@lankatravel.lk</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card shadow-soft border-0">
                    <div class="card-body p-4">
                        <?php if ($message): ?>
                            <div class="alert alert-success"><?= e($message) ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <?= csrfField() ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Subject</label>
                                    <input type="text" name="subject" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Message</label>
                                    <textarea name="message" class="form-control" rows="5" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary px-4">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include INCLUDES_PATH . '/footer.php'; ?>
