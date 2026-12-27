# 6. Development Roadmap

Implementation starts only after the planning documentation baseline is reviewed. Each phase must be completed, tested, fixed and documented before moving to the next phase.

## Phase 0 — Documentation baseline
- Complete and cross-check this documentation pack.
- Resolve contradictions and label assumptions.
- Keep approved scope and exclusions visible.
- **Gate:** documentation is internally consistent; no application implementation begins before this gate.

## Phase 1 — Environment discovery
- Inspect the owner's Windows/XAMPP environment and actual PHP CLI/web runtime, Composer, MySQL/MariaDB, Node/npm and required PHP extensions when local access is available.
- Use GitHub-hosted CI as a separate verification environment in the meantime.
- Record exact CI versions and local setup commands in README.
- **Gate:** a minimal Laravel application can be installed and run in the target local environment; until local access is tested, record this as deferred.

## Phase 2 — Laravel foundation
- Create the new Laravel application and commit Composer/npm lockfiles.
- Configure Windows/XAMPP-oriented environment example, MySQL/MariaDB connection and Asia/Colombo timezone.
- Establish routes, Blade layouts, error handling and baseline responsive styling.
- Add category, music and download-event migrations and Eloquent relationships.
- Add safe fictional category metadata seeders only.
- Configure actual-repository GitHub Actions checks for MySQL migrations, seeders, tests and frontend build.
- **Gate:** repository CI migrations, seeders, automated tests and frontend build pass; local Windows/XAMPP verification remains separately documented if not available.

## Phase 3 — Admin access
- Implemented in Issue #6: native session-based admin authentication, no public registration, explicit admin role checks and a secure interactive first-admin command.
- **Gate:** PASSED in GitHub Actions: 16 automated tests (64 assertions), Vite production build and route verification. Local Windows/XAMPP verification remains separately documented and deferred.

## Phase 4 — Catalogue administration
- Implemented in Issue #7: administrator-only category and music CRUD, localized category labels, search/filter/pagination, server-generated unique slugs and language/status validation.
- **Gate:** PASSED in GitHub Actions: 33 automated tests (125 assertions), Composer validation, MySQL 8.4 migrations/seeders, Vite production build and Laravel route verification. Windows/XAMPP local verification remains deferred.

## Phase 5 — Private MIDI file lifecycle
- Implemented on Issue #8: private storage, MIDI content validation, rights confirmation audit, safe replacement/removal, and controlled downloads with atomic event/count tracking.
- **Gate:** PASSED in GitHub Actions: 50 automated tests (271 assertions), Composer validation, MySQL 8.4 migrations/seeders, Vite production build and Laravel route verification. Local Windows/XAMPP verification remains deferred.

## Phase 6 — Public website
- Implemented in Issue #9: responsive homepage, public catalogue, title/description search, language and active-category filters, pagination, public music details, popular/recent sections, SEO metadata and controlled download links.
- Public visibility requires published status, rights confirmation, private-disk metadata and an existing safe MIDI file; inactive-category records are excluded.
- **Gate:** PASSED in GitHub Actions: 63 automated tests (375 assertions), Composer validation, MySQL 8.4 migrations/seeders, Vite production build and Laravel route verification. Manual responsive browser checks and Windows/XAMPP verification remain deferred until local browser access is available.

## Phase 7 — REST API v1
- Implemented in Issue #10: read-only /api/v1 music listing/detail, active categories and search endpoints; bounded pagination, language/category/search filters, JSON resources/envelopes, 60/minute rate limit and public-file visibility checks.
- **Gate:** PASSED in GitHub Actions: 72 automated tests (535 assertions), Composer validation, MySQL 8.4 migrations/seeders, Vite production build and Laravel route verification. API routes are registered and read-only; local Windows/XAMPP checks remain deferred.

## Phase 8 — Hardening and quality review
- Implemented on Issue #11: consistent public eligibility checks, active-category download enforcement, bounded database pagination, layered admin login throttling, save-failure handling, baseline response security headers and automated dependency audits.
- Added regression tests for inactive-category exposure, XSS-safe output, per-IP login throttling, bounded API pagination and cancelled metadata saves.
- Review findings and production checklist: docs/14-hardening-review.md.
- **Gate:** PASSED in GitHub Actions: 78 automated tests (575 assertions), Composer audit (no security advisories), npm audit (zero vulnerabilities), Composer validation, MySQL 8.4 migrations/seeders, Vite production build and Laravel route verification. Windows/XAMPP and manual browser/accessibility checks remain deferred.

## Phase 9 — Portfolio packaging
- Implemented in Issue #12: root README expanded with actual CI/runtime versions, Windows/XAMPP setup, first-admin instructions, API endpoints, test commands, CI evidence, scope exclusions and known limitations.
- Added direct links to setup, API, security and portfolio documentation.
- Reviewed tracked-file scope, .gitignore, .env.example, CI workflow and database seeder for obvious secret exposure and unauthorized content. Seeder contains fictional category metadata only; no MIDI assets are bundled.
- Genuine screenshots and a live demo were not fabricated: screenshots require a real browser capture and local visual verification, which remain deferred along with Windows/XAMPP setup.
- Portfolio/CV descriptions must be limited to implemented features and CI-verified claims; do not imply production deployment, local verification, penetration testing or commercial-scale readiness.
- **Gate:** PASSED in Issue #12; PR #12 merged to dev. Branch and post-merge Laravel CI and environment smoke test passed. Fresh Windows/XAMPP setup and browser capture remain explicitly pending.

## Phase 10 — Final verification and delivery readiness
- Implemented in Issue #13: reconcile project metadata, remove obsolete repository-write bootstrap automation, retire the stale duplicate README and complete a final repository/source/configuration review.
- Verify project identity and licensing metadata without assigning an unapproved open-source license.
- Review the actual Laravel CI workflow, environment smoke workflow, public/API routes, private MIDI storage boundaries, seeder content, environment example and ignore rules.
- Record the final automated verification results and distinguish GitHub-hosted CI from owner-environment/manual/deployment checks.
- **Gate:** PASSED in Issue #13 / PR #13, merged to `dev` as `8d86e5059213b26698de46183390ca0293d113b0`. Phase 10 PR checks passed (78 tests / 575 assertions, Composer/npm audits, MySQL migrations/seeders, Vite build and route verification); both Laravel CI and environment smoke test passed again on the merged `dev` commit. Evidence is recorded in docs/16-final-verification.md. Local Windows/XAMPP, browser/accessibility, screenshots, live deployment, external penetration testing and load testing remain explicitly deferred.

## Delivery rule

Do not skip a phase because files or code appear to exist. A phase is complete only after its acceptance checks are executed and results are verified. If a blocker occurs, document it and complete independent safe work without claiming the blocked phase is complete.
