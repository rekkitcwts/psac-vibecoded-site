<?php
declare(strict_types=1);

define('APP_RUNNING', true);

require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';

$pageTitle = 'About';

require __DIR__ . '/includes/header.php';
?>
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">About Us</p>
            <h1>About Proteger Security Agency Corporation</h1>
            <p>Company history and leadership details are being prepared.</p>
        </div>
    </section>
<?php
require __DIR__ . '/includes/footer.php';