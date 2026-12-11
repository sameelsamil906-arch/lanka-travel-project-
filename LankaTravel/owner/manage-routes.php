<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
requireRole('owner');
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $error = 'Invalid security token.';
    } else {
        $origin = trim($_POST['origin'] ?? '');
        $destination = trim($_POST['destination'] ?? '');
        $category = (int)($_POST['category_id'] ?? 1);
        if ($origin === '' || $destination === '' || strcasecmp($origin, $destination) === 0 || !in_array($category, [1, 2], true)) {
            $error = 'Enter valid origin, destination and transport type.';
        } else {
            $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $origin . '-' . $destination), '-')) . '-' . bin2hex(random_bytes(3));
            try {
                $q = db()->prepare("INSERT INTO routes(uuid,name,slug,category_id,origin,destination,created_by,is_active) VALUES(?,?,?,?,?,?,?,1)");
                $q->execute([generateUuid(), $origin . ' - ' . $destination, $slug, $category, $origin, $destination, currentUserId()]);
                $success = 'Route created.';
            } catch (Throwable $e) {
                $error = 'Could not create route.';
                error_log($e->getMessage());
            }
        }
    }
}

$q = db()->prepare("SELECT r.*,tc.name category_name FROM routes r JOIN transport_categories tc ON tc.id=r.category_id WHERE r.created_by=? ORDER BY r.created_at DESC");
$q->execute([currentUserId()]);
$routes = $q->fetchAll();
$networkRoutes = db()->query("
    SELECT r.name, r.origin, r.destination, tc.name AS category_name
    FROM routes r
    JOIN transport_categories tc ON tc.id = r.category_id
    WHERE r.is_active = 1 AND r.category_id IN (1, 2)
    ORDER BY r.name
    LIMIT 12
")->fetchAll();
$pageTitle = 'Manage Routes';
include INCLUDES_PATH . '/header.php';
?>
<section class="container py-5">
    <h2>Route Management</h2>
    <?php if ($error): ?><div class="alert alert-danger"><?=e($error)?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?=e($success)?></div><?php endif; ?>
    <div class="card border-0 shadow-soft mb-4" id="route-create">
        <div class="card-body">
            <form method="post" class="row g-3">
                <?=csrfField()?>
                <div class="col-md-4"><label class="form-label">Origin</label><input name="origin" class="form-control" required></div>
                <div class="col-md-4"><label class="form-label">Destination</label><input name="destination" class="form-control" required></div>
                <div class="col-md-4"><label class="form-label">Transport</label><select name="category_id" class="form-select"><option value="1">Bus</option><option value="2">Train</option></select></div>
                <div class="col-12"><button class="btn btn-primary">Create route</button></div>
            </form>
        </div>
    </div>
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div><h3 class="h4 fw-bold mb-1">My routes</h3><p class="text-muted mb-0">Routes created by this owner account.</p></div>
    </div>
    <?php if ($routes): ?>
        <div class="table-responsive card border-0 shadow-soft mb-5">
            <table class="table align-middle mb-0">
                <thead><tr><th>Route</th><th>Transport</th><th>Origin</th><th>Destination</th></tr></thead>
                <tbody>
                    <?php foreach ($routes as $route): ?>
                        <?php if (in_array((int)$route['category_id'], [1, 2], true)): ?>
                            <tr><td><?=e($route['name'])?></td><td><?=e($route['category_name'])?></td><td><?=e($route['origin'])?></td><td><?=e($route['destination'])?></td></tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state mb-5">
            <img src="<?= e(asset('images/destinations/galle-galle-fort.jpg')) ?>" alt="Galle Fort, a Sri Lankan destination" loading="lazy">
            <div>
                <h3 class="h5 fw-bold">You have not created a route yet</h3>
                <p class="text-muted mb-3">Create a route above to connect it to your vehicle schedules. Existing network routes are listed below for reference.</p>
                <a href="#route-create" class="btn btn-primary">Create your first route</a>
            </div>
        </div>
    <?php endif; ?>

    <div class="mb-3">
        <h3 class="h4 fw-bold mb-1">Existing route network</h3>
        <p class="text-muted">Reference routes from the database. Create your own route above before publishing an owner schedule.</p>
    </div>
    <?php if ($networkRoutes): ?>
        <div class="row g-3">
            <?php foreach ($networkRoutes as $route): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 border-0 shadow-soft">
                        <img class="route-card-image"
                             src="<?= e(asset('images/vehicles/' . (strtolower($route['category_name']) === 'train' ? 'hill-country-train.jpg' : 'private-intercity-bus.jpg'))) ?>"
                             alt="<?= e($route['category_name'] . ' route') ?>" loading="lazy">
                        <div class="card-body">
                            <span class="badge rounded-pill text-bg-success mb-2"><?=e($route['category_name'])?></span>
                            <h4 class="h6 fw-bold"><?=e($route['origin'])?> <i class="bi bi-arrow-right text-primary"></i> <?=e($route['destination'])?></h4>
                            <p class="small text-muted mb-0"><?=e($route['name'])?></p>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <img src="<?= e(asset('images/vehicles/private-intercity-bus.jpg')) ?>" alt="Intercity bus service" loading="lazy">
            <div><h3 class="h5 fw-bold">No network routes are published</h3><p class="text-muted mb-0">Create a route using the form above to get started.</p></div>
        </div>
    <?php endif; ?>
</section>
<?php include INCLUDES_PATH . '/footer.php'; ?>
