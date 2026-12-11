<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
requireRole('owner');
$pageTitle = 'Owner Dashboard';
$profile = currentUser()['profile'] ?? [];
$vehicles = [];
$bookingCount = 0; $activeTrips = 0;
try {
    $stmt = db()->prepare("SELECT * FROM vehicles WHERE owner_id = ? AND category_id IN (1,2) ORDER BY created_at DESC");
    $stmt->execute([$profile['id'] ?? 0]);
    $vehicles = $stmt->fetchAll();
    $ownerId = (int)($profile['id'] ?? 0);
    $q = db()->prepare("SELECT COUNT(*) FROM bookings b JOIN vehicles v ON v.id=b.vehicle_id JOIN routes r ON r.id=b.route_id WHERE v.owner_id=? AND v.category_id IN (1,2) AND r.category_id=v.category_id"); $q->execute([$ownerId]); $bookingCount=(int)$q->fetchColumn();
    $q = db()->prepare("SELECT COUNT(*) FROM trips t JOIN vehicles v ON v.id=t.vehicle_id JOIN routes r ON r.id=t.route_id WHERE v.owner_id=? AND v.category_id IN (1,2) AND r.category_id=v.category_id AND t.status IN ('scheduled','boarding','in_transit')"); $q->execute([$ownerId]); $activeTrips=(int)$q->fetchColumn();
} catch (Exception $e) {}
include INCLUDES_PATH . '/header.php';
?>
<section class="page-hero page-hero--bus text-white">
    <div class="container py-4">
        <span class="eyebrow">Operator workspace</span>
        <h2 class="fw-bold">Owner Dashboard</h2>
        <p class="mb-0 opacity-90"><?= e($profile['company_name'] ?? $profile['owner_name'] ?? 'Vehicle Owner') ?></p>
    </div>
</section>
<section class="py-4">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card stat-card border-0 text-center">
                    <div class="card-body">
                        <h3 class="fw-bold"><?= count($vehicles) ?></h3>
                        <small class="text-muted">Vehicles</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-0 text-center">
                    <div class="card-body">
                        <h3 class="fw-bold"><?= $activeTrips ?></h3>
                        <small class="text-muted">Active Trips</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-0 text-center">
                    <div class="card-body">
                        <h3 class="fw-bold"><?= $bookingCount ?></h3>
                        <small class="text-muted">Bookings</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2 mb-4 flex-wrap">
            <a href="<?= APP_URL ?>/owner/vehicles.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Vehicle</a>
            <a href="<?= APP_URL ?>/owner/vehicles.php" class="btn btn-outline-primary">Manage Vehicles</a>
            <a href="<?= APP_URL ?>/owner/manage-routes.php" class="btn btn-outline-secondary">Routes</a>
            <a href="<?= APP_URL ?>/owner/manage-schedules.php" class="btn btn-outline-secondary">Schedules</a>
            <a href="<?= APP_URL ?>/owner/owner-bookings.php" class="btn btn-outline-success">Bookings</a>
        </div>
        <div class="card shadow-soft border-0">
            <div class="card-header bg-transparent"><h5 class="mb-0">My Vehicles</h5></div>
            <div class="card-body">
                <?php if (empty($vehicles)): ?>
                    <div class="empty-state empty-state--compact">
                        <img src="<?= e(asset('images/vehicles/private-intercity-bus.jpg')) ?>" alt="Private intercity bus" loading="lazy">
                        <div>
                            <h3 class="h5 fw-bold">No vehicles added yet</h3>
                            <p class="text-muted small mb-2">Submit a bus or train to start setting up your transport services.</p>
                            <a href="<?= APP_URL ?>/owner/vehicles.php" class="btn btn-sm btn-primary">Add a vehicle</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead><tr><th>Name</th><th>Registration</th><th>Type</th><th>Status</th><th>Capacity</th></tr></thead>
                            <tbody>
                            <?php foreach ($vehicles as $v): ?>
                                <tr>
                                    <td><?= e($v['name']) ?></td>
                                    <td><?= e($v['registration_number']) ?></td>
                                    <td><?= e(ucfirst(str_replace('_',' ',$v['type']))) ?></td>
                                    <td><span class="badge bg-<?= $v['status']==='approved'||$v['status']==='active'?'success':($v['status']==='pending'?'warning':'secondary') ?>"><?= e($v['status']) ?></span></td>
                                    <td><?= e($v['capacity']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include INCLUDES_PATH . '/footer.php'; ?>
