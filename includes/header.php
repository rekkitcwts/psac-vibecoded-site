<?php
declare(strict_types=1);

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? AGENCY_NAME) ?> | <?= e(AGENCY_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/tokens.css">
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="<?= e(BASE_URL) ?>/index.php" class="brand" aria-label="<?= e(AGENCY_NAME) ?> home">
    <img class="site-logo" src="<?= e(BASE_URL) ?>/assets/img/logo.png" alt="<?= e(AGENCY_NAME) ?> logo" width="709" height="702" loading="lazy">
</a>
            <button class="nav-toggle" aria-expanded="false" aria-controls="primary-nav" aria-label="Toggle navigation">
                <span class="hamburger"></span>
            </button>
            <nav class="primary-nav" id="primary-nav">
                <ul class="nav-list">
                    <li><a href="<?= e(BASE_URL) ?>/index.php">Home</a></li>
                    <li><a href="<?= e(BASE_URL) ?>/guarding.php">Guarding</a></li>
                    <li><a href="<?= e(BASE_URL) ?>/about.php">About</a></li>
                    <li><a href="<?= e(BASE_URL) ?>/careers.php">Careers</a></li>
                    <li><a href="<?= e(BASE_URL) ?>/contact.php">Contact</a></li>
                </ul>
                <a href="<?= e(BASE_URL) ?>/contact.php" class="quote-btn">Get a Quote</a>
            </nav>
        </div>
    </header>
    <main>