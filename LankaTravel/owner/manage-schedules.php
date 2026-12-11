<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
requireRole('owner');
$ownerId = (int)(currentUser()['profile']['id'] ?? 0);
$userId = currentUserId();
$q = db()->prepare("SELECT id,name,capacity,category_id FROM vehicles WHERE owner_id=? AND category_id IN (1,2) AND status IN ('approved','active') ORDER BY name");
$q->execute([$ownerId]);
$vehicles = $q->fetchAll();
$q = db()->prepare("SELECT id,name,category_id FROM routes WHERE created_by=? AND category_id IN (1,2) ORDER BY name");
$q->execute([$userId]);
$routes = $q->fetchAll();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $error = 'Invalid token.';
    } else {
        $vehicleId = (int)($_POST['vehicle_id'] ?? 0);
        $routeId = (int)($_POST['route_id'] ?? 0);
        $departure = $_POST['departure_time'] ?? '';
        $arrival = $_POST['arrival_time'] ?? '';
        $fare = max(0, (float)($_POST['base_fare'] ?? 0));
        $days = array_values(array_intersect($_POST['days'] ?? [], ['mon','tue','wed','thu','fri','sat','sun']));
        $validFrom = $_POST['valid_from'] ?? date('Y-m-d');

        $q = db()->prepare("SELECT category_id FROM vehicles WHERE id=? AND owner_id=? AND category_id IN (1,2) AND status IN ('approved','active')");
        $q->execute([$vehicleId, $ownerId]);
        $vehicleCategory = $q->fetchColumn();
        $q = db()->prepare("SELECT category_id FROM routes WHERE id=? AND created_by=? AND category_id IN (1,2)");
        $q->execute([$routeId, $userId]);
        $routeCategory = $q->fetchColumn();

        if ($vehicleCategory === false || $routeCategory === false || (int)$vehicleCategory !== (int)$routeCategory || !preg_match('/^\d{2}:\d{2}$/', $departure) || !preg_match('/^\d{2}:\d{2}$/', $arrival) || !$days) {
            $error = 'Select a matching approved bus or train, your route, valid times and operating days.';
        } else {
            try {
                $q = db()->prepare("INSERT INTO schedules(uuid,vehicle_id,route_id,departure_time,arrival_time,days_of_week,valid_from,base_fare,status) VALUES(?,?,?,?,?,?,?,?,'active')");
                $q->execute([generateUuid(), $vehicleId, $routeId, $departure, $arrival, implode(',', $days), $validFrom, $fare]);
                $success = 'Schedule created and is available for search.';
            } catch (Throwable $e) {
                $error = 'Could not create schedule.';
                error_log($e->getMessage());
            }
        }
    }
}

$q = db()->prepare("SELECT s.*,v.name vehicle_name,r.name route_name FROM schedules s JOIN vehicles v ON v.id=s.vehicle_id JOIN routes r ON r.id=s.route_id WHERE v.owner_id=? AND v.category_id IN (1,2) AND r.category_id=v.category_id ORDER BY s.created_at DESC");
$q->execute([$ownerId]);
$schedules = $q->fetchAll();
$pageTitle = 'Manage Schedules';
include INCLUDES_PATH . '/header.php';
?>
<section class="container py-5">
    <h2>Schedule Management</h2>
    <?php if ($error): ?><div class="alert alert-danger"><?=e($error)?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?=e($success)?></div><?php endif; ?>
    <?php if (!$vehicles || !$routes): ?><div class="alert alert-info">Create a bus or train route and submit a matching vehicle. A super administrator must approve your vehicle before you can publish a schedule.</div><?php endif; ?>
    <div class="card border-0 shadow-soft mb-4">
        <div class="card-body">
            <form method="post" class="row g-3">
                <?=csrfField()?>
                <div class="col-md-6"><label class="form-label">Approved vehicle</label><select name="vehicle_id" class="form-select" required><?php foreach ($vehicles as $vehicle): ?><option value="<?=$vehicle['id']?>"><?=e($vehicle['name'])?> (<?=$vehicle['capacity']?> seats)</option><?php endforeach; ?></select></div>
                <div class="col-md-6"><label class="form-label">Matching route</label><select name="route_id" class="form-select" required><?php foreach ($routes as $route): ?><option value="<?=$route['id']?>"><?=e($route['name'])?></option><?php endforeach; ?></select></div>
                <div class="col-md-3"><label class="form-label">Departure</label><input type="time" name="departure_time" class="form-control" required></div>
                <div class="col-md-3"><label class="form-label">Arrival</label><input type="time" name="arrival_time" class="form-control" required></div>
                <div class="col-md-3"><label class="form-label">Fare (LKR)</label><input type="number" name="base_fare" min="0" step="0.01" class="form-control" required></div>
                <div class="col-md-3"><label class="form-label">Valid from</label><input type="date" name="valid_from" min="<?=date('Y-m-d')?>" value="<?=date('Y-m-d')?>" class="form-control" required></div>
                <div class="col-12"><span class="form-label d-block">Operating days</span><?php foreach (['mon'=>'Mon','tue'=>'Tue','wed'=>'Wed','thu'=>'Thu','fri'=>'Fri','sat'=>'Sat','sun'=>'Sun'] as $key=>$label): ?><label class="form-check form-check-inline"><input type="checkbox" class="form-check-input" name="days[]" value="<?=$key?>" checked> <?=$label?></label><?php endforeach; ?></div>
                <div class="col-12"><button class="btn btn-primary" <?=(!$vehicles || !$routes)?'disabled':''?>>Create schedule</button></div>
            </form>
        </div>
    </div>
    <?php if ($schedules): ?>
        <div class="table-responsive card border-0 shadow-soft">
            <table class="table align-middle mb-0">
                <thead><tr><th>Vehicle</th><th>Route</th><th>Time</th><th>Fare</th><th>Days</th></tr></thead>
                <tbody>
                    <?php foreach ($schedules as $schedule): ?>
                        <tr><td><?=e($schedule['vehicle_name'])?></td><td><?=e($schedule['route_name'])?></td><td><?=e($schedule['departure_time'])?>–<?=e($schedule['arrival_time'])?></td><td><?=formatMoney((float)$schedule['base_fare'])?></td><td><?=e($schedule['days_of_week'])?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <img src="<?= e(asset('images/vehicles/government-bus.jpg')) ?>" alt="Government bus service in Sri Lanka" loading="lazy">
            <div>
                <h3 class="h5 fw-bold">No schedules published yet</h3>
                <p class="text-muted mb-3">Add an approved bus or train and a route created by your account to publish your first schedule.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= APP_URL ?>/owner/vehicles.php" class="btn btn-primary">Manage vehicles</a>
                    <a href="<?= APP_URL ?>/owner/manage-routes.php" class="btn btn-outline-primary">Manage routes</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>
<?php include INCLUDES_PATH . '/footer.php'; ?>
