<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Sri Lanka Destinations';
$pageDescription = 'Discover a landmark attraction in each of Sri Lanka’s 25 districts.';
$destinations = [];

try {
    $destinations = db()->query("
        SELECT district, province, attraction, description, image_file
        FROM tourist_destinations
        WHERE is_active = 1
        ORDER BY id
    ")->fetchAll();
} catch (Throwable $error) {
    error_log('Could not load district destinations: ' . $error->getMessage());
}

include INCLUDES_PATH . '/header.php';
?>
<section class="page-hero page-hero--destinations text-white">
    <div class="container py-5">
        <span class="eyebrow">Explore the island</span>
        <h1 class="display-5 fw-bold mt-2">25 districts. Countless stories.</h1>
        <p class="lead mb-0">Find a famous Sri Lankan place in every district, from the northern coast to the hill country.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if ($destinations): ?>
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <h2 class="h3 fw-bold mb-1">Places to discover</h2>
                    <p class="text-muted mb-0">One featured landmark for each district.</p>
                </div>
                <span class="badge rounded-pill text-bg-success"><?= count($destinations) ?> districts</span>
            </div>
            <div class="row g-4">
                <?php foreach ($destinations as $destination): ?>
                    <div class="col-sm-6 col-lg-4">
                        <article class="card destination-card h-100 border-0 shadow-soft">
                            <img
                                src="<?= e(asset('images/destinations/' . basename($destination['image_file']))) ?>"
                                class="card-img-top"
                                alt="<?= e($destination['attraction'] . ', ' . $destination['district'] . ' District') ?>"
                                loading="lazy"
                            >
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                    <span class="badge rounded-pill text-bg-success"><?= e($destination['province']) ?> Province</span>
                                    <span class="small text-muted"><?= e($destination['district']) ?></span>
                                </div>
                                <h3 class="h5 fw-bold mb-2"><?= e($destination['attraction']) ?></h3>
                                <p class="text-muted small mb-0"><?= e($destination['description']) ?></p>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <img src="<?= e(asset('images/destinations/galle-galle-fort.jpg')) ?>" alt="Galle Fort" loading="lazy">
                <div>
                    <h2 class="h4 fw-bold">Destination guide is being prepared</h2>
                    <p class="text-muted mb-3">The district directory will appear after the destination database migration is applied.</p>
                    <a class="btn btn-primary" href="<?= APP_URL ?>/index.php#search">Search available trips</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php include INCLUDES_PATH . '/footer.php'; ?>
