# SLmidi Planning Documentation

This directory contains the approved planning baseline for the new SLmidi portfolio MVP. Read the documents in numerical order before implementation.

## Document index

1. [Requirements](01-requirements.md) — goals, users, scope and acceptance criteria.
2. [Architecture](02-architecture.md) — application boundaries, request flows and security.
3. [Database design](03-database-design.md) — tables, fields, constraints and indexes.
4. [ER diagram](04-database-er-diagram.md) — Mermaid entity relationships.
5. [Feature breakdown](05-feature-breakdown.md) — functional modules and acceptance checks.
6. [Development roadmap](06-development-roadmap.md) — phased delivery sequence and gates.
7. [Testing plan](07-testing-plan.md) — automated and manual verification.
8. [Repository structure](08-repository-structure.md) — planned Laravel layout.
9. [Decisions and assumptions](09-decisions-and-assumptions.md) — approved decisions and items to verify.
10. [Development environment](10-development-environment.md) — GitHub CI and local Windows/XAMPP setup guidance.
11. [Admin catalogue guide](11-admin-catalogue-guide.md) — administrator workflows for categories and music records.
12. [Public website guide](12-public-website-guide.md) — visitor-facing homepage, catalogue, search, filters and downloads.
13. [REST API v1](13-rest-api-v1.md) — public read-only JSON endpoints, response contract, filters and limits.
14. [Hardening review](14-hardening-review.md) — Phase 8 security findings, corrective actions, dependency audits and deferred production checks.

## Baseline

- Project: **SLmidi**, a new implementation; it is not a migration of the former website.
- Initial purpose: a functional, demonstrable portfolio project for CV and GitHub.
- Stack direction: PHP, Laravel, MySQL, Blade and Tailwind CSS.
- Public languages: Sinhala, English and Hindi.
- Documentation was completed and reviewed before application implementation.
- Phase 4 category and music administration passed GitHub Actions verification on 2026-12-27.
- Phase 5 private MIDI lifecycle passed GitHub Actions verification on 2026-12-27 (50 tests, 271 assertions).
- Phase 6 public website passed GitHub Actions verification on 2026-12-27 (63 tests, 375 assertions).
- Phase 7 REST API v1 passed GitHub Actions verification on 2026-12-27 (72 tests, 535 assertions).
- Phase 8 hardening passed GitHub Actions verification on 2026-12-27 (78 tests, 575 assertions; Composer and npm dependency audits clean).
- Exact PHP, Laravel, Node and package versions are selected only after inspecting the actual development environment.

## Change control

Changes to the MVP scope or approved architecture must be recorded in the decisions document and approved before implementation. Keep implementation aligned with this pack. Do not add AI, monetization, social, mobile-app or enterprise-scale capabilities to the MVP without explicit approval.

## Review status

Planning pack review completed on 2026-12-27:
- All nine original planning topics, the development environment guide, admin catalogue guide and this index are present.
- Requirements, architecture, schema, ER relationships, features, roadmap and tests describe the same MVP boundaries.
- The planned schema and ER diagram agree on the four core tables and their relationships.
- Environment-dependent versions and deployment details remain explicitly deferred until environment discovery.
- No application source code or MIDI assets are part of this documentation task.
