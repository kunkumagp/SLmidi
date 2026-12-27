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

## 9.2 Technical recommendations adopted as planning baseline

These are architecture recommendations for the MVP and may be refined during implementation without changing product scope:
- Conventional modular Laravel monolith.
- Private local filesystem disk for MIDI files and controller-mediated downloads.
- Session-based administrator authentication; no public registration.
- Eloquent ORM, migrations, Form Requests, API Resources and policies/gates.
- Read-only API under `/api/v1`.
- MySQL `LIKE` search with pagination; no external search service.
- PHPUnit or Pest, selected for compatibility with the Laravel version.
- Fictional metadata seeders and synthetic test MIDI fixtures only.
- Do not store visitor IP addresses or full user-agent strings by default.

## 9.3 Assumptions to verify

| Item | Current assumption | Verification point |
|---|---|---|
| PHP version | PHP 8.3 or a compatible newer stable version is preferred. | Inspect actual local CLI and web runtime before Laravel selection. |
| Laravel version | Choose a stable supported version compatible with installed PHP and dependencies. | Phase 1 environment discovery. |
| Database | MySQL or compatible MariaDB is available. | Inspect local environment and version. |
| Frontend build | Tailwind build workflow will use the package tooling supported by selected Laravel starter setup. | Check Node/npm availability; choose Vite-compatible versions. |
| Authentication scaffold | Use a maintained Laravel-compatible option or a minimal first-party implementation. | Compare compatibility and keep dependencies lean. |
| MIDI validation | Validate extension, MIME and actual MIDI structure sufficiently to reject non-MIDI files. | Select/implement validation strategy and test with synthetic fixtures. |
| Publish rule | Prefer requiring an authorized MIDI file before publishing an entry. | Confirm during catalogue/file workflow implementation; document any change. |
| Download tracking | Record an accepted download response; this cannot guarantee that a remote client fully saved every byte. | Implement and document the chosen response lifecycle hook. |
| Category localization | Category names can have optional Sinhala, English and Hindi fields. | Confirm UI fallback behavior during design implementation. |
| Deployment | Local development first; production host/domain not selected. | Revisit only after local MVP is verified. |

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
