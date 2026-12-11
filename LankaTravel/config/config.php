<?php
/**
 * LankaTravel - Main Configuration
 * National Transport Booking System for Sri Lanka
 */

declare(strict_types=1);

// Optional local overrides (never commit config/local.php).
$localConfig = __DIR__ . '/local.php';
if (is_file($localConfig)) { require $localConfig; }

// Environment
define('APP_ENV', getenv('APP_ENV') ?: 'development'); // development | production
define('APP_DEBUG', APP_ENV !== 'production');
define('APP_NAME', 'LankaTravel');
define('APP_URL', rtrim(getenv('APP_URL') ?: 'http://localhost/LankaTravel', '/')); // Set APP_URL on deployment
define('APP_VERSION', '1.0.0');

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('CONFIG_PATH', ROOT_PATH . '/config');
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('UPLOADS_PATH', ROOT_PATH . '/uploads');
define('ASSETS_PATH', ROOT_PATH . '/assets');

// Timezone
date_default_timezone_set('Asia/Colombo');

// Session settings
ini_set('session.cookie_httponly', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.cookie_samesite', 'Lax');
if (APP_ENV === 'production' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')) {
    ini_set('session.cookie_secure', '1');
}

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error reporting
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Currency
define('CURRENCY', 'LKR');
define('CURRENCY_SYMBOL', 'Rs.');

// Languages
define('DEFAULT_LANG', 'en');
define('SUPPORTED_LANGS', ['en', 'si', 'ta']);

// Language selection is stored in the session.
if (isset($_GET['lang']) && in_array($_GET['lang'], SUPPORTED_LANGS, true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

// Booking settings
define('SEAT_HOLD_MINUTES', 10);
define('CANCELLATION_HOURS', 24);

// Upload limits
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
define('ALLOWED_DOC_TYPES', ['application/pdf', 'image/jpeg', 'image/png']);

// Security
define('CSRF_TOKEN_NAME', 'lankatravel_csrf');
define('PASSWORD_MIN_LENGTH', 8);

// Pagination
define('PER_PAGE', 12);

// Autoload helpers
require_once INCLUDES_PATH . '/functions.php';
require_once INCLUDES_PATH . '/auth.php';
require_once INCLUDES_PATH . '/permissions.php';
