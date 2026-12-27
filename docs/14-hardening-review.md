# Phase 8 — Security Hardening and Quality Review

## Review status

<escape>Issue #11</escape> source-level review and automated hardening checks completed. GitHub Actions run 52134003733 passed with 78 automated tests (575 assertions), Composer validation and audit, MySQL 8.4 migrations/seeders, npm audit, Vite production build and Laravel route verification. This is not a third-party penetration test or a substitute for deployment-specific security review.

## Confirmed defects corrected

1. **Inactive-category homepage exposure:** homepage queries now reuse the shared public catalogue eligibility query, which excludes music assigned to inactive categories.
2. **Inactive-category direct download:** the controlled download route now rechecks the complete public eligibility rules, including active category status, inside a transaction. It locks the music record and its assigned category before incrementing the count and creating the event.
3. **Unbounded API catalogue loading:** API pagination now applies database pagination before checking physical file availability, avoiding loading the entire eligible catalogue and checking every file on each request. Public website pagination uses the same service.
4. **Admin login rate-limit bypass across email addresses:** login now applies both the existing five-attempt per-email/IP limit and an additional twenty-attempt per-IP limit per minute.
5. **Cancelled music metadata save reporting:** a model save cancelled by an event is now treated as a failed update rather than reported as success.
6. **Baseline browser response hardening:** global response headers set X-Content-Type-Options: nosniff, X-Frame-Options: DENY, Referrer-Policy: strict-origin-when-cross-origin and a restrictive Permissions-Policy.

## Additional checks

- Blade output escaping is covered by a public detail-page regression test.
- Public homepage and direct download behavior for inactive categories are covered by regression tests.
- API query tests confirm database-level page limits are applied before file availability checks.
- Composer dependency audit and npm audit are included in the Laravel CI workflow.
- .env files are excluded by .gitignore; no .env file is part of the repository tree.
- Private MIDI storage remains separate from the public disk; synthetic MIDI bytes are used by tests.
- API responses continue to omit private storage paths, hashes, filenames, file sizes and rights audit identifiers.
- Download event records do not store visitor IP addresses or full user-agent strings.

## Dependency audit

Composer and npm audits are executed by GitHub Actions. The completed Phase 8 run (52134003733) reported no Composer security advisories and zero npm vulnerabilities. Re-run these checks before production deployment because advisories change over time.

## Pagination behavior and limitation

Database pagination is bounded to the requested page. Physical file existence is checked only for those page records. Pagination totals therefore represent database-eligible records, not a full filesystem inventory. If a file is manually removed outside the application, a page may contain fewer visible records than its page size until the stale record is repaired. This is an intentional trade-off to avoid unbounded filesystem scans on every request. Normal application replacement/removal operations update metadata and storage together.

## Production configuration checklist

Before any public production deployment:
- Set APP_ENV=production, APP_DEBUG=false, a strong unique APP_KEY, and an HTTPS APP_URL.
- Enable secure session cookies (SESSION_SECURE_COOKIE=true) only when HTTPS is correctly configured end-to-end.
- Configure trusted proxies deliberately if deployed behind a reverse proxy; rate limits depend on the resolved client IP.
- Keep storage and the private MIDI directory outside the web document root; do not create a public symlink to private MIDI files.
- Set PHP upload_max_filesize to at least the configured MIDI limit and post_max_size slightly higher.
- Confirm web-server request limits, writable storage/log directories, backups and access permissions.
- Configure HSTS only after HTTPS is permanently enforced. A strict Content Security Policy is deferred until deployment and browser behavior can be tested.
- Re-run Composer/npm audits and review GitHub Actions permissions and third-party action versions.

## Deferred verification and residual limitations

- Windows/XAMPP local setup, Apache/PHP configuration and MariaDB compatibility have not been tested on the owner's computer.
- Manual browser checks at mobile/desktop widths, keyboard-only accessibility review and screen-reader checks remain deferred.
- No external penetration test, load test or production-host review has been performed.
- HSTS and Content Security Policy are not enabled because the production HTTPS/domain and deployment asset behavior have not yet been verified.
- The public catalogue uses SQL LIKE search and local private storage; this remains suitable for the current portfolio MVP, not a claim of commercial-scale performance.

## Phase 8 conclusion

The reviewed code has no known unresolved critical/high-severity issue from this source-level review. This statement is limited to the inspected repository and automated checks; it is not a guarantee of security or a penetration-test certification.
