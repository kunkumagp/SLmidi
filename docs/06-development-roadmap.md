# 6. Development Roadmap

Implementation starts only after this documentation pack is reviewed and the local environment is inspected. Each phase must be completed, tested, fixed and documented before moving to the next phase.

## Phase 0 — Documentation baseline
- Complete and cross-check this documentation pack.
- Resolve contradictions and label assumptions.
- Keep approved scope and exclusions visible.
- **Gate:** documentation is internally consistent; no application implementation begins before this gate.

## Phase 1 — Environment discovery
- Inspect OS, PHP CLI/web runtime, Composer, MySQL/MariaDB, Node/npm and required PHP extensions.
- Check available disk space and file permissions.
- Select stable compatible Laravel and package versions.
- Record exact versions and setup commands in README.
- **Gate:** a minimal Laravel application can be installed and run in the target local environment.

## Phase 2 — Laravel foundation
- Create the new Laravel application.
- Configure environment example, database connection and application timezone/locale.
- Establish routes, layouts, error handling and baseline styling.
- Add migrations and model relationships.
- Add safe fictional metadata seeders.
- **Gate:** migrations, seeders and baseline automated tests pass.

## Phase 3 — Admin access
- Implement admin authentication with no public registration.
- Protect admin routes and enforce policies/gates.
- Add dashboard shell and navigation.
- **Gate:** guest access denied; admin access verified; auth tests pass.

## Phase 4 — Catalogue administration
- Implement category CRUD.
- Implement music CRUD, slug handling, language/status validation and publication workflow.
- **Gate:** CRUD, validation, authorization and relationship tests pass.

## Phase 5 — Private MIDI file lifecycle
- Implement private disk configuration and upload validation.
- Implement safe upload, replacement and deletion.
- Implement controlled download response and event tracking.
- Verify path traversal protection, MIME/content validation and missing-file handling.
- **Gate:** file lifecycle and download tests pass; no public file exposure.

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
