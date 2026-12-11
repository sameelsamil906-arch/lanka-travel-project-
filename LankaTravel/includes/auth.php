<?php
/**
 * LankaTravel - Authentication Helpers
 */

declare(strict_types=1);

require_once CONFIG_PATH . '/database.php';

/**
 * Attempt login
 */
function attemptLogin(string $email, string $password): array
{
    $stmt = db()->prepare("
        SELECT id, uuid, email, phone, password, role, status, login_attempts, locked_until
        FROM users 
        WHERE email = ? 
        LIMIT 1
    ");
    $stmt->execute([strtolower(trim($email))]);
    $user = $stmt->fetch();

    if (!$user) {
        return ['success' => false, 'message' => 'Invalid email or password.'];
    }

    // Check lock
    if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
        $mins = ceil((strtotime($user['locked_until']) - time()) / 60);
        return ['success' => false, 'message' => "Account locked. Try again in {$mins} minutes."];
    }

    if ($user['status'] === 'pending') {
        return ['success' => false, 'message' => 'Your account is pending approval.'];
    }

    if ($user['status'] === 'banned') {
        return ['success' => false, 'message' => 'Your account has been banned.'];
    }

    if ($user['status'] === 'suspended') {
        return ['success' => false, 'message' => 'Your account is suspended. Contact support.'];
    }

    if (!password_verify($password, $user['password'])) {
        // Increment attempts
        $attempts = (int)$user['login_attempts'] + 1;
        $lockedUntil = null;
        if ($attempts >= 5) {
            $lockedUntil = date('Y-m-d H:i:s', strtotime('+15 minutes'));
            $attempts = 0;
        }
        $upd = db()->prepare("UPDATE users SET login_attempts = ?, locked_until = ? WHERE id = ?");
        $upd->execute([$attempts, $lockedUntil, $user['id']]);

        return ['success' => false, 'message' => 'Invalid email or password.'];
    }

    // Upgrade older password hashes when PHP's current default changes.
    if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
        $rehash = db()->prepare('UPDATE users SET password = ? WHERE id = ?');
        $rehash->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
    }

    // Success - reset attempts & update last login
    $upd = db()->prepare("
        UPDATE users 
        SET login_attempts = 0, locked_until = NULL, last_login_at = NOW(), last_login_ip = ?
        WHERE id = ?
    ");
    $upd->execute([getClientIp(), $user['id']]);

    // Set session
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['user_uuid'] = $user['uuid'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['logged_in'] = true;
    $_SESSION['login_time'] = time();

    // Load profile data based on role
    loadUserProfile((int)$user['id'], $user['role']);

    return [
        'success' => true,
        'message' => 'Login successful.',
        'role' => $user['role'],
        'redirect' => getDashboardUrl($user['role']),
    ];
}

/**
 * Load additional profile into session
 */
function loadUserProfile(int $userId, string $role): void
{
    switch ($role) {
        case 'passenger':
            $stmt = db()->prepare("SELECT * FROM passengers WHERE user_id = ?");
            $stmt->execute([$userId]);
            $profile = $stmt->fetch();
            if ($profile) {
                $_SESSION['profile'] = $profile;
                $_SESSION['display_name'] = $profile['first_name'] . ' ' . $profile['last_name'];
            }
            break;

        case 'driver':
            $stmt = db()->prepare("SELECT * FROM drivers WHERE user_id = ?");
            $stmt->execute([$userId]);
            $profile = $stmt->fetch();
            if ($profile) {
                $_SESSION['profile'] = $profile;
                $_SESSION['display_name'] = $profile['first_name'] . ' ' . $profile['last_name'];
            }
            break;

        case 'owner':
            $stmt = db()->prepare("SELECT * FROM vehicle_owners WHERE user_id = ?");
            $stmt->execute([$userId]);
            $profile = $stmt->fetch();
            if ($profile) {
                $_SESSION['profile'] = $profile;
                $_SESSION['display_name'] = $profile['owner_name'];
            }
            break;

        case 'company_admin':
            $stmt = db()->prepare("SELECT * FROM transport_companies WHERE user_id = ?");
            $stmt->execute([$userId]);
            $profile = $stmt->fetch();
            if ($profile) {
                $_SESSION['profile'] = $profile;
                $_SESSION['display_name'] = $profile['name'];
            }
            break;

        case 'super_admin':
            $_SESSION['display_name'] = 'Super Admin';
            break;
    }
}

/**
 * Register a new passenger
 */
function registerPassenger(array $data): array
{
    if (trim($data['first_name'] ?? '') === '' || trim($data['last_name'] ?? '') === '') {
        return ['success' => false, 'message' => 'First name and last name are required.'];
    }
    if (!isValidEmail($data['email'])) {
        return ['success' => false, 'message' => 'Invalid email address.'];
    }
    if (!isStrongPassword($data['password'])) {
        return ['success' => false, 'message' => 'Password must be at least 8 characters with uppercase, lowercase and number.'];
    }
    if ($data['password'] !== $data['password_confirm']) {
        return ['success' => false, 'message' => 'Passwords do not match.'];
    }

    // Check existing email
    $stmt = db()->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([strtolower(trim($data['email']))]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Email already registered.'];
    }

    try {
        Database::beginTransaction();

        $uuid = generateUuid();
        $hashed = password_hash($data['password'], PASSWORD_DEFAULT);

        $stmt = db()->prepare("
            INSERT INTO users (uuid, email, phone, password, role, status, email_verified_at)
            VALUES (?, ?, ?, ?, 'passenger', 'active', NULL)
        ");
        $stmt->execute([
            $uuid,
            $data['email'],
            $data['phone'] ?? null,
            $hashed,
        ]);
        $userId = (int) db()->lastInsertId();

        $stmt = db()->prepare("
            INSERT INTO passengers (user_id, first_name, last_name, city, district, province, preferred_language)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $userId,
            $data['first_name'],
            $data['last_name'],
            $data['city'] ?? null,
            $data['district'] ?? null,
            $data['province'] ?? null,
            $data['language'] ?? 'en',
        ]);

        Database::commit();

        return [
            'success' => true,
            'message' => 'Registration successful. You can now login.',
            'user_id' => $userId,
        ];
    } catch (Throwable $e) {
        Database::rollBack();
        error_log('Registration error: ' . $e->getMessage());
        return ['success' => false, 'message' => 'Registration failed. Please try again.'];
    }
}

/**
 * Check if user is logged in
 */
function isLoggedIn(): bool
{
    return !empty($_SESSION['logged_in']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user ID
 */
function currentUserId(): ?int
{
    return isLoggedIn() ? (int)$_SESSION['user_id'] : null;
}

/**
 * Get current user role
 */
function currentRole(): ?string
{
    return isLoggedIn() ? ($_SESSION['user_role'] ?? null) : null;
}

/**
 * Require login
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        setFlash('error', 'Please login to continue.');
        redirect(APP_URL . '/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? ''));
    }
}

/**
 * Require specific role(s)
 */
function requireRole(string|array $roles): void
{
    requireLogin();
    $roles = (array)$roles;
    if (!in_array(currentRole(), $roles, true)) {
        setFlash('error', 'You do not have permission to access this page.');
        redirect(getDashboardUrl(currentRole()));
    }
}

/**
 * Logout
 */
function logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

/**
 * Get dashboard URL by role
 */
function getDashboardUrl(?string $role): string
{
    return match ($role) {
        'passenger'     => APP_URL . '/passenger/passenger-dashboard.php',
        'driver'        => APP_URL . '/driver/driver-dashboard.php',
        'owner'         => APP_URL . '/owner/owner-dashboard.php',
        'company_admin' => APP_URL . '/company/company-dashboard.php',
        'super_admin'   => APP_URL . '/admin/admin-dashboard.php',
        default         => APP_URL . '/index.php',
    };
}

/**
 * Get current user data
 */
function currentUser(): ?array
{
    if (!isLoggedIn()) return null;
    return [
        'id' => $_SESSION['user_id'],
        'uuid' => $_SESSION['user_uuid'] ?? null,
        'email' => $_SESSION['user_email'] ?? null,
        'role' => $_SESSION['user_role'] ?? null,
        'display_name' => $_SESSION['display_name'] ?? 'User',
        'profile' => $_SESSION['profile'] ?? null,
    ];
}
