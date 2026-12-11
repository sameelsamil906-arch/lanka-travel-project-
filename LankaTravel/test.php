<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$passed = 0;
$failed = 0;

$check = static function (string $name, bool $result) use (&$passed, &$failed): void {
    if ($result) {
        $passed++;
        echo "[PASS] {$name}\n";
        return;
    }

    $failed++;
    echo "[FAIL] {$name}\n";
};

echo "LankaTravel local health checks\n";
echo "PHP " . PHP_VERSION . "\n\n";

$check('PHP 8.0 or newer', version_compare(PHP_VERSION, '8.0.0', '>='));
foreach (['pdo_mysql', 'mbstring', 'json', 'openssl'] as $extension) {
    $check("PHP extension: {$extension}", extension_loaded($extension));
}

$requiredFiles = [
    'index.php',
    'login.php',
    'register.php',
    'search.php',
    'seat-selection.php',
    'api/bookings/create.php',
    'ticket.php',
    'driver/trip-controls.php',
    'image-credits.php',
    'includes/.htaccess',
];
foreach ($requiredFiles as $file) {
    $check("Required file: {$file}", is_file(__DIR__ . '/' . $file));
}

$removedFiles = [
    'cars.php',
    'vans.php',
    'owner/owner-earnings.php',
    'driver/driver-earnings.php',
    'payment.php',
    'payment-return.php',
    'payment-cancel.php',
    'passenger/track.php',
    'driver/driver-location.php',
    'api/payments/status.php',
    'api/payments/notify.php',
    'api/gps/latest.php',
    'api/gps/update.php',
];
foreach ($removedFiles as $file) {
    $check("Removed feature file: {$file}", !file_exists(__DIR__ . '/' . $file));
}

try {
    $pdo = db();
    $check('Database connection', true);

    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    $requiredTables = ['users', 'transport_categories', 'vehicles', 'routes', 'tourist_destinations', 'schedules', 'trips', 'bookings', 'tickets'];
    foreach ($requiredTables as $table) {
        $check("Database table: {$table}", in_array($table, $tables, true));
    }

    foreach (['payments', 'refunds', 'gps_locations'] as $table) {
        $check("Removed database table: {$table}", !in_array($table, $tables, true));
    }

    $destinationCount = (int)$pdo->query("SELECT COUNT(DISTINCT district) FROM tourist_destinations WHERE is_active = 1")->fetchColumn();
    $check('Destination guide covers all 25 districts', $destinationCount === 25);
    $provinceCount = (int)$pdo->query("SELECT COUNT(DISTINCT province) FROM tourist_destinations WHERE is_active = 1")->fetchColumn();
    $check('Destination guide covers all 9 provinces', $provinceCount === 9);
    $destinationImages = $pdo->query("SELECT image_file FROM tourist_destinations WHERE is_active = 1 ORDER BY id")->fetchAll(PDO::FETCH_COLUMN);
    $check('Destination guide has one image entry per district', count($destinationImages) === 25);
    foreach ($destinationImages as $imageFile) {
        $imagePath = __DIR__ . '/assets/images/destinations/' . basename($imageFile);
        $imageInfo = is_file($imagePath) ? getimagesize($imagePath) : false;
        $check("Valid district JPEG: {$imageFile}", is_array($imageInfo) && $imageInfo['mime'] === 'image/jpeg');
    }
    foreach (['government-bus.jpg', 'private-intercity-bus.jpg', 'luxury-coach.jpg', 'sri-lanka-railways-train.jpg', 'hill-country-train.jpg', 'image.jpg'] as $imageFile) {
        $imagePath = __DIR__ . '/assets/images/vehicles/' . $imageFile;
        $imageInfo = is_file($imagePath) ? getimagesize($imagePath) : false;
        $check("Valid transport JPEG: {$imageFile}", is_array($imageInfo) && $imageInfo['mime'] === 'image/jpeg');
    }
    $heroImage = __DIR__ . '/assets/images/destinations/colombo-lotus-tower.jpg';
    $heroImageInfo = is_file($heroImage) ? getimagesize($heroImage) : false;
    $check('Valid Colombo hero JPEG', is_array($heroImageInfo) && $heroImageInfo['mime'] === 'image/jpeg');

    $categories = $pdo->query('SELECT slug, is_active FROM transport_categories ORDER BY slug')->fetchAll(PDO::FETCH_KEY_PAIR);
    $check('Bus category is active', isset($categories['bus']) && (int)$categories['bus'] === 1);
    $check('Train category is active', isset($categories['train']) && (int)$categories['train'] === 1);
    $check('Only Bus/Train categories exist', array_keys($categories) === ['bus', 'train']);

    $vehicleType = $pdo->query("SHOW COLUMNS FROM vehicles LIKE 'type'")->fetch(PDO::FETCH_ASSOC);
    $expectedVehicleTypes = [
        'government_bus', 'private_bus', 'luxury_bus', 'ac_bus', 'non_ac_bus',
        'passenger_train', 'intercity_train', 'express_train',
    ];
    preg_match_all("/'([^']+)'/", $vehicleType['Type'] ?? '', $vehicleTypeMatches);
    $check('Vehicle types are limited to Bus/Train', ($vehicleTypeMatches[1] ?? []) === $expectedVehicleTypes);

    $companyType = $pdo->query("SHOW COLUMNS FROM transport_companies LIKE 'type'")->fetch(PDO::FETCH_ASSOC);
    preg_match_all("/'([^']+)'/", $companyType['Type'] ?? '', $companyTypeMatches);
    $check('Company types are limited to supported services', ($companyTypeMatches[1] ?? []) === ['bus', 'train', 'mixed']);

    $bookingColumns = $pdo->query("SHOW COLUMNS FROM bookings")->fetchAll(PDO::FETCH_COLUMN);
    $check('Booking payment fields are removed', !in_array('payment_status', $bookingColumns, true));
} catch (Throwable $error) {
    $failed++;
    echo "[FAIL] Database/schema checks: " . $error->getMessage() . "\n";
}

echo "\nSummary: {$passed} passed, {$failed} failed\n";
exit($failed === 0 ? 0 : 1);