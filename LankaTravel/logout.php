<?php
require_once __DIR__ . '/config/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validateCsrfToken($_POST[CSRF_TOKEN_NAME] ?? null)) {
    http_response_code(405);
    exit('Invalid logout request.');
}
logout();
redirect(APP_URL . '/index.php');
