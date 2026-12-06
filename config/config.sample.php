<?php
declare(strict_types=1);

// Sample configuration file. Copy to config.php and fill in real values.
// This file is safe to commit; config.php should NOT contain real secrets.

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

define('AGENCY_NAME', 'Proteger Security Agency Corporation');
define('BASE_URL', '');
define('CONTACT_PHONE', 'TODO: replace with office phone');
define('CONTACT_EMAIL', 'TODO: replace with office email');
define('CONTACT_ADDRESS', 'TODO: replace with office address');
define('DB_HOST', '');
define('DB_NAME', '');
define('DB_USER', '');
define('DB_PASS', '');

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);