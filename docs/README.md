# SLmidi Project Documentation

This directory contains the approved planning baseline, implementation guides and phase review records for the new SLmidi portfolio MVP.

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
15. [Portfolio packaging review](15-portfolio-packaging.md) — Phase 9 README, content/screenshot review, portfolio claims and deferred verification.
16. [Final verification](16-final-verification.md) — Phase 10 project metadata, workflow, repository and delivery-readiness checks.

## Project baseline

- Project: **SLmidi**, a new implementation; it is not a migration of the former website.
- Purpose: a functional, demonstrable portfolio project for CV and GitHub.
- Stack: PHP/Laravel, MySQL-compatible database, Blade and Tailwind CSS.
- Public content languages: Sinhala, English and Hindi.
- Phase 10 passed GitHub Actions: 78 tests (575 assertions), Composer audit clean and npm audit with zero vulnerabilities; both Laravel CI and environment smoke test passed on the merged `dev` commit.
- CI uses Ubuntu 24.04, PHP 8.3, Composer 2, Node.js 22 and MySQL 8.4.
- Local Windows/XAMPP setup and manual browser/accessibility checks remain unverified.

## Change control

Changes to the MVP scope or approved architecture must be recorded in the decisions document and approved before implementation. Keep implementation aligned with this pack. Do not add AI, monetization, social, mobile-app or enterprise-scale capabilities to the MVP without explicit approval.

## Verification language

Distinguish GitHub Actions results from local Windows/XAMPP and browser results. Do not claim screenshots, production deployment, external penetration testing, load testing or local setup unless those activities have actually been performed and recorded.
