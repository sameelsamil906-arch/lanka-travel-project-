<?php
/**
 * LankaTravel - Common Header
 */
if (!defined('APP_NAME')) {
    require_once __DIR__ . '/../config/config.php';
}
$currentUser = currentUser();
$pageTitle = $pageTitle ?? APP_NAME;
$pageDescription = $pageDescription ?? 'Book buses and trains across Sri Lanka. Safe, reliable and convenient national transport booking.';
?>
<!DOCTYPE html>
<html lang="<?= e(currentLang()) ?>" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#087f71">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <?php if (!empty($extraCss)): ?>
        <?= $extraCss ?>
    <?php endif; ?>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include INCLUDES_PATH . '/navbar.php'; ?>

    <!-- Flash Messages -->
    <?php $flashes = getFlash(); if (!empty($flashes)): ?>
    <div class="container mt-3">
        <?php foreach ($flashes as $flash): ?>
            <div class="alert alert-<?= e($flash['type'] === 'error' ? 'danger' : $flash['type']) ?> alert-dismissible fade show shadow-sm" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <main class="flex-grow-1">
