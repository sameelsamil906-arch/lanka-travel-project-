<?php
/**
 * LankaTravel - Navigation Bar
 */
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
?>
<nav class="navbar navbar-expand-lg navbar-dark site-navbar sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= APP_URL ?>/index.php">
            <i class="bi bi-bus-front fs-4"></i>
            <span>Lanka<span class="text-warning">Travel</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Book Now</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= APP_URL ?>/buses.php"><i class="bi bi-bus-front me-2"></i>Buses</a></li>
                        <li><a class="dropdown-item" href="<?= APP_URL ?>/trains.php"><i class="bi bi-train-front me-2"></i>Trains</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'destinations.php' ? 'active' : '' ?>" href="<?= APP_URL ?>/destinations.php">Destinations</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'offers.php' ? 'active' : '' ?>" href="<?= APP_URL ?>/offers.php">Offers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'about.php' ? 'active' : '' ?>" href="<?= APP_URL ?>/about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'contact.php' ? 'active' : '' ?>" href="<?= APP_URL ?>/contact.php">Contact</a>
                </li>
            </ul>

            <ul class="navbar-nav align-items-lg-center gap-lg-2">
                <!-- Language -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-globe"></i> <?= strtoupper(currentLang()) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="?lang=en">English</a></li>
                        <li><a class="dropdown-item" href="?lang=si">සිංහල</a></li>
                        <li><a class="dropdown-item" href="?lang=ta">தமிழ்</a></li>
                    </ul>
                </li>

                <!-- Theme Toggle -->
                <li class="nav-item">
                    <button class="btn btn-link nav-link" id="themeToggle" title="Toggle dark/light mode">
                        <i class="bi bi-moon-stars" id="themeIcon"></i>
                    </button>
                </li>

                <?php if (isLoggedIn()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5"></i>
                            <span class="d-none d-lg-inline"><?= e($currentUser['display_name'] ?? 'Account') ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= getDashboardUrl(currentRole()) ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                            <?php if (currentRole() === 'passenger'): ?>
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/passenger/my-bookings.php"><i class="bi bi-ticket-perforated me-2"></i>My Bookings</a></li>
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/passenger/my-profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><form method="post" action="<?= APP_URL ?>/logout.php" class="m-0"><?= csrfField() ?><button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button></form></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="<?= APP_URL ?>/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-warning btn-sm text-dark fw-semibold" href="<?= APP_URL ?>/register.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
