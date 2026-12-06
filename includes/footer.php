<?php
declare(strict_types=1);

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}
?>
    </main>
    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-brand">
                <strong><?= e(AGENCY_NAME) ?></strong>
                <p class="footer-contact">
                    <?= e(CONTACT_PHONE) ?> | <?= e(CONTACT_EMAIL) ?> | <?= e(CONTACT_ADDRESS) ?>
                </p>
            </div>
            <nav class="footer-nav">
                <ul>
                    <li><a href="<?= e(BASE_URL) ?>/privacy.php">Privacy Policy</a></li>
                    <li><a href="<?= e(BASE_URL) ?>/careers.php">Careers</a></li>
                    <li><a href="<?= e(BASE_URL) ?>/contact.php">Contact</a></li>
                </ul>
            </div>
            <p class="footer-license">Licensing and accreditation details to be added.</p>
        </div>
    </footer>
</body>
</html>