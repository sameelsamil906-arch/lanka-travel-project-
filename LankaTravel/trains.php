<?php
/**
 * LankaTravel - Train Booking
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Train Booking';
$pageDescription = 'Explore Sri Lanka Railways and search for published train services.';
$trains = [];
$trainLocations = [];

try {
    $trains = db()->query("
        SELECT v.*,
               (SELECT image_path FROM vehicle_images WHERE vehicle_id = v.id AND is_primary = 1 LIMIT 1) AS primary_image,
               (SELECT GROUP_CONCAT(DISTINCT CONCAT(r.origin, ' - ', r.destination) ORDER BY s.departure_time SEPARATOR ', ')
                FROM schedules s
                JOIN routes r ON r.id = s.route_id
                WHERE s.vehicle_id = v.id AND s.status = 'active' AND r.is_active = 1) AS route_summary,
               (SELECT r.origin FROM schedules s JOIN routes r ON r.id = s.route_id
                WHERE s.vehicle_id = v.id AND s.status = 'active' AND r.is_active = 1
                ORDER BY s.departure_time LIMIT 1) AS schedule_origin,
               (SELECT r.destination FROM schedules s JOIN routes r ON r.id = s.route_id
                WHERE s.vehicle_id = v.id AND s.status = 'active' AND r.is_active = 1
                ORDER BY s.departure_time LIMIT 1) AS schedule_destination
        FROM vehicles v
        WHERE v.category_id = 2 AND v.status IN ('approved', 'active')
        ORDER BY v.name
    ")->fetchAll();

    $trainLocations = db()->query("
        SELECT DISTINCT location
        FROM (
            SELECT origin AS location FROM routes WHERE category_id = 2 AND is_active = 1
            UNION
            SELECT destination AS location FROM routes WHERE category_id = 2 AND is_active = 1
        ) route_locations
        ORDER BY location
    ")->fetchAll(PDO::FETCH_COLUMN);
} catch (Throwable $error) {
    error_log('Could not load train services: ' . $error->getMessage());
}

include INCLUDES_PATH . '/header.php';
?>
<section class="page-hero page-hero--train text-white">
    <div class="container py-5">
        <span class="eyebrow">Take the scenic route</span>
        <h1 class="display-5 fw-bold mt-2"><i class="bi bi-train-front me-2"></i>Train journeys</h1>
        <p class="lead mb-0">Search published Sri Lanka Railways services and enjoy the journey.</p>
    </div>
</section>

<section class="py-4 bg-body-tertiary">
    <div class="container">
        <form action="<?= APP_URL ?>/search.php" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="type" value="train">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">From station</label>
                <select name="from" class="form-select" required>
                    <option value="">Select</option>
                    <?php foreach ($trainLocations as $location): ?>
                        <option value="<?= e($location) ?>"><?= e($location) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">To station</label>
                <select name="to" class="form-select" required>
                    <option value="">Select</option>
                    <?php foreach ($trainLocations as $location): ?>
                        <option value="<?= e($location) ?>"><?= e($location) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Date</label>
                <input type="date" name="date" class="form-control" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Class</label>
                <select name="class" class="form-select">
                    <option value="">Any</option>
                    <option value="first">1st Class</option>
                    <option value="second">2nd Class</option>
                    <option value="third">3rd Class</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Search trains</button>
            </div>
        </form>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <h2 class="h3 fw-bold mb-1">Published train services</h2>
                <p class="text-muted mb-0">Services below are loaded from the transport database.</p>
            </div>
            <img class="train-line-photo" src="<?= e(asset('images/vehicles/image.jpg')) ?>" alt="Sri Lanka Railways train" loading="lazy">
        </div>
        <?php if ($trains): ?>
            <div class="row g-4">
                <?php foreach ($trains as $train): ?>
                    <?php
                    $defaultImage = $train['type'] === 'intercity_train' ? 'hill-country-train.jpg' : 'image.jpg';
                    $image = $train['primary_image']
                        ? uploadUrl($train['primary_image'])
                        : asset('images/vehicles/' . $defaultImage);
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="card vehicle-card h-100">
                            <img src="<?= e($image) ?>" class="card-img-top" alt="<?= e($train['name']) ?>" loading="lazy">
                            <div class="card-body d-flex flex-column">
                                <span class="badge rounded-pill text-bg-success align-self-start mb-2"><?= e(ucwords(str_replace('_', ' ', $train['type']))) ?></span>
                                <h3 class="h5 fw-bold"><?= e($train['name']) ?></h3>
                                <p class="text-muted small"><?= e($train['route_summary'] ?: 'No route schedule published yet') ?></p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <div class="text-muted small"><?= e($train['capacity']) ?> seats</div>
                                    <?php if ($train['route_summary']): ?>
                                        <a href="<?= APP_URL ?>/search.php?type=train&vehicle=<?= e($train['uuid']) ?>&from=<?= urlencode($train['schedule_origin']) ?>&to=<?= urlencode($train['schedule_destination']) ?>&date=<?= date('Y-m-d') ?>"
                                           class="btn btn-primary btn-sm">View schedules</a>
                                    <?php else: ?>
                                        <span class="badge text-bg-light">Schedule pending</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <img src="<?= e(asset('images/vehicles/hill-country-train.jpg')) ?>" alt="Train crossing Sri Lanka's hill country" loading="lazy">
                <div>
                    <h2 class="h4 fw-bold">No train services published yet</h2>
                    <p class="text-muted mb-3">The train directory will show services as soon as they are added to the database. You can still browse the island's destinations.</p>
                    <a href="<?= APP_URL ?>/destinations.php" class="btn btn-primary">Explore destinations</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php include INCLUDES_PATH . '/footer.php'; ?>
