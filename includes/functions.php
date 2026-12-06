<?php
declare(strict_types=1);

// Guard: prevent direct access.
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

/**
 * Escape a value for safe output in HTML.
 * Every variable echoed into a template must pass through e().
 *
 * @param mixed $value
 * @return string
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}