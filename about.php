<?php
declare(strict_types=1);

define('APP_RUNNING', true);

require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';

$pageTitle = 'About';

require __DIR__ . '/includes/header.php';
?>
    <section class="about">
        <h1>About Us</h1>
        <p>Company history and leadership details are being prepared.</p>
    </section>
<?php
require __DIR__ . '/includes/footer.php';