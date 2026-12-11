<?php
/**
 * LankaTravel - Helper Functions
 */

declare(strict_types=1);

/**
 * Generate UUID v4
 */
function generateUuid(): string
{
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

/**
 * Generate booking reference
 */
function generateBookingReference(): string
{
    return 'LT' . strtoupper(substr(uniqid(), -8)) . random_int(10, 99);
}

/**
 * Generate ticket number
 */
function generateTicketNumber(): string
{
    return 'TKT' . date('ymd') . strtoupper(substr(uniqid(), -6));
}

/**
 * Sanitize string input
 */
function clean(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Escape for HTML output
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Redirect helper
 */
function redirect(string $url, int $status = 302): never
{
    header('Location: ' . $url, true, $status);
    exit;
}

/**
 * JSON response helper
 */
function jsonResponse(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * CSRF Token generation & validation
 */
function generateCsrfToken(): string
{
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function csrfField(): string
{
    $token = generateCsrfToken();
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . e($token) . '">';
}

function validateCsrfToken(?string $token): bool
{
    if (empty($token) || empty($_SESSION[CSRF_TOKEN_NAME])) {
        return false;
    }
    return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Flash messages
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function getFlash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

/**
 * Format currency
 */
function formatMoney(float $amount, bool $symbol = true): string
{
    $formatted = number_format($amount, 2);
    return $symbol ? CURRENCY_SYMBOL . ' ' . $formatted : $formatted;
}

/**
 * Format date for Sri Lanka
 */
function formatDate(?string $date, string $format = 'd M Y'): string
{
    if (!$date) return '';
    $dt = new DateTime($date);
    return $dt->format($format);
}

function formatDateTime(?string $datetime, string $format = 'd M Y, h:i A'): string
{
    if (!$datetime) return '';
    $dt = new DateTime($datetime);
    return $dt->format($format);
}

/**
 * Get asset URL
 */
function asset(string $path): string
{
    return rtrim(APP_URL, '/') . '/assets/' . ltrim($path, '/');
}

/**
 * Get upload URL
 */
function uploadUrl(string $path): string
{
    return rtrim(APP_URL, '/') . '/uploads/' . ltrim($path, '/');
}

/**
 * Current language
 */
function currentLang(): string
{
    return $_SESSION['lang'] ?? DEFAULT_LANG;
}

/**
 * Simple translation helper (loads from lang files)
 */
function __(string $key, array $replace = []): string
{
    static $translations = [];
    $lang = currentLang();

    if (!isset($translations[$lang])) {
        $file = ROOT_PATH . "/lang/{$lang}/messages.php";
        $translations[$lang] = file_exists($file) ? require $file : [];
    }

    $text = $translations[$lang][$key] ?? $key;

    foreach ($replace as $search => $value) {
        $text = str_replace(':' . $search, (string)$value, $text);
    }

    return $text;
}

/**
 * Check if request is AJAX
 */
function isAjax(): bool
{
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) 
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Get client IP
 */
function getClientIp(): string
{
    $keys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($keys as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = explode(',', $_SERVER[$key])[0];
            if (filter_var(trim($ip), FILTER_VALIDATE_IP)) {
                return trim($ip);
            }
        }
    }
    return '0.0.0.0';
}

/**
 * Validate email
 */
function isValidEmail(string $email): bool
{
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate Sri Lankan phone (basic)
 */
function isValidPhone(string $phone): bool
{
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    return (bool) preg_match('/^(\+94|0)?7[0-9]{8}$/', $phone);
}

/**
 * Password strength check
 */
function isStrongPassword(string $password): bool
{
    return strlen($password) >= PASSWORD_MIN_LENGTH
        && preg_match('/[A-Z]/', $password)
        && preg_match('/[a-z]/', $password)
        && preg_match('/[0-9]/', $password);
}

/**
 * Normalize route/location input so city searches still match regardless of case
 * or minor spacing differences.
 */
function normalizeLocationKey(?string $value): string
{
    if ($value === null) {
        return '';
    }

    $value = trim($value);
    $value = preg_replace('/\s+/', ' ', $value) ?? $value;
    $value = preg_replace('/[\-–—]+/', ' ', $value) ?? $value;

    return trim(strtolower($value));
}

function locationSearchVariants(?string $value): array
{
    $base = normalizeLocationKey($value);
    if ($base === '') {
        return [];
    }

    $variants = [
        $base,
        strtolower(trim($value ?? '')),
        ucwords(strtolower(trim($value ?? ''))),
        preg_replace('/\s+/', ' ', trim($value ?? '')),
    ];

    $seen = [];
    foreach ($variants as $variant) {
        $variant = normalizeLocationKey($variant);
        if ($variant !== '' && !isset($seen[$variant])) {
            $seen[$variant] = true;
        }
    }

    return array_keys($seen);
}

/**
 * Sri Lanka provinces
 */
function getProvinces(): array
{
    return [
        'Western' => 'Western',
        'Central' => 'Central',
        'Southern' => 'Southern',
        'Northern' => 'Northern',
        'Eastern' => 'Eastern',
        'North Western' => 'North Western',
        'North Central' => 'North Central',
        'Uva' => 'Uva',
        'Sabaragamuwa' => 'Sabaragamuwa',
    ];
}

/**
 * Sri Lanka districts
 */
function getDistricts(): array
{
    return [
        'Colombo', 'Gampaha', 'Kalutara',
        'Kandy', 'Matale', 'Nuwara Eliya',
        'Galle', 'Matara', 'Hambantota',
        'Jaffna', 'Kilinochchi', 'Mannar', 'Vavuniya', 'Mullaitivu',
        'Batticaloa', 'Ampara', 'Trincomalee',
        'Kurunegala', 'Puttalam',
        'Anuradhapura', 'Polonnaruwa',
        'Badulla', 'Monaragala',
        'Ratnapura', 'Kegalle',
    ];
}

/**
 * Log admin action
 */
function logAdminAction(int $userId, string $action, ?string $entityType = null, ?int $entityId = null, $oldValues = null, $newValues = null): void
{
    try {
        $stmt = db()->prepare("
            INSERT INTO admin_logs (user_id, action, entity_type, entity_id, old_values, new_values, ip_address, user_agent)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $userId,
            $action,
            $entityType,
            $entityId,
            $oldValues ? json_encode($oldValues) : null,
            $newValues ? json_encode($newValues) : null,
            getClientIp(),
            $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]);
    } catch (Exception $e) {
        // Silent fail for logging
        error_log('Admin log failed: ' . $e->getMessage());
    }
}

/**
 * Create notification
 */
function createNotification(int $userId, string $type, string $title, string $message, array $data = []): void
{
    try {
        $stmt = db()->prepare("
            INSERT INTO notifications (user_id, type, title, message, data)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $userId,
            $type,
            $title,
            $message,
            !empty($data) ? json_encode($data) : null,
        ]);
    } catch (Exception $e) {
        error_log('Notification failed: ' . $e->getMessage());
    }
}
