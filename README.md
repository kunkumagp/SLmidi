# SLmidi

**A multilingual MIDI music discovery platform for Sinhala, English and Hindi music.**

SLmidi is a new Laravel portfolio MVP: a responsive public music catalogue with controlled private-file downloads, administrator-only catalogue management and a read-only REST API v1. It is a new implementation, not a migration of the former website.

## Project status

- Phases 0–10 are implemented and merged into `dev`; Phase 10 final verification passed GitHub Actions.
- Latest Phase 10 Laravel CI: 78 automated tests passed (575 assertions); Composer validation and audit, npm audit, MySQL migrations/seeders, Vite production build and Laravel route verification passed.
- The Phase 10 environment smoke test also passed against a separate disposable Laravel 12/MySQL 8.4 environment.
- Full verification evidence and remaining owner-environment checks are recorded in [docs/16-final-verification.md](docs/16-final-verification.md).
- CI environment: GitHub-hosted Ubuntu 24.04, PHP 8.3, Composer 2, Node.js 22 and MySQL 8.4.
- Local target: Windows with XAMPP and MySQL/MariaDB. Local Windows/XAMPP setup, manual browser/accessibility checks and a fresh local clone setup have not yet been verified.

## Features

- Sinhala, English and Hindi content-language classification.
- Administrator authentication, protected dashboard and no public registration.
- Hierarchical music genres, searchable multi-category assignment, localized labels, parent/descendant filters, category pages and a curated worldwide dataset.
- Admin and folder-based bulk MIDI import, with shared and per-song category assignments, existing-artist selection and draft-first review.
- Private MIDI uploads with MIDI structure validation, SHA-256 metadata and per-upload rights confirmation.
- Safe file replacement/removal and rate-limited controlled downloads with download event/count tracking.
- Public homepage, searchable and paginated catalogue (song title, artist and description), language/category filters, artist directory, About Us, Contact Us and music detail pages.
- Popular/recent music sections and record-specific SEO metadata.
- Read-only REST API v1 for music listing/detail, active categories and search; bounded pagination and 60 requests/minute per client IP.
- Shared public eligibility rules: only published, rights-confirmed music in active categories with existing safe private files is exposed.
- Baseline security response headers, layered administrator login throttling and Composer/npm dependency audits in CI.

## Technology and verified CI versions

| Component | Version / choice |
|---|---|
| PHP | 8.3 in CI; Composer platform requirement is PHP ^8.2 |
| Laravel | 12 |
| Composer | 2 |
| Node.js | 22 |
| Database in CI | MySQL 8.4 |
| Local database target | MySQL-compatible MariaDB via XAMPP (not locally verified) |
| Views | Laravel Blade |
| Styling/build | Tailwind CSS 4, Vite |
| Automated tests | PHPUnit |
| CI | GitHub Actions on Ubuntu 24.04 |

Dependency versions are locked in `composer.lock` and `package-lock.json`.

## Screenshots and live demo

No screenshots are included yet. Genuine desktop/mobile screenshots must be captured from the application after it has been started and visually checked in a real browser. GitHub Actions CI does not provide evidence of the owner's local browser appearance, so placeholder or fabricated screenshots are intentionally not used.

No public production demo URL has been configured.

## Requirements

For the documented Windows/XAMPP setup:
- Windows 10/11 and XAMPP with Apache and MySQL/MariaDB.
- PHP 8.3 recommended to match CI (the locked Composer project declares PHP ^8.2).
- Composer 2, Node.js 22 with npm, and Git for Windows.
- Required PHP extensions enabled in the CLI PHP configuration: fileinfo, mbstring, openssl, pdo_mysql, tokenizer, xml, curl, dom, intl and zip.

Confirm that the terminal uses the intended XAMPP PHP executable. The actual local versions and MariaDB compatibility must be checked on the target PC.

## Installation — Windows / XAMPP

1. Start MySQL from the XAMPP Control Panel.
2. Create a database named `slmidi` using `utf8mb4` character set and `utf8mb4_unicode_ci` collation in phpMyAdmin.
3. Clone this repository and open PowerShell in the project directory:

   ```powershell
   cd C:\xampp\htdocs
   git clone https://github.com/kunkumagp/SLmidi.git
   cd SLmidi
   ```

4. Install PHP dependencies and create the local environment file:

   ```powershell
   composer install
   Copy-Item .env.example .env
   ```

5. Edit `.env` and set the local database credentials. Keep database name `slmidi`, host `127.0.0.1`, port `3306` and timezone `Asia/Colombo` unless your local setup differs.
6. Generate the application key and create the database tables plus the curated music category taxonomy:

   ```powershell
   php artisan key:generate
   php artisan migrate --seed
   ```

7. Create the first administrator interactively. The password is entered through a hidden prompt and must not be committed or shared:

   ```powershell
   php artisan slmidi:make-admin
   ```

8. Install frontend dependencies and build assets:

   ```powershell
   npm ci
   npm run build
   ```

9. Start the Laravel development server:

   ```powershell
   php artisan serve
   ```

10. Open `http://127.0.0.1:8000`. The administrator login is at `/admin/login`.

