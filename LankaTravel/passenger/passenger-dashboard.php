<?php
/**
 * LankaTravel - Passenger Dashboard
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

requireRole('passenger');

$user = currentUser();
$bookings = [];
$stats = ['total' => 0, 'upcoming' => 0, 'completed' => 0];

try {
    $stmt = db()->prepare("
        SELECT b.*, r.origin, r.destination, t.departure_datetime, v.name as vehicle_name
        FROM bookings b
        JOIN trips t ON b.trip_id = t.id
        JOIN routes r ON b.route_id = r.id
        JOIN vehicles v ON b.vehicle_id = v.id
        WHERE b.user_id = ?
        ORDER BY b.created_at DESC
        LIMIT 10
    ");
    $stmt->execute([currentUserId()]);
    $bookings = $stmt->fetchAll();

    $stmt = db()->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
    $stmt->execute([currentUserId()]);
    $stats['total'] = (int)$stmt->fetchColumn();

    $stmt = db()->prepare("
        SELECT COUNT(*) FROM bookings b
        JOIN trips t ON b.trip_id = t.id
        WHERE b.user_id = ? AND b.status = 'confirmed' AND t.departure_datetime > NOW()
    ");
    $stmt->execute([currentUserId()]);
    $stats['upcoming'] = (int)$stmt->fetchColumn();
} catch (Exception $e) {}

$pageTitle = 'Passenger Dashboard';
include INCLUDES_PATH . '/header.php';
?>

<section class="page-hero page-hero--destinations text-white">
    <div class="container py-4">
        <span class="eyebrow">Passenger workspace</span>
        <h2 class="fw-bold mb-0">Welcome, <?= e($user['display_name']) ?>!</h2>
        <p class="mb-0 opacity-90">Manage your bookings and travel plans</p>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card stat-card border-0">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-ticket-perforated"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0"><?= $stats['total'] ?></h3>
                            <small class="text-muted">Total Bookings</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-0">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0"><?= $stats['upcoming'] ?></h3>
                            <small class="text-muted">Upcoming Trips</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-0">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-star"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0">—</h3>
                            <small class="text-muted">Reviews Given</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-soft border-0">
                    <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                        <h5 class="fw-semibold mb-0">Recent Bookings</h5>
                        <a href="<?= APP_URL ?>/passenger/my-bookings.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($bookings)): ?>
                            <div class="empty-state m-3">
                                <img src="<?= e(asset('images/vehicles/hill-country-train.jpg')) ?>" alt="A Sri Lankan hill-country train journey" loading="lazy">
                                <div>
                                    <h3 class="h5 fw-bold">No bookings yet</h3>
                                    <p class="text-muted mb-3">After booking, your routes and ticket details will be listed here.</p>
                                    <a href="<?= APP_URL ?>/index.php#search" class="btn btn-primary">Search trips</a>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Reference</th>
                                            <th>Route</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($bookings as $b): ?>
                                        <tr>
                                            <td><code><?= e($b['booking_reference']) ?></code></td>
                                            <td><?= e($b['origin']) ?> → <?= e($b['destination']) ?></td>
                                            <td><?= formatDateTime($b['departure_datetime']) ?></td>
                                            <td>
                                                <span class="badge bg-<?= $b['status'] === 'confirmed' ? 'success' : ($b['status'] === 'cancelled' ? 'danger' : 'secondary') ?>">
                                                    <?= e(ucfirst($b['status'])) ?>
                                                </span>
                                            </td>
                                            <td><?= formatMoney((float)$b['final_amount']) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-soft border-0 mb-4">
                    <div class="card-body">
                        <h5 class="fw-semibold mb-3">Quick Actions</h5>
                        <div class="d-grid gap-2">
                            <a href="<?= APP_URL ?>/index.php#search" class="btn btn-primary">
                                <i class="bi bi-search me-2"></i>Search Trips
                            </a>
                            <a href="<?= APP_URL ?>/passenger/my-bookings.php" class="btn btn-outline-primary">
                                <i class="bi bi-ticket-perforated me-2"></i>My Bookings
                            </a>
                            <a href="<?= APP_URL ?>/passenger/my-profile.php" class="btn btn-outline-secondary">
                                <i class="bi bi-person me-2"></i>Edit Profile
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card shadow-soft border-0">
                    <div class="card-body">
                        <h6 class="fw-semibold">Account</h6>
                        <p class="small text-muted mb-1"><?= e($user['email']) ?></p>
                        <p class="small text-muted mb-0">Role: Passenger</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>
