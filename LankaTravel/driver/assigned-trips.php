<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
requireRole('driver');

$query = db()->prepare("
    SELECT t.id, t.trip_date, t.departure_datetime, t.arrival_datetime, t.status,
           r.origin, r.destination, v.name AS vehicle_name
    FROM trips t
    JOIN drivers d ON d.id = t.driver_id
    JOIN routes r ON r.id = t.route_id
    JOIN vehicles v ON v.id = t.vehicle_id
    WHERE d.user_id = ?
      AND v.category_id IN (1, 2)
      AND r.category_id = v.category_id
    ORDER BY t.departure_datetime DESC
    LIMIT 100
");
$query->execute([currentUserId()]);
$trips = $query->fetchAll();
$pageTitle = 'Assigned Trips';
include INCLUDES_PATH . '/header.php';
?>
<section class="page-hero page-hero--bus text-white">
    <div class="container py-4">
        <span class="eyebrow">Driver workspace</span>
        <h1 class="h2 fw-bold mt-2 mb-1">Assigned trips</h1>
        <p class="mb-0 opacity-90">Review your bus and train assignments and open trip controls.</p>
    </div>
</section>
<section class="container py-5">
    <?php if ($trips): ?>
        <div class="table-responsive card border-0 shadow-soft">
            <table class="table align-middle mb-0">
                <thead><tr><th>Trip</th><th>Date and time</th><th>Vehicle</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    <?php foreach ($trips as $trip): ?>
                        <tr>
                            <td><?= e($trip['origin']) ?> → <?= e($trip['destination']) ?></td>
                            <td><?= e($trip['departure_datetime']) ?></td>
                            <td><?= e($trip['vehicle_name']) ?></td>
                            <td><span class="badge text-bg-success"><?= e($trip['status']) ?></span></td>
                            <td><a href="<?= APP_URL ?>/driver/trip-controls.php" class="btn btn-sm btn-outline-primary">Trip controls</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <img src="<?= e(asset('images/vehicles/private-intercity-bus.jpg')) ?>" alt="Intercity bus on a Sri Lankan road" loading="lazy">
            <div>
                <h2 class="h4 fw-bold">No trips assigned yet</h2>
                <p class="text-muted mb-3">When an owner or administrator assigns a scheduled service to your driver account, it will appear here. No trip data has been fabricated.</p>
                <a href="<?= APP_URL ?>/driver/driver-dashboard.php" class="btn btn-primary">Back to dashboard</a>
            </div>
        </div>
    <?php endif; ?>
</section>
<?php include INCLUDES_PATH . '/footer.php'; ?>
