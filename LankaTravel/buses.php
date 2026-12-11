<?php
/**
 * LankaTravel - Bus Booking Page
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Bus Booking';
$pageDescription = 'Book government, private, luxury and AC buses across Sri Lanka.';
$busLocations = [];

// Fetch approved buses
$buses = [];
try {
    $stmt = db()->query("
        SELECT v.*, 
               (SELECT image_path FROM vehicle_images WHERE vehicle_id = v.id AND is_primary = 1 LIMIT 1) as primary_image,
               vo.owner_name, vo.company_name,
               (SELECT r.origin FROM schedules s JOIN routes r ON r.id = s.route_id
                WHERE s.vehicle_id = v.id AND s.status = 'active' AND r.is_active = 1
                ORDER BY s.departure_time LIMIT 1) AS schedule_origin,
               (SELECT r.destination FROM schedules s JOIN routes r ON r.id = s.route_id
                WHERE s.vehicle_id = v.id AND s.status = 'active' AND r.is_active = 1
                ORDER BY s.departure_time LIMIT 1) AS schedule_destination
        FROM vehicles v
        LEFT JOIN vehicle_owners vo ON v.owner_id = vo.id
        WHERE v.category_id = 1 AND v.status IN ('approved', 'active')
        ORDER BY v.is_luxury DESC, v.is_ac DESC
    ");
    $buses = $stmt->fetchAll();
} catch (Exception $e) {}

try {
    $busLocations = db()->query("
        SELECT DISTINCT location
        FROM (
            SELECT origin AS location FROM routes WHERE category_id = 1 AND is_active = 1
            UNION
            SELECT destination AS location FROM routes WHERE category_id = 1 AND is_active = 1
        ) route_locations
        ORDER BY location
    ")->fetchAll(PDO::FETCH_COLUMN);
} catch (Throwable $e) {
    error_log('Could not load bus route locations: ' . $e->getMessage());
}
if (!$busLocations) {
    $busLocations = ['Colombo', 'Kandy', 'Galle', 'Jaffna', 'Anuradhapura'];
}

include INCLUDES_PATH . '/header.php';
?>

<section class="page-hero page-hero--bus text-white">
    <div class="container py-5">
        <span class="eyebrow">Travel by road</span>
        <h1 class="fw-bold mb-1"><i class="bi bi-bus-front me-2"></i>Bus Booking</h1>
        <p class="mb-0 opacity-90">Government • Private • Luxury • AC Buses across Sri Lanka</p>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <article class="vehicle-showcase-card">
                    <img src="<?= e(asset('images/vehicles/government-bus.jpg')) ?>" alt="Sri Lankan government bus" loading="lazy">
                    <div><span class="badge rounded-pill text-bg-success mb-2">Public service</span><h2 class="h5 fw-bold">Government buses</h2><p class="text-muted mb-0">Everyday connections linking towns and communities.</p></div>
                </article>
            </div>
            <div class="col-md-6">
                <article class="vehicle-showcase-card">
                    <img src="<?= e(asset('images/vehicles/private-intercity-bus.jpg')) ?>" alt="Sri Lankan private intercity bus" loading="lazy">
                    <div><span class="badge rounded-pill text-bg-warning mb-2">Intercity</span><h2 class="h5 fw-bold">Private buses</h2><p class="text-muted mb-0">Private and express services for popular routes.</p></div>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="py-4 bg-body-tertiary">
    <div class="container">
        <form action="<?= APP_URL ?>/search.php" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="type" value="bus">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">From</label>
                <select name="from" class="form-select" required>
                    <option value="">Origin</option>
                    <?php foreach ($busLocations as $location): ?>
                        <option value="<?= e($location) ?>"><?= e($location) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">To</label>
                <select name="to" class="form-select" required>
                    <option value="">Destination</option>
                    <?php foreach ($busLocations as $location): ?>
                        <option value="<?= e($location) ?>"><?= e($location) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Date</label>
                <input type="date" name="date" class="form-control" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Passengers</label>
                <select name="passengers" class="form-select">
                    <?php for ($i = 1; $i <= 6; $i++): ?>
                        <option value="<?= $i ?>"><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>Search
                </button>
            </div>
        </form>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h4 class="fw-bold mb-4">Available Buses</h4>
        <div class="row g-4">
            <?php if (!empty($buses)): ?>
                <?php foreach ($buses as $bus): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card vehicle-card">
                        <div class="position-relative">
                            <?php
                            $defaultImage = [
                                'government_bus' => 'government-bus.jpg',
                                'private_bus' => 'private-intercity-bus.jpg',
                                'luxury_bus' => 'luxury-coach.jpg',
                                'ac_bus' => 'luxury-coach.jpg',
                                'non_ac_bus' => 'private-intercity-bus.jpg',
                            ][$bus['type']] ?? 'private-intercity-bus.jpg';
                            $img = $bus['primary_image']
                                ? uploadUrl($bus['primary_image'])
                                : asset('images/vehicles/' . $defaultImage);
                            ?>
                            <img src="<?= e($img) ?>" class="card-img-top" alt="<?= e($bus['name']) ?>" loading="lazy"
                            >
                            <div class="vehicle-badge">
                                <?php if ($bus['is_luxury']): ?>
                                    <span class="badge bg-warning text-dark">Luxury</span>
                                <?php endif; ?>
                                <?php if ($bus['is_ac']): ?>
                                    <span class="badge bg-info">AC</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Non-AC</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-semibold mb-1"><?= e($bus['name']) ?></h5>
                            <p class="text-muted small mb-2">
                                <?= e($bus['make'] ?? '') ?> <?= e($bus['model'] ?? '') ?>
                                • <?= e($bus['capacity']) ?> seats
                            </p>
                            <?php if ($bus['schedule_origin'] && $bus['schedule_destination']): ?>
                                <p class="small text-muted mb-2"><?= e($bus['schedule_origin']) ?> → <?= e($bus['schedule_destination']) ?></p>
                            <?php endif; ?>
                            <?php if ($bus['company_name'] || $bus['owner_name']): ?>
                                <p class="small text-muted mb-2">
                                    <i class="bi bi-building me-1"></i>
                                    <?= e($bus['company_name'] ?: $bus['owner_name']) ?>
                                </p>
                            <?php endif; ?>
                            <?php if ($bus['features']): ?>
                                <?php $features = json_decode($bus['features'], true) ?: []; ?>
                                <div class="mb-3">
                                    <?php foreach (array_slice($features, 0, 4) as $f): ?>
                                        <span class="badge bg-light text-dark me-1 mb-1"><?= e($f) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="price-tag">
                                    <?= formatMoney((float)($bus['base_price'] ?? 0)) ?>
                                    <small>/seat</small>
                                </div>
                                <?php if ($bus['schedule_origin'] && $bus['schedule_destination']): ?>
                                    <a href="<?= APP_URL ?>/search.php?type=bus&vehicle=<?= e($bus['uuid']) ?>&from=<?= urlencode($bus['schedule_origin']) ?>&to=<?= urlencode($bus['schedule_destination']) ?>&date=<?= date('Y-m-d') ?>"
                                       class="btn btn-primary btn-sm">View schedules</a>
                                <?php else: ?>
                                    <span class="badge text-bg-light">Schedule pending</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="empty-state">
                        <img src="<?= e(asset('images/vehicles/government-bus.jpg')) ?>" alt="Sri Lankan government bus" loading="lazy">
                        <div>
                            <h3 class="h5 fw-bold">No buses are published yet</h3>
                            <p class="text-muted mb-3">Approved bus services will appear here when an operator adds them to the database.</p>
                            <a href="<?= APP_URL ?>/destinations.php" class="btn btn-primary">Explore destinations</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>
