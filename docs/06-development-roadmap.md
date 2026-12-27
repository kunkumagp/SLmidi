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
- Protect admin routes with authentication and admin middleware.
- Add dashboard shell and navigation.
- Verify login throttling, session regeneration/invalidation and non-admin denial.
- **Gate:** PASSED in GitHub Actions: MySQL migrations/seeders, 16 automated tests (64 assertions), Vite production build and Laravel route verification. Local Windows/XAMPP verification remains separately documented and deferred.

## Phase 4 — Catalogue administration
- Implemented in Issue #7: administrator-only category and music CRUD, localized category labels, search/filter/pagination, server-generated unique slugs and language/status validation.
- Protect administrator role and music file metadata from mass assignment.
- Prevent deletion of categories that are still assigned to music.
- Keep new records as drafts; publishing requires a verified private MIDI file and the rights-confirmation workflow delivered in Phase 5.
- **Gate:** PASSED in GitHub Actions: 33 automated tests (125 assertions), Composer validation, MySQL 8.4 migrations/seeders, Vite production build and Laravel route verification. Windows/XAMPP local verification remains deferred.

## Phase 5 — Private MIDI file lifecycle
- Implemented on Issue #8: dedicated private disk, generated storage paths, SHA-256/size metadata and safe display filename.
- Validate .mid/.midi extension and Standard MIDI File header/track chunks; enforce configurable upload size without trusting client MIME metadata.
- Require explicit per-upload redistribution-rights confirmation with timestamp and admin audit; replacement requires fresh confirmation.
- Implement safe replacement, removal and record deletion; unpublish before file removal; log filesystem cleanup failures.
- Add rate-limited public download route for published, rights-confirmed records; atomically record event and counter.
- **Gate:** PASSED in GitHub Actions: 50 automated tests (271 assertions), Composer validation, MySQL 8.4 migrations/seeders, Vite production build and Laravel route verification. Local Windows/XAMPP verification remains deferred.

## Phase 6 — Public website
- Build responsive homepage, catalogue, search, filters, category/language navigation and detail pages.
- Add recent/popular sections and SEO metadata.
- Verify only published content is visible.
- **Gate:** public user journeys and responsive/manual checks pass.

## Phase 7 — REST API v1
- Add read-only endpoints and API Resources.
- Add validation, pagination caps and consistent JSON errors.
- **Gate:** API contract and visibility tests pass.

## Phase 8 — Hardening and quality review
- Run full automated suite.
- Review authorization, validation, storage, logs, query performance and accessibility basics.
- Fix defects; inspect dependency and configuration hygiene.
- **Gate:** no known critical/high-severity defects; all required tests pass.

## Phase 9 — Portfolio packaging
- Complete root README with actual versions, installation, setup, screenshots, API documentation, tests and limitations.
- Add safe screenshots and synthetic sample data only.
- Confirm no secrets or unauthorized content.
- Describe only implemented and verified features in CV/portfolio.
- **Gate:** a fresh setup following README succeeds in the verified environment.

## Delivery rule

Do not skip a phase because files or code appear to exist. A phase is complete only after its acceptance checks are executed and results are verified. If a blocker occurs, document it and complete independent safe work without claiming the blocked phase is complete.
