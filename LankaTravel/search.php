<?php
/**
 * LankaTravel - Search Results
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$type = $_GET['type'] ?? 'bus';
if (!in_array($type, ['bus', 'train'], true)) {
    redirect(APP_URL . '/index.php#search');
}
$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');
$vehicleUuid = trim($_GET['vehicle'] ?? '');
$validVehicleFilter = $vehicleUuid === '' || preg_match('/^[a-f0-9-]{36}$/i', $vehicleUuid) === 1;
$vehicleFilter = $vehicleUuid !== '' && $validVehicleFilter ? 'AND v.uuid = ?' : '';
$date = $_GET['date'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !strtotime($date)) {
    $date = date('Y-m-d');
}
$passengers = max(1, min(10, (int)($_GET['passengers'] ?? 1)));

$pageTitle = 'Search Results';
$results = [];

if ($from && $to && $validVehicleFilter) {
    try {
        $categoryMap = ['bus' => 1, 'train' => 2];
        $catId = $categoryMap[$type];

        $fromVariants = locationSearchVariants($from);
        $toVariants = locationSearchVariants($to);
        $fromWhere = '(' . implode(' OR ', array_fill(0, count($fromVariants), 'LOWER(TRIM(r.origin)) LIKE ?')) . ')';
        $toWhere = '(' . implode(' OR ', array_fill(0, count($toVariants), 'LOWER(TRIM(r.destination)) LIKE ?')) . ')';
        $queryParams = [$catId, $catId];
        if ($vehicleFilter !== '') {
            $queryParams[] = $vehicleUuid;
        }
        foreach ($fromVariants as $variant) {
            $queryParams[] = '%' . $variant . '%';
        }
        foreach ($toVariants as $variant) {
            $queryParams[] = '%' . $variant . '%';
        }
        $queryParams[] = $date;
        $queryParams[] = $passengers;

        $stmt = db()->prepare("
            SELECT 
                t.id as trip_id,
                t.uuid as trip_uuid,
                t.trip_date,
                t.departure_datetime,
                t.arrival_datetime,
                (t.total_seats - (SELECT COUNT(*) FROM seat_bookings sb WHERE sb.trip_id=t.id AND (sb.status='booked' OR (sb.status='held' AND sb.held_until>NOW())))) AS available_seats,
                t.total_seats,
                t.fare,
                t.status as trip_status,
                v.id as vehicle_id,
                v.uuid as vehicle_uuid,
                v.name as vehicle_name,
                v.type as vehicle_type,
                v.is_ac,
                v.is_luxury,
                v.capacity,
                v.features,
                r.name as route_name,
                r.origin,
                r.destination,
                r.distance_km,
                r.estimated_duration_minutes,
                s.departure_time,
                s.arrival_time,
                (SELECT image_path FROM vehicle_images WHERE vehicle_id = v.id AND is_primary = 1 LIMIT 1) as image
            FROM trips t
            JOIN vehicles v ON t.vehicle_id = v.id
            JOIN routes r ON t.route_id = r.id
            JOIN schedules s ON t.schedule_id = s.id
            WHERE r.category_id = ?
              AND v.category_id = ?
              {$vehicleFilter}
              AND {$fromWhere}
              AND {$toWhere}
              AND t.trip_date = ?
              AND t.status IN ('scheduled', 'boarding')
              AND (t.total_seats - (SELECT COUNT(*) FROM seat_bookings sb WHERE sb.trip_id=t.id AND (sb.status='booked' OR (sb.status='held' AND sb.held_until>NOW())))) >= ?
              AND v.status IN ('approved', 'active')
            ORDER BY t.departure_datetime
        ");
        $stmt->execute($queryParams);
        $results = $stmt->fetchAll();

        // If no trips generated yet, show schedules that can run on this day
        if (empty($results)) {
            $dayMap = ['Sun' => 'sun', 'Mon' => 'mon', 'Tue' => 'tue', 'Wed' => 'wed', 'Thu' => 'thu', 'Fri' => 'fri', 'Sat' => 'sat'];
            $day = $dayMap[date('D', strtotime($date))] ?? 'mon';

            $scheduleParams = [$date, $catId, $catId];
            if ($vehicleFilter !== '') {
                $scheduleParams[] = $vehicleUuid;
            }
            foreach ($fromVariants as $variant) {
                $scheduleParams[] = '%' . $variant . '%';
            }
            foreach ($toVariants as $variant) {
                $scheduleParams[] = '%' . $variant . '%';
            }
            $scheduleParams[] = $day;
            $scheduleParams[] = $date;
            $scheduleParams[] = $date;
            $scheduleParams[] = $passengers;

            $stmt = db()->prepare("
                SELECT 
                    s.id as schedule_id,
                    s.uuid as schedule_uuid,
                    s.departure_time,
                    s.arrival_time,
                    COALESCE(t.fare, s.base_fare) as fare,
                    v.id as vehicle_id,
                    v.uuid as vehicle_uuid,
                    v.name as vehicle_name,
                    v.type as vehicle_type,
                    v.is_ac,
                    v.is_luxury,
                    v.capacity,
                    v.features,
                    r.name as route_name,
                    r.origin,
                    r.destination,
                    r.distance_km,
                    r.estimated_duration_minutes,
                    t.uuid as trip_uuid,
                    COALESCE(t.total_seats, v.capacity) as total_seats,
                    CASE
                        WHEN t.id IS NULL THEN v.capacity
                        ELSE t.total_seats - (
                            SELECT COUNT(*)
                            FROM seat_bookings sb
                            WHERE sb.trip_id = t.id
                              AND (sb.status = 'booked' OR (sb.status = 'held' AND sb.held_until > NOW()))
                        )
                    END as available_seats,
                    (SELECT image_path FROM vehicle_images WHERE vehicle_id = v.id AND is_primary = 1 LIMIT 1) as image
                FROM schedules s
                JOIN vehicles v ON s.vehicle_id = v.id
                JOIN routes r ON s.route_id = r.id
                LEFT JOIN trips t ON t.schedule_id = s.id AND t.trip_date = ?
                WHERE r.category_id = ?
                  AND v.category_id = ?
                  {$vehicleFilter}
                  AND {$fromWhere}
                  AND {$toWhere}
                  AND FIND_IN_SET(?, s.days_of_week)
                  AND s.status = 'active'
                  AND s.valid_from <= ?
                  AND (s.valid_to IS NULL OR s.valid_to >= ?)
                  AND v.status IN ('approved', 'active')
                  AND (t.id IS NULL OR (
                      t.status IN ('scheduled', 'boarding')
                      AND t.total_seats - (
                          SELECT COUNT(*)
                          FROM seat_bookings sb
                          WHERE sb.trip_id = t.id
                            AND (sb.status = 'booked' OR (sb.status = 'held' AND sb.held_until > NOW()))
                      ) >= ?
                  ))
                ORDER BY s.departure_time
            ");
            $stmt->execute($scheduleParams);
            $results = $stmt->fetchAll();
            foreach ($results as &$r) {
                $r['available_seats'] = (int)$r['available_seats'];
                $r['total_seats'] = (int)$r['total_seats'];
                $r['trip_date'] = $date;
                $r['departure_datetime'] = $date . ' ' . $r['departure_time'];
                $r['is_schedule'] = true;
            }
            unset($r);
            $results = array_values(array_filter($results, static fn($item) => (int)$item['available_seats'] >= $passengers));
        }
    } catch (Exception $e) {
        error_log('Search error: ' . $e->getMessage());
    }
}

include INCLUDES_PATH . '/header.php';
?>

<section class="page-hero page-hero--compact <?= $type === 'train' ? 'page-hero--train' : 'page-hero--bus' ?> text-white">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php" class="text-white-50">Home</a></li>
                <li class="breadcrumb-item active text-white">Search Results</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h4 class="fw-bold mb-1">
                    <?= e($from ?: 'Any') ?> <i class="bi bi-arrow-right text-primary"></i> <?= e($to ?: 'Any') ?>
                </h4>
                <p class="text-muted mb-0">
                    <?= formatDate($date) ?> • <?= e(ucfirst($type)) ?> • <?= $passengers ?> passenger<?= $passengers > 1 ? 's' : '' ?>
                </p>
            </div>
            <a href="<?= APP_URL ?>/index.php#search" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-pencil me-1"></i>Modify Search
            </a>
        </div>

        <?php if (empty($from) || empty($to)): ?>
            <div class="alert alert-warning">
                Please select origin and destination to search for trips.
            </div>
        <?php elseif (empty($results)): ?>
            <div class="empty-state">
                <img src="<?= e(asset('images/' . ($type === 'train' ? 'vehicles/hill-country-train.jpg' : 'vehicles/private-intercity-bus.jpg'))) ?>"
                     alt="<?= $type === 'train' ? 'Sri Lankan train journey' : 'Sri Lankan intercity bus' ?>" loading="lazy">
                <div>
                    <h2 class="h4 fw-bold">No trips found for this search</h2>
                    <p class="text-muted mb-3">Try another date or a route shown in the current bus and train network.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= APP_URL ?>/index.php#search" class="btn btn-primary">New search</a>
                        <a href="<?= APP_URL ?>/destinations.php" class="btn btn-outline-primary">Browse destinations</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($results as $trip): ?>
                <div class="col-12">
                    <div class="card shadow-soft border-0">
                        <div class="card-body">
                            <div class="row align-items-center g-3">
                                <div class="col-md-2 text-center">
                                    <?php
                                    $img = !empty($trip['image']) 
                                        ? uploadUrl($trip['image']) 
                                        : asset('images/' . ($type === 'train' ? 'vehicles/sri-lanka-railways-train.jpg' : 'vehicles/private-intercity-bus.jpg'));
                                    ?>
                                    <img src="<?= e($img) ?>" class="img-fluid rounded" style="max-height:80px;object-fit:cover"
                                         alt="<?= e($trip['vehicle_name']) ?>" loading="lazy">
                                </div>
                                <div class="col-md-4">
                                    <h5 class="fw-semibold mb-1"><?= e($trip['vehicle_name']) ?></h5>
                                    <p class="text-muted small mb-1">
                                        <?= e($trip['origin']) ?> → <?= e($trip['destination']) ?>
                                    </p>
                                    <div>
                                        <?php if (!empty($trip['is_ac'])): ?>
                                            <span class="badge bg-info">AC</span>
                                        <?php endif; ?>
                                        <?php if (!empty($trip['is_luxury'])): ?>
                                            <span class="badge bg-warning text-dark">Luxury</span>
                                        <?php endif; ?>
                                        <span class="badge bg-light text-dark"><?= e(ucfirst(str_replace('_', ' ', $trip['vehicle_type'] ?? ''))) ?></span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="text-center">
                                            <div class="fw-bold fs-5"><?= date('H:i', strtotime($trip['departure_datetime'] ?? $trip['departure_time'])) ?></div>
                                            <small class="text-muted"><?= e($trip['origin']) ?></small>
                                        </div>
                                        <div class="text-center flex-grow-1">
                                            <small class="text-muted">
                                                <?php if (!empty($trip['estimated_duration_minutes'])): ?>
                                                    <?= floor($trip['estimated_duration_minutes']/60) ?>h <?= $trip['estimated_duration_minutes']%60 ?>m
                                                <?php else: ?>
                                                    —
                                                <?php endif; ?>
                                            </small>
                                            <div class="border-top border-2 my-1"></div>
                                        </div>
                                        <div class="text-center">
                                            <div class="fw-bold fs-5"><?= date('H:i', strtotime($trip['arrival_datetime'] ?? $trip['arrival_time'])) ?></div>
                                            <small class="text-muted"><?= e($trip['destination']) ?></small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 text-md-end">
                                    <div class="price-tag mb-1"><?= formatMoney((float)$trip['fare']) ?></div>
                                    <small class="text-muted d-block mb-2">
                                        <?= (int)$trip['available_seats'] ?> seats left
                                    </small>
                                    <?php if (!empty($trip['trip_uuid'])): ?>
                                        <a href="<?= APP_URL ?>/seat-selection.php?trip=<?= e($trip['trip_uuid']) ?>&passengers=<?= $passengers ?>" 
                                           class="btn btn-primary">
                                            Select Seats
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= APP_URL ?>/seat-selection.php?schedule=<?= e($trip['schedule_uuid'] ?? '') ?>&date=<?= e($date) ?>&passengers=<?= $passengers ?>" 
                                           class="btn btn-primary">
                                            Select Seats
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>
