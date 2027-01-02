# 7. Testing Plan

## 7.1 Approach
Use PHPUnit feature tests for observable behavior and unit tests for focused domain/service logic. Tests use an isolated database and temporary test storage. Never run destructive tests against production data.

## 7.2 Public website feature tests
- Homepage renders and shows only published, rights-confirmed music in active categories with existing private files.
- Homepage popular/recent sections link to public detail pages.
- Catalogue pagination, title/description search, language and multiple hierarchical category filters work.
- Combined filters work and query state is preserved across pages.
- Inactive categories and their music are not publicly exposed.
- Draft, unconfirmed, invalid private-disk, unsafe-path and missing-file detail pages return 404.
- SEO title, description and canonical metadata use expected values.
- Detail download links point to the controlled download route.
- Download action streams the private file and updates event/count through the existing lifecycle.
- Invalid language/category filter values return validation errors.

## 7.3 Admin and file feature tests
- Guest cannot view dashboard or CRUD endpoints; admin can; non-admin is denied.
- Login rate limiting (per email/IP and IP-wide), session regeneration/invalidation and first-admin command behavior.
- Category CRUD, localized labels, hierarchy cycle prevention, seed idempotency, active/sort order, generated slugs and safe deletion/rollback protection.
- Bulk MIDI shared category defaults, per-track overrides and existing artist/language selection behavior.
- Music CRUD, language/status/category validation, unique slugs and protected metadata.
- Upload validates extension, Standard MIDI header/track chunks and configured size.
- Rights confirmation is required for upload and replacement; file is private.
- Replacement/removal/deletion and failure cleanup preserve consistency.
- Publishing requires a valid private file and rights confirmation.
- Downloads reject drafts, unconfirmed, inactive-category, missing files and unsafe paths; apply rate limiting; atomically record event/count.
- No IP address or user-agent is stored in download events.

## 7.4 API tests (Phase 7)
- Catalogue, detail, active categories and search return stable JSON resources and consistent success/error envelopes.
- Combined filters, pagination metadata, page-size cap, invalid values and required search terms are tested.
- Unconfirmed, draft, missing-file, unsafe-path and inactive-category content is excluded.
- Unsupported write methods return JSON 405; API responses remain JSON without requiring an Accept header.
- API per-IP rate limit returns a consistent JSON 429 response after 60 requests per minute.

Phase 7 GitHub Actions verification: 72 tests passed (535 assertions), including API pagination, rate-limit, validation, visibility and error-envelope coverage.
- API never serializes private paths, unpublished records or internal admin fields.
- Query validation, page-size cap and unsupported write methods behave predictably.

Phase 8 GitHub Actions verification: 78 tests passed (575 assertions). Composer audit reported no security vulnerability advisories; npm audit reported zero vulnerabilities.

## 7.5 Database and security checks
- Public/API catalogue pagination performs bounded database reads and checks file availability only for the requested page.
- Global response headers include nosniff, frame denial, strict-origin referrer policy and a restrictive permissions policy.
- Composer and npm dependency audits run in the Laravel CI workflow.
- Foreign keys, unique slugs and indexes work.
- Authentication/authorization bypass attempts, CSRF, mass assignment, XSS-safe rendering, SQL binding, upload validation, path traversal and private storage isolation are covered.
- Error pages do not expose stack traces, SQL, secrets or filesystem paths.
- Public HTML metadata is escaped; baseline browser security headers are present.
- Composer and npm dependency audit checks pass.

## 7.6 Manual verification checklist
- [ ] Homepage and navigation at mobile and desktop widths.
- [ ] Sinhala, English and Hindi text renders correctly.
- [ ] Search, filters and pagination work together.
- [ ] Draft and published workflow behaves correctly.
- [ ] Admin upload, replace and delete flows.
- [ ] Downloaded file opens as a valid MIDI file in an appropriate player/tool.
- [ ] Missing file behavior is understandable and safe.
- [ ] API responses can be inspected with a REST client after Phase 7.
- [ ] README setup instructions work from a fresh clone.

## 7.7 Completion criteria
All required automated tests and critical security checks pass. Manual browser and Windows/XAMPP checks are recorded separately and must not be claimed when not performed.
