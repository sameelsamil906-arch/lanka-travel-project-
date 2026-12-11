<?php
/**
 * LankaTravel - Footer
 */
?>
    </main>

    <footer class="bg-dark text-light pt-5 pb-3 mt-auto">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-bus-front me-2"></i>Lanka<span class="text-warning">Travel</span>
                    </h5>
                    <p class="text-secondary small">
                        Sri Lanka's trusted national transport booking platform. Book buses and trains across all 9 provinces with confidence.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-light"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-twitter-x fs-5"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-youtube fs-5"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-semibold mb-3">Book</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="<?= APP_URL ?>/buses.php" class="text-secondary text-decoration-none">Buses</a></li>
                        <li class="mb-2"><a href="<?= APP_URL ?>/trains.php" class="text-secondary text-decoration-none">Trains</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-semibold mb-3">Support</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="<?= APP_URL ?>/help.php" class="text-secondary text-decoration-none">Help Center</a></li>
                        <li class="mb-2"><a href="<?= APP_URL ?>/contact.php" class="text-secondary text-decoration-none">Contact Us</a></li>
                        <li class="mb-2"><a href="<?= APP_URL ?>/about.php" class="text-secondary text-decoration-none">About Us</a></li>
                        <li class="mb-2"><a href="<?= APP_URL ?>/image-credits.php" class="text-secondary text-decoration-none">Photo Credits</a></li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Terms & Privacy</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="fw-semibold mb-3">Contact</h6>
                    <ul class="list-unstyled small text-secondary">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>Colombo, Sri Lanka</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i>+94 11 234 5678</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i>support@lankatravel.lk</li>
                        <li class="mb-2"><i class="bi bi-clock me-2"></i>24/7 Customer Support</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-secondary">
                <p class="mb-2 mb-md-0">&copy; <?= date('Y') ?> LankaTravel. Images are subject to their listed licenses.</p>
                <p class="mb-0">Made with <i class="bi bi-heart-fill text-danger"></i> for Sri Lanka</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="<?= asset('js/app.js') ?>"></script>
    <?php if (!empty($extraJs)): ?>
        <?= $extraJs ?>
    <?php endif; ?>
</body>
</html>
