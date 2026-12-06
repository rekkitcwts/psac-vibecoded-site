<?php
declare(strict_types=1);

// Guard: prevent direct access to this config file over HTTP.
// index.php defines APP_RUNNING before including this file.
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

// --------------------------------------------------------------------------
// Application configuration
// --------------------------------------------------------------------------

// Agency name — used in <title>, header brand text, and footer.
define('AGENCY_NAME', 'Proteger Security Agency Corporation');

// Base URL for generating absolute links.
// Leave empty for root-of-domain deployment. If the site lives in a
// subdirectory, set this to '/subdirectory' (no trailing slash).
// TODO: adjust if deployed to a subdirectory.
define('BASE_URL', '');

// --------------------------------------------------------------------------
// Contact placeholders (footer) — TODO: replace with real values.
// --------------------------------------------------------------------------
define('CONTACT_PHONE', 'TODO: replace with office phone');
define('CONTACT_EMAIL', 'TODO: replace with office email');
define('CONTACT_ADDRESS', 'TODO: replace with office address');

// --------------------------------------------------------------------------
// Database credentials — NOT populated in Phase 1.
// These keys exist so later phases can be dropped in without editing structure.
// TODO: populate when database layer is added.
define('DB_HOST', '');
define('DB_NAME', '');
define('DB_USER', '');
define('DB_PASS', '');

// --------------------------------------------------------------------------
// Error handling: display_errors must be OFF on shared hosting.
// Turn it on locally only for debugging, then set it back off before upload.
// No PHP errors, stack traces, or server paths may reach visitors.
// (Set at runtime via ini_set; .htaccess cannot override on all hosts.)
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);