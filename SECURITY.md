# Security Checklist — Proteger Security Agency Corporation

## Phase 1 — Completed (this phase)

- [x] `.htaccess` with `Options -Indexes`, denial of direct access to `/config/` and `/includes/`, dotfile blocking, and baseline security headers (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`).
- [x] `config/config.php` guarded against direct HTTP access via `APP_RUNNING` constant check.
- [x] No real credentials in config — DB constants present but empty with `TODO` comments; sample file provided.
- [x] `e()` escaping helper in `includes/functions.php` used for all echoed variables (`htmlspecialchars(ENT_QUOTES, 'UTF-8')`).
- [x] Every PHP file starts with `declare(strict_types=1)` and has no closing `?>` tag.
- [x] `display_errors` set to `0` in config; no PHP errors/stack traces exposed to visitors.
- [x] No sessions started in this phase.
- [x] No secrets, API keys, tokens, or passwords in code or comments.
- [x] No analytics, third-party scripts, external fonts, or CDN links — everything self-hosted or system fonts.
- [x] Includes use `__DIR__`-based paths, never request data; no `eval()`, `extract()`, or variable variables.
- [x] `.gitkeep` placeholder in `/assets/img/` (empty image folder reserved for logo).

## Deferred to later phases

- [ ] CSRF tokens for any form submissions.
- [ ] Rate limiting on contact / quote requests.
- [ ] Form input sanitization and validation (contact form not built in Phase 1).
- [ ] HTTPS enforcement (HSTS, `cookie_secure` flag once HTTPS is confirmed).
- [ ] Content-Security-Policy header (commented placeholder in `.htaccess`).
- [ ] Database layer (PDO with prepared statements) — DB constants are empty placeholders.
- [ ] Session security hardening (`session.cookie_httponly`, `session.cookie_samesite=Lax`).
- [ ] Logo image upload at `/assets/img/logo.png` (text brand used in Phase 1).