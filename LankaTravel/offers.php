<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Offers & Discounts';
$offers = [];
try {
    $stmt = db()->query("SELECT * FROM offers WHERE is_active = 1 AND valid_from <= NOW() AND valid_to >= NOW() ORDER BY id DESC");
    $offers = $stmt->fetchAll();
} catch (Exception $e) {}
include INCLUDES_PATH . '/header.php';
?>
<section class="page-hero page-hero--offers text-white">
    <div class="container py-5">
        <span class="eyebrow">Good journeys, better value</span>
        <h1 class="fw-bold mt-2">Special offers</h1>
        <p class="mb-0 opacity-90">Save more on your journeys across Sri Lanka</p>
    </div>
</section>
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php if (!empty($offers)): ?>
                <?php foreach ($offers as $o): ?>
                <div class="col-md-6">
                    <div class="card shadow-soft border-0 h-100">
                        <div class="card-body p-4">
                            <span class="badge bg-warning text-dark mb-2">
                                <?= $o['discount_type'] === 'percentage' ? e($o['discount_value']) . '% OFF' : 'Rs. ' . e($o['discount_value']) . ' OFF' ?>
                            </span>
                            <h4 class="fw-bold"><?= e($o['title']) ?></h4>
                            <p class="text-muted"><?= e($o['description']) ?></p>
                            <small class="text-muted">Valid until <?= formatDate($o['valid_to']) ?></small>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="empty-state">
                        <img src="<?= e(asset('images/destinations/nuwara-eliya-horton-plains.jpg')) ?>" alt="Horton Plains in Nuwara Eliya District" loading="lazy">
                        <div>
                            <h2 class="h4 fw-bold">No active offers right now</h2>
                            <p class="text-muted mb-3">Offers will appear here when they are available. You can still browse published bus and train services.</p>
                            <a href="<?= APP_URL ?>/index.php#search" class="btn btn-primary">Search trips</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php include INCLUDES_PATH . '/footer.php'; ?>
