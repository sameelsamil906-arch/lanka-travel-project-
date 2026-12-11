<?php
/**
 * LankaTravel - Homepage
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

// Handle language switch
if (isset($_GET['lang']) && in_array($_GET['lang'], SUPPORTED_LANGS)) {
    $_SESSION['lang'] = $_GET['lang'];
    redirect(APP_URL . '/index.php');
}

$pageTitle = 'Home';
$pageDescription = 'Book buses and trains across Sri Lanka. Safe, reliable national transport booking platform.';

// Fetch categories
$categories = [];
try {
    $stmt = db()->query("SELECT * FROM transport_categories WHERE is_active = 1 ORDER BY sort_order");
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    // Database may not be set up yet
}

// Popular routes
$popularRoutes = [];
try {
    $stmt = db()->query("
        SELECT r.*, c.name as category_name 
        FROM routes r 
        JOIN transport_categories c ON r.category_id = c.id 
        WHERE r.is_active = 1 AND r.category_id IN (1, 2)
        ORDER BY r.id 
        LIMIT 6
    ");
    $popularRoutes = $stmt->fetchAll();
} catch (Exception $e) {}

$locations = [];
foreach ($popularRoutes as $route) {
    foreach ([$route['origin'], $route['destination']] as $location) {
        if (!in_array($location, $locations, true)) {
            $locations[] = $location;
        }
    }
}
if (!$locations) {
    $locations = ['Colombo', 'Kandy', 'Galle', 'Jaffna', 'Anuradhapura', 'Colombo Fort'];
}

$featuredDestinations = [];
try {
    $featuredDestinations = db()->query("
        SELECT district, province, attraction, image_file
        FROM tourist_destinations
        WHERE is_active = 1 AND is_featured = 1
        ORDER BY id
        LIMIT 6
    ")->fetchAll();
} catch (Throwable $e) {
    error_log('Could not load featured destinations: ' . $e->getMessage());
}

include INCLUDES_PATH . '/header.php';
?>

<!-- Hero Section -->
<section class="hero-section d-flex align-items-center text-white">
    <div class="container hero-content py-5">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="display-4 fw-bold mb-3 animate-fade-in">
                    Travel Sri Lanka<br>
                    <span class="text-warning">Your Way</span>
                </h1>
                <p class="lead mb-4 opacity-90">
                    Find bus and train journeys, discover local landmarks, and plan your trip across Sri Lanka.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#search" class="btn btn-warning btn-lg text-dark fw-semibold px-4">
                        <i class="bi bi-search me-2"></i>Search Trips
                    </a>
                    <a href="<?= APP_URL ?>/offers.php" class="btn btn-outline-light btn-lg px-4">
                        View Offers
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <!-- Search Card -->
                <div class="card search-card shadow-lg" id="search">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3 text-dark">Find Your Journey</h5>
                        <form action="<?= APP_URL ?>/search.php" method="GET" data-loading>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label text-dark small fw-semibold">Transport Type</label>
                                    <div class="btn-group w-100" role="group">
                                        <input type="radio" class="btn-check" name="type" id="typeBus" value="bus" checked>
                                        <label class="btn btn-outline-primary" for="typeBus"><i class="bi bi-bus-front"></i> Bus</label>
                                        
                                        <input type="radio" class="btn-check" name="type" id="typeTrain" value="train">
                                        <label class="btn btn-outline-primary" for="typeTrain"><i class="bi bi-train-front"></i> Train</label>
                                        
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-dark small fw-semibold">From</label>
                                    <select name="from" class="form-select" required>
                                        <option value="">Select origin</option>
                                        <?php foreach ($locations as $location): ?>
                                            <option value="<?= e($location) ?>"><?= e($location) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-dark small fw-semibold">To</label>
                                    <select name="to" class="form-select" required>
                                        <option value="">Select destination</option>
                                        <?php foreach ($locations as $location): ?>
                                            <option value="<?= e($location) ?>"><?= e($location) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-dark small fw-semibold">Date</label>
                                    <input type="date" name="date" class="form-control" 
                                           min="<?= date('Y-m-d') ?>" 
                                           value="<?= date('Y-m-d') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-dark small fw-semibold">Passengers</label>
                                    <select name="passengers" class="form-select">
                                        <?php for ($i = 1; $i <= 10; $i++): ?>
                                            <option value="<?= $i ?>"><?= $i ?> Passenger<?= $i > 1 ? 's' : '' ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 btn-lg fw-semibold">
                                        <i class="bi bi-search me-2"></i>Search Available Trips
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Choose Your Transport</h2>
            <p class="text-muted">Book bus and train journeys across Sri Lanka</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-6">
                <a href="<?= APP_URL ?>/buses.php" class="text-decoration-none">
                    <div class="card category-card text-center">
                        <img src="<?= e(asset('images/vehicles/government-bus.jpg')) ?>"
                             class="card-img-top" alt="Sri Lankan public bus" loading="lazy">
                        <div class="card-body">
                            <div class="category-icon"><i class="bi bi-bus-front"></i></div>
                            <h5 class="card-title fw-bold">Buses</h5>
                            <p class="card-text text-muted small">Government, Private, Luxury & AC buses on all major routes</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-6">
                <a href="<?= APP_URL ?>/trains.php" class="text-decoration-none">
                    <div class="card category-card text-center">
                        <img src="<?= e(asset('images/vehicles/hill-country-train.jpg')) ?>"
                             class="card-img-top" alt="Sri Lankan hill-country train" loading="lazy">
                        <div class="card-body">
                            <div class="category-icon">
                                <i class="bi bi-train-front"></i>
                            </div>
                            <h5 class="card-title fw-bold">Trains</h5>
                            <p class="card-text text-muted small">Intercity, Express & Scenic trains with reserved seats</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Popular Routes -->
<section class="py-5 bg-body-tertiary">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Popular Routes</h2>
            <p class="text-muted">Most booked journeys across the island</p>
        </div>
        <div class="row g-4">
            <?php if (!empty($popularRoutes)): ?>
                <?php foreach ($popularRoutes as $route): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-soft border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-primary"><?= e($route['category_name']) ?></span>
                                <?php if ($route['distance_km']): ?>
                                    <small class="text-muted"><?= e($route['distance_km']) ?> km</small>
                                <?php endif; ?>
                            </div>
                            <h5 class="card-title fw-semibold">
                                <?= e($route['origin']) ?> 
                                <i class="bi bi-arrow-right text-primary mx-1"></i> 
                                <?= e($route['destination']) ?>
                            </h5>
                            <p class="card-text text-muted small mb-3">
                                <?php if ($route['estimated_duration_minutes']): ?>
                                    <i class="bi bi-clock me-1"></i>
                                    <?= floor($route['estimated_duration_minutes'] / 60) ?>h 
                                    <?= $route['estimated_duration_minutes'] % 60 ?>m
                                <?php endif; ?>
                            </p>
                            <a href="<?= APP_URL ?>/search.php?from=<?= urlencode($route['origin']) ?>&to=<?= urlencode($route['destination']) ?>&type=<?= e(strtolower($route['category_name'])) ?>&date=<?= date('Y-m-d') ?>" 
                               class="btn btn-outline-primary btn-sm">
                                Book Now
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="empty-state">
                        <img src="<?= e(asset('images/destinations/galle-galle-fort.jpg')) ?>" alt="Galle Fort in Sri Lanka" loading="lazy">
                        <div>
                            <h3 class="h5 fw-bold">No routes are published yet</h3>
                            <p class="text-muted mb-0">Published bus and train routes will appear here when the database has active route records.</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- District highlights -->
<?php if ($featuredDestinations): ?>
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="eyebrow text-success">From coast to highlands</span>
                <h2 class="fw-bold mb-1">Discover Sri Lanka</h2>
                <p class="text-muted mb-0">A glimpse of the landmarks featured in our 25-district guide.</p>
            </div>
            <a href="<?= APP_URL ?>/destinations.php" class="btn btn-outline-primary">Explore all districts</a>
        </div>
        <div class="row g-4">
            <?php foreach ($featuredDestinations as $destination): ?>
                <div class="col-sm-6 col-lg-4">
                    <a href="<?= APP_URL ?>/destinations.php" class="destination-teaser text-decoration-none">
                        <img src="<?= e(asset('images/destinations/' . basename($destination['image_file']))) ?>"
                             alt="<?= e($destination['attraction'] . ', ' . $destination['district']) ?>" loading="lazy">
                        <span class="destination-teaser__shade"></span>
                        <span class="destination-teaser__text">
                            <small><?= e($destination['province']) ?> Province</small>
                            <strong><?= e($destination['attraction']) ?></strong>
                            <span><?= e($destination['district']) ?> District</span>
                        </span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Why Choose Us -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why LankaTravel?</h2>
            <p class="text-muted">Trusted by thousands of travelers across Sri Lanka</p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary mx-auto mb-3">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5 class="fw-semibold">Secure Booking</h5>
                    <p class="text-muted small">Real-time seat availability, instant booking confirmation and verified operators.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto mb-3">
                        <i class="bi bi-phone"></i>
                    </div>
                    <h5 class="fw-semibold">Digital Tickets</h5>
                    <p class="text-muted small">QR code tickets delivered instantly. Show on your phone – no printing needed.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning mx-auto mb-3">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <h5 class="fw-semibold">Easy Booking</h5>
                    <p class="text-muted small">Choose your seat and get your booking confirmation and digital ticket instantly.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5 bg-gradient-primary text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Ready to Travel?</h2>
        <p class="lead mb-4 opacity-90">Join thousands of happy travelers using LankaTravel every day.</p>
        <a href="<?= APP_URL ?>/register.php" class="btn btn-warning btn-lg text-dark fw-semibold px-5">
            Create Free Account
        </a>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>
