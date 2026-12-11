<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
requireRole('driver');
$pageTitle = 'Driver Dashboard';
$profile = currentUser()['profile'] ?? [];
$q = db()->prepare("SELECT t.id,t.trip_date,t.departure_datetime,t.status,r.origin,r.destination,v.name vehicle_name FROM trips t JOIN drivers d ON d.id=t.driver_id JOIN routes r ON r.id=t.route_id JOIN vehicles v ON v.id=t.vehicle_id WHERE d.user_id=? AND v.category_id IN (1,2) AND r.category_id=v.category_id AND t.trip_date>=CURDATE() AND t.status IN ('scheduled','boarding','in_transit','delayed') ORDER BY t.departure_datetime LIMIT 5");
$q->execute([currentUserId()]); $assignedTrips = $q->fetchAll();
include INCLUDES_PATH . '/header.php';
?>
<section class="page-hero page-hero--bus text-white">
    <div class="container py-4">
        <span class="eyebrow">Driver workspace</span>
        <h2 class="fw-bold">Driver Dashboard</h2>
        <p class="mb-0 opacity-90">Hello, <?= e(($profile['first_name'] ?? '') . ' ' . ($profile['last_name'] ?? '')) ?></p>
    </div>
</section>
<section class="py-4">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card stat-card border-0 text-center">
                    <div class="card-body">
                        <h3 class="fw-bold"><?= e($profile['total_trips'] ?? 0) ?></h3>
                        <small class="text-muted">Total Trips</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-0 text-center">
                    <div class="card-body">
                        <h3 class="fw-bold"><?= e($profile['rating'] ?? '0.00') ?></h3>
                        <small class="text-muted">Rating</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-0 text-center">
                    <div class="card-body">
                        <h3 class="fw-bold"><?= e($profile['status'] ?? '—') ?></h3>
                        <small class="text-muted">Status</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2 mb-4 flex-wrap">
            <a href="<?= APP_URL ?>/driver/assigned-trips.php" class="btn btn-success">Assigned Trips</a>
            <a href="<?= APP_URL ?>/driver/trip-controls.php" class="btn btn-outline-success">Trip Controls</a>
        </div>
        <div class="card shadow-soft border-0">
            <div class="card-body">
                <h5 class="fw-semibold">Upcoming assigned trips</h5>
                <?php if (!$assignedTrips): ?>
                    <div class="empty-state empty-state--compact">
                        <img src="<?= e(asset('images/vehicles/government-bus.jpg')) ?>" alt="Sri Lankan bus service" loading="lazy">
                        <div>
                            <p class="fw-semibold mb-1">No upcoming trips are assigned to this account.</p>
                            <p class="text-muted small mb-2">Your dashboard will list scheduled services once an owner or administrator assigns them.</p>
                            <a href="<?= APP_URL ?>/driver/assigned-trips.php" class="btn btn-sm btn-outline-primary">View all assignments</a>
                        </div>
                    </div>
                <?php else: foreach ($assignedTrips as $trip): ?>
                    <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom py-3 gap-2">
                        <div><strong><?= e($trip['origin']) ?> → <?= e($trip['destination']) ?></strong><div class="small text-muted"><?= e($trip['vehicle_name']) ?> · <?= e($trip['departure_datetime']) ?> · <?= e($trip['status']) ?></div></div>
                        <a class="btn btn-sm btn-outline-success" href="<?= APP_URL ?>/driver/trip-controls.php">Manage trips</a>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include INCLUDES_PATH . '/footer.php'; ?>
