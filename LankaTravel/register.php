<?php
/**
 * LankaTravel - Passenger Registration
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
        $result = registerPassenger([
            'first_name' => trim($_POST['first_name'] ?? ''),
            'last_name' => trim($_POST['last_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'password_confirm' => $_POST['password_confirm'] ?? '',
            'city' => trim($_POST['city'] ?? ''),
            'district' => $_POST['district'] ?? '',
            'province' => $_POST['province'] ?? '',
            'language' => $_POST['language'] ?? 'en',
        ]);

        if ($result['success']) {
            setFlash('success', $result['message']);
            redirect(APP_URL . '/login.php');
        } else {
            $error = $result['message'];
        }
    }
}

$pageTitle = 'Register';
include INCLUDES_PATH . '/header.php';
?>

<section class="auth-page py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-soft border-0">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold">Create Your Account</h3>
                            <p class="text-muted">Join LankaTravel and start booking your journeys</p>
                        </div>

                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= e($error) ?></div>
                        <?php endif; ?>

                        <form method="POST" data-loading>
                            <?= csrfField() ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">First Name *</label>
                                    <input type="text" name="first_name" class="form-control" required
                                           value="<?= e($_POST['first_name'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Last Name *</label>
                                    <input type="text" name="last_name" class="form-control" required
                                           value="<?= e($_POST['last_name'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email Address *</label>
                                    <input type="email" name="email" class="form-control" required
                                           value="<?= e($_POST['email'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control"
                                           placeholder="+94 77 123 4567"
                                           value="<?= e($_POST['phone'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Password *</label>
                                    <div class="input-group">
                                        <input type="password" name="password" class="form-control" required
                                               minlength="8" placeholder="Min 8 chars, upper, lower, number">
                                        <button class="btn btn-outline-secondary" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">
                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Confirm Password *</label>
                                    <div class="input-group">
                                        <input type="password" name="password_confirm" class="form-control" required>
                                        <button class="btn btn-outline-secondary" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">
                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">City</label>
                                    <input type="text" name="city" class="form-control"
                                           value="<?= e($_POST['city'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">District</label>
                                    <select name="district" class="form-select">
                                        <option value="">Select</option>
                                        <?php foreach (getDistricts() as $d): ?>
                                            <option value="<?= e($d) ?>" <?= ($_POST['district'] ?? '') === $d ? 'selected' : '' ?>><?= e($d) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Province</label>
                                    <select name="province" class="form-select">
                                        <option value="">Select</option>
                                        <?php foreach (getProvinces() as $p): ?>
                                            <option value="<?= e($p) ?>" <?= ($_POST['province'] ?? '') === $p ? 'selected' : '' ?>><?= e($p) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Preferred Language</label>
                                    <select name="language" class="form-select">
                                        <option value="en">English</option>
                                        <option value="si">සිංහල (Sinhala)</option>
                                        <option value="ta">தமிழ் (Tamil)</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="terms" required>
                                        <label class="form-check-label" for="terms">
                                            I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold">
                                        <i class="bi bi-person-plus me-2"></i>Create Account
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-0 text-muted">Already have an account? 
                                <a href="<?= APP_URL ?>/login.php" class="fw-semibold">Login</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>
