# 9. Decisions and Assumptions

This document separates confirmed project decisions from implementation details that must be verified. If a decision changes, update this record and the affected documents together.

## 9.1 Approved decisions

| ID | Decision | Status |
|---|---|---|
| D001 | Project name is SLmidi. | Approved |
| D002 | Build a completely new website; do not use the old site as the code/database foundation. | Approved |
| D003 | Initial purpose is a professional functional portfolio project for CV/GitHub. | Approved |
| D004 | Use PHP/Laravel, MySQL, Blade and Tailwind CSS. | Approved |
| D005 | Public content languages are Sinhala, English and Hindi. | Approved |
| D006 | Initial delivery is a functional MVP, not a full commercial platform. | Approved |
| D007 | Use a hybrid music-platform direction, but limit initial work to the agreed portfolio MVP. | Approved |
| D008 | No AI features in the initial MVP. | Approved |
| D009 | Include public catalogue/search/detail/controlled download, admin content management, basic download statistics and read-only REST API v1. | Approved |
| D010 | Keep the initial budget at zero/low cost and avoid unnecessary paid infrastructure. | Approved |
| D011 | Only owned, licensed or otherwise authorized MIDI content may be stored or distributed. | Approved |
| D012 | Prepare and review planning documentation before application implementation. | Approved |
| D013 | Do not expand scope without explicit approval. | Approved |
| D014 | Owner's local development computer uses Windows and XAMPP; GitHub Actions Ubuntu is a separate CI environment. | Confirmed |
| D015 | Admin authentication uses Laravel's native session guard; there is no public registration. | Approved |
| D016 | New user records default to a non-privileged role; administrator privilege is assigned explicitly. | Approved |
| D017 | The first administrator is created through a hidden interactive Artisan password prompt; no default credentials are committed. | Approved |
| D018 | Admin login is limited to five attempts per minute per normalized email and client IP. | Approved |
| D019 | Privileged roles and MIDI storage metadata/counters are excluded from mass assignment and assigned only by trusted application code. | Adopted security control |
| D020 | MIDI uploads require explicit per-file redistribution-rights confirmation, recorded with timestamp and admin ID; replacing a file requires a new confirmation. | Adopted security control |
| D021 | MIDI files are stored on a dedicated private local disk; only a rate-limited controller route serves published, rights-confirmed downloads. | Adopted security control |
| D022 | MIDI upload limit defaults to 10 MiB (10,240 KiB); public downloads default to 30 requests per minute per client IP. | Adopted configurable defaults |
| D023 | Public REST API v1 is read-only and limited to 60 requests per minute per client IP. | Adopted in Phase 7 |
| D024 | API pagination defaults to 12 records and is capped at 50 records per page. | Adopted in Phase 7 |
| D025 | Admin login uses both a per-email/IP limit of 5 attempts/minute and an IP-wide limit of 20 attempts/minute. | Adopted in Phase 8 |
| D026 | Public catalogue and API database pagination is limited to the requested page; physical private-file existence is checked for displayed page records, while totals reflect database-eligible records. | Adopted in Phase 8; missing files may make a page shorter |

## 9.2 Technical recommendations adopted as planning baseline

- Conventional modular Laravel monolith.
- Private local filesystem disk for MIDI files and controller-mediated downloads.
- Session-based administrator authentication; no public registration.
- Eloquent ORM, migrations, Form Requests, API Resources and policies/gates.
- Read-only API under /api/v1.
- MySQL/MariaDB LIKE search with pagination; no external search service.
- PHPUnit, using the Laravel 12 skeleton's default test runner.
- Fictional category metadata seeders and synthetic test MIDI fixtures only.
- Do not store visitor IP addresses or full user-agent strings by default.
- Local timezone is Asia/Colombo; timestamps are stored consistently and displayed in the site timezone.

## 9.3 Assumptions to verify

| Item | Current assumption | Verification point |
|---|---|---|
| Local OS | Windows with XAMPP. | Supplied by owner; local versions not yet inspected. |
| PHP version | PHP 8.3 is used in CI; local PHP must satisfy Laravel 12 dependencies. | Inspect XAMPP CLI and Apache PHP versions locally. |
| Laravel version | Laravel 12. | Confirmed by generated application and lockfile. |
| Database | XAMPP MySQL-compatible MySQL/MariaDB. | Confirm actual local server/version when local access is available. |
| Frontend build | Vite with Tailwind CSS 4. | Generated and built in GitHub Actions. |
| Authentication scaffold | No public registration; admin auth is Phase 3. | Implement in Phase 3. |
| MIDI validation | Validate .mid/.midi extension and Standard MIDI File header/track chunk structure; do not trust client MIME metadata. | Passed in Phase 5 GitHub Actions CI. |
| Publish rule | Require a valid file on the private disk and explicit current rights confirmation before publishing. | Passed in Phase 5 GitHub Actions CI. |
| Download tracking | Atomically record a download event and count when the application accepts/prepares the response; this cannot guarantee that a remote client fully saved every byte. | Passed in Phase 5 GitHub Actions CI. |
| Category localization | Category names have optional Sinhala, English and Hindi fields. | UI fallback behavior in Phase 6. |
| Deployment | Local development first; production host/domain not selected. | Revisit after local MVP verification. |

## 9.4 Explicitly deferred

- AI recommendations or generated content.
- Payments, subscriptions, ads or donation processing.
- Social accounts, comments, messaging or community.
- Mobile applications and offline mode.
- Audio playback/production or MIDI editing tools.
- Cloud storage, external search engine, microservices and commercial-scale infrastructure.
- Production hosting and automated deployment pipeline.

## 9.5 Change process

1. Describe the requested change and reason.
2. Identify affected requirements, architecture, schema, tests and roadmap.
3. Obtain explicit approval for scope expansion or a change to approved decisions.
4. Update this document and all affected planning documents.
5. Only then implement the approved change.
