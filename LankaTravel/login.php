<?php
/**
 * LankaTravel - Login
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

if (isLoggedIn()) {
    redirect(getDashboardUrl(currentRole()));
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Please enter email and password.';
        } else {
            $result = attemptLogin($email, $password);
            if ($result['success']) {
                $requested = $_GET['redirect'] ?? '';
                $redirect = (is_string($requested) && str_starts_with($requested, '/') && !str_starts_with($requested, '//')) ? $requested : $result['redirect'];
                redirect($redirect);
            } else {
                $error = $result['message'];
            }
        }
    }
}

$pageTitle = 'Login';
include INCLUDES_PATH . '/header.php';
?>

<section class="auth-page py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-soft border-0">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-bus-front text-primary fs-1"></i>
                            <h3 class="fw-bold mt-2">Welcome Back</h3>
                            <p class="text-muted">Login to your LankaTravel account</p>
                        </div>

                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= e($error) ?></div>
                        <?php endif; ?>

                        <form method="POST" data-loading>
                            <?= csrfField() ?>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input type="email" name="email" class="form-control form-control-lg" 
                                       value="<?= e($_POST['email'] ?? '') ?>" required autofocus
                                       placeholder="you@example.com">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" class="form-control form-control-lg"
                                           required placeholder="••••••••">
                                    <button class="btn btn-lg btn-outline-secondary" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="text-end mb-4">
                                <a href="<?= APP_URL ?>/forgot-password.php" class="small">Forgot password?</a>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-0 text-muted">Don't have an account? 
                                <a href="<?= APP_URL ?>/register.php" class="fw-semibold">Register</a>
                            </p>
                        </div>

                        <hr class="my-4">
                        <div class="small text-muted text-center">
                            <p class="mb-1"><strong>Local demo accounts:</strong></p>
                            <p class="mb-0">Admin: admin@lankatravel.lk / Admin@12345</p>
                            <p class="mb-0">Passenger: passenger@example.com / Passenger@123</p>
                            <p class="mb-0">Driver: driver@example.com / Driver@123</p>
                            <p class="mb-0">Owner: owner@example.com / Owner@123</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>
