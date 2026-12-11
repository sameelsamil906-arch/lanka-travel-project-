<?php
/**
 * LankaTravel - Super Admin Dashboard
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

requireRole('super_admin');

$stats = [
    'users' => 0, 'vehicles' => 0, 'bookings' => 0,
    'pending_vehicles' => 0, 'pending_owners' => 0
];

try {
    $stats['users'] = (int) db()->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $stats['vehicles'] = (int) db()->query("SELECT COUNT(*) FROM vehicles WHERE category_id IN (1,2)")->fetchColumn();
    $stats['bookings'] = (int) db()->query("SELECT COUNT(*) FROM bookings b JOIN routes r ON r.id=b.route_id JOIN vehicles v ON v.id=b.vehicle_id WHERE r.category_id IN (1,2) AND v.category_id=r.category_id")->fetchColumn();
    $stats['pending_vehicles'] = (int) db()->query("SELECT COUNT(*) FROM vehicles WHERE status='pending' AND category_id IN (1,2)")->fetchColumn();
    $stats['pending_owners'] = (int) db()->query("SELECT COUNT(*) FROM vehicle_owners WHERE status='pending'")->fetchColumn();
} catch (Exception $e) {}

$pageTitle = 'Admin Dashboard';
include INCLUDES_PATH . '/header.php';
?>

<section class="bg-dark text-white py-4">
    <div class="container">
        <h2 class="fw-bold mb-0"><i class="bi bi-shield-lock me-2"></i>Super Admin Dashboard</h2>
        <p class="mb-0 opacity-75">Full system control • LankaTravel</p>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-6 col-md-4 col-lg">
                <div class="card stat-card border-0 text-center">
                    <div class="card-body">
                        <h3 class="fw-bold text-primary"><?= $stats['users'] ?></h3>
                        <small class="text-muted">Users</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg">
                <div class="card stat-card border-0 text-center">
                    <div class="card-body">
                        <h3 class="fw-bold text-success"><?= $stats['vehicles'] ?></h3>
                        <small class="text-muted">Vehicles</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg">
                <div class="card stat-card border-0 text-center">
                    <div class="card-body">
                        <h3 class="fw-bold text-info"><?= $stats['bookings'] ?></h3>
                        <small class="text-muted">Bookings</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg">
                <div class="card stat-card border-0 text-center">
                    <div class="card-body">
                        <h3 class="fw-bold text-danger"><?= $stats['pending_vehicles'] ?></h3>
                        <small class="text-muted">Pending Vehicles</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg">
                <div class="card stat-card border-0 text-center">
                    <div class="card-body">
                        <h3 class="fw-bold text-secondary"><?= $stats['pending_owners'] ?></h3>
                        <small class="text-muted">Pending Owners</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-soft border-0">
                    <div class="card-header bg-transparent">
                        <h5 class="fw-semibold mb-0">Management Panels</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <?php
                            $panels = [
                                ['Users', 'manage.php?section=users', 'people', 'primary'],
                                ['Drivers', 'manage.php?section=drivers', 'person-badge', 'success'],
                                ['Owners', 'manage.php?section=owners', 'building', 'info'],
                                ['Companies', 'manage.php?section=companies', 'briefcase', 'warning'],
                                ['Vehicles', 'manage.php?section=vehicles', 'bus-front', 'danger'],
                                ['Routes', 'manage.php?section=routes', 'signpost', 'secondary'],
                                ['Schedules', 'manage.php?section=schedules', 'calendar3', 'primary'],
                                ['Bookings', 'manage.php?section=bookings', 'ticket-perforated', 'success'],
                                ['Complaints', 'manage.php?section=complaints', 'chat-dots', 'danger'],
                                ['Settings', 'manage.php?section=settings', 'gear', 'dark'],
                                ['Analytics', 'manage.php?section=analytics', 'graph-up', 'primary'],
                                ['System Health', '../system-check.php', 'activity', 'success'],
                            ];
                            foreach ($panels as $p):
                            ?>
                            <div class="col-6 col-md-4 col-lg-3">
                                <a href="<?= APP_URL ?>/admin/<?= $p[1] ?>" class="text-decoration-none">
                                    <div class="card border h-100 text-center hover-shadow">
                                        <div class="card-body py-3">
                                            <i class="bi bi-<?= $p[2] ?> fs-3 text-<?= $p[3] ?>"></i>
                                            <p class="mb-0 mt-2 small fw-semibold text-dark"><?= $p[0] ?></p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-soft border-0 mb-4">
                    <div class="card-body">
                        <h6 class="fw-semibold">System Status</h6>
                        <ul class="list-unstyled small mb-0">
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Database connected</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Sessions active</li>
                            <li class="mb-0"><i class="bi bi-info-circle text-info me-2"></i>APP_ENV: <?= e(APP_ENV) ?></li>
                        </ul>
                    </div>
                </div>
                <div class="card shadow-soft border-0">
                    <div class="card-body">
                        <h6 class="fw-semibold">Logged in as</h6>
                        <p class="mb-0"><?= e(currentUser()['email']) ?></p>
                        <p class="small text-muted mb-0">Super Administrator</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>
