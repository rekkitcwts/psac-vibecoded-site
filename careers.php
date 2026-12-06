<?php
declare(strict_types=1);

define('APP_RUNNING', true);

require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';

$pageTitle = 'Careers';

require __DIR__ . '/includes/header.php';
?>
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">Careers</p>
            <h1>Join Our Team</h1>
            <p>We are always looking for dedicated, licensed security professionals to join our guarding teams.</p>
        </div>
    </section>

    <section class="careers-placeholder">
        <div class="container">
            <p><strong>No open positions listed yet.</strong></p>
            <p>An application form will be available here in a future phase. Please check back or contact us directly for opportunities.</p>
        </div>
    </section>
<?php
require __DIR__ . '/includes/footer.php';