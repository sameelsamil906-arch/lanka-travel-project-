<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'About Us';
include INCLUDES_PATH . '/header.php';
?>
<section class="page-hero page-hero--about text-white">
    <div class="container py-5">
        <span class="eyebrow">Travel with local insight</span>
        <h1 class="fw-bold mt-2">About LankaTravel</h1>
        <p class="lead mb-0">Sri Lanka's trusted national transport booking platform</p>
    </div>
</section>
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-3">Connecting the Island</h2>
                <p class="text-muted">LankaTravel is a modern, multi-user transportation booking system designed specifically for Sri Lanka, bringing bus and train travel together on one platform.</p>
                <p class="text-muted">Whether you are a passenger looking for the next bus to Kandy, a driver managing assigned trips, a vehicle owner managing your fleet, or an administrator overseeing the network — LankaTravel serves every stakeholder.</p>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>A destination guide for all 9 provinces and 25 districts</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Real-time seat availability & locking</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Instant booking confirmation and QR digital tickets</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>English, Sinhala & Tamil support</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <img src="<?= e(asset('images/destinations/nuwara-eliya-horton-plains.jpg')) ?>"
                     class="img-fluid rounded-lg shadow" alt="Highland landscape in Nuwara Eliya District" loading="lazy">
            </div>
        </div>
    </div>
</section>
<?php include INCLUDES_PATH . '/footer.php'; ?>