For Apache virtual-host use, point `DocumentRoot` to the project's `public` directory only (for example `C:/xampp/htdocs/SLmidi/public`), enable `mod_rewrite`, and never expose the repository root. Detailed Windows/XAMPP guidance and PHP configuration notes are in [docs/10-development-environment.md](docs/10-development-environment.md).

### Private MIDI storage

MIDI uploads are stored on the dedicated private disk under `storage/app/private/midi`. Do not create a public symlink to this directory and do not expose it through Apache. Only upload MIDI files that the administrator owns or is explicitly authorized to redistribute.

Optional environment settings:
- `SLMIDI_MIDI_MAX_KILOBYTES=10240` — 10 MiB default upload limit.
- `SLMIDI_DOWNLOAD_RATE_LIMIT=30` — per-minute download limit per client IP.

## Tests and verification

Run the automated test suite:

```powershell
php artisan test
```

Useful CI-equivalent checks:

```powershell
composer validate --no-check-publish
composer audit --locked
npm ci
npm audit --audit-level=high
npm run build
php artisan route:list --except-vendor
```

The authoritative CI workflow also runs migrations and seeders against a disposable MySQL 8.4 service. Phase 10 evidence:
- [Laravel CI on the Phase 10 PR](https://github.com/kunkumagp/SLmidi/actions/runs/52137697827)
- [Environment smoke test on the Phase 10 PR](https://github.com/kunkumagp/SLmidi/actions/runs/52137697799)
- [Laravel CI after merge to dev](https://github.com/kunkumagp/SLmidi/actions/runs/52137846277)
- [Environment smoke test after merge to dev](https://github.com/kunkumagp/SLmidi/actions/runs/52137846189)

CI results are separate from local Windows/XAMPP verification.

## REST API v1

Base path: `/api/v1`. The API is public and read-only; no API key is required.

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/v1/music` | Browse music with search, filters and pagination |
| GET | `/api/v1/music/{slug}` | Retrieve one public music record |
| GET | `/api/v1/categories` | List active categories |
| GET | `/api/v1/search?q={term}` | Search titles and descriptions |

Pagination defaults to 12 records and is capped at 50. The API is rate-limited to 60 requests per minute per client IP. Private storage paths, original filenames, hashes, file sizes and administrator audit details are not exposed.

See the full [REST API v1 guide](docs/13-rest-api-v1.md) for response examples, validation, errors, filters and privacy behavior.

## Documentation

- [Requirements](docs/01-requirements.md)
- [Architecture](docs/02-architecture.md)
- [Database design](docs/03-database-design.md) and [ER diagram](docs/04-database-er-diagram.md)
- [Feature breakdown](docs/05-feature-breakdown.md)
- [Development roadmap](docs/06-development-roadmap.md)
- [Testing plan](docs/07-testing-plan.md)
- [Development environment](docs/10-development-environment.md)
- [Administrator catalogue guide](docs/11-admin-catalogue-guide.md)
- [Public website guide](docs/12-public-website-guide.md)
- [REST API v1](docs/13-rest-api-v1.md)
- [Music category taxonomy, sources, licensing, migration and rollback](docs/music-category-taxonomy.md)
- [Phase 8 security hardening review](docs/14-hardening-review.md)
- [Phase 9 portfolio packaging review](docs/15-portfolio-packaging.md)
- [Phase 10 final verification](docs/16-final-verification.md)

## Scope and known limitations

This is a portfolio MVP, not a production-scale commercial music service. It intentionally excludes AI features, payments/subscriptions, social networking, mobile apps, music production tools, cloud storage, microservices and enterprise-scale infrastructure.

- Public API is read-only; there are no API write endpoints, API keys, OAuth or SDK.
- Public catalogue search uses MySQL/MariaDB title, artist and description `LIKE` queries.
- Catalogue pagination is database-bounded; private-file existence is checked for the requested page. A manually removed file can temporarily make a page shorter until its stale record is repaired.
- No external penetration test, load test or production-host review has been performed.
- HSTS and Content Security Policy remain deferred until HTTPS and deployed asset behavior can be verified.
- Windows/XAMPP installation, MariaDB compatibility, manual desktop/mobile browser review, keyboard-only and screen-reader checks remain unverified.
- No production host or live demo has been configured.
- Screenshots are pending genuine browser capture; none are fabricated or represented as verified.

## Content, licensing and security

Only MIDI files owned by the project or explicitly licensed/authorized for redistribution may be uploaded. The repository includes a curated genre taxonomy; no copyrighted MIDI sample files are bundled.

Never commit `.env`, credentials, administrator passwords, local database dumps, private uploads or production secrets. Review [docs/14-hardening-review.md](docs/14-hardening-review.md), [docs/15-portfolio-packaging.md](docs/15-portfolio-packaging.md) and [docs/16-final-verification.md](docs/16-final-verification.md) before presenting or deploying the project.

## License and attribution

No project-level open-source license has been declared. The Composer project metadata intentionally does not assign a license. Third-party framework and package licenses remain governed by their respective upstream projects and package metadata. Obtain an explicit project license decision before redistributing this repository under an open-source license.
