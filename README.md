# SLmidi

**A multilingual MIDI music discovery platform** for Sinhala, English and Hindi music.

SLmidi is a new Laravel portfolio project. It is being developed as a functional MVP with a responsive public music catalogue, controlled downloads, an administration area and a read-only REST API v1.

## Current status

- Phase 3 administrator authentication passed GitHub Actions verification.
- Phase 4 category/music administration passed GitHub Actions verification: 33 automated tests (125 assertions).
- Phase 5 private MIDI upload, rights confirmation and controlled downloads passed GitHub Actions verification: 50 automated tests (271 assertions).
- Phase 6 public website passed GitHub Actions verification: 63 automated tests (375 assertions), Composer validation, MySQL migrations/seeders, Vite production build and Laravel route verification.
- Phase 7 read-only REST API v1 passed GitHub Actions verification: 72 automated tests (535 assertions), Composer validation, MySQL 8.4 migrations/seeders, Vite production build and route verification.
- Phase 8 security hardening and quality review passed GitHub Actions verification: 78 automated tests (575 assertions), Composer audit, npm audit, MySQL 8.4 migrations/seeders, Vite production build and Laravel route verification.
- PHP 8.3 / Composer 2 / Node.js 22 are used by GitHub Actions.
- Local development target: Windows with XAMPP and MySQL/MariaDB.
- GitHub Actions runs on Ubuntu; this is a separate CI environment.
- Windows/XAMPP setup and manual browser checks on the owner's PC remain untested and deferred.

## Implemented features

- Sinhala, English and Hindi content-language classification.
- Administrator authentication with protected dashboard, layered login rate limits and no public registration.
- Baseline security response headers and automated PHP/JavaScript dependency audits.
- Category and music CRUD, draft/published workflow and unique slugs.
- Private MIDI upload validation, SHA-256 metadata, per-upload rights confirmation and safe replacement/removal.
- Rate-limited controlled MIDI downloads and download event/count tracking.
- Public homepage, searchable/paginated catalogue, language/category filters and music detail pages.
- Popular/recent music sections and record-specific SEO metadata.
- Read-only REST API v1 for music listing/detail, active categories, search, filters, bounded pagination and consistent JSON errors (60 requests/minute per IP).
- Public pages and downloads expose only published, rights-confirmed music in active categories with existing private MIDI files.

## Technology

- PHP 8.3+
- Laravel 12
- MySQL / compatible MariaDB
- Blade templates
- Tailwind CSS 4 and Vite
- PHPUnit
- GitHub Actions

## Local setup

See docs/10-development-environment.md for Windows/XAMPP setup instructions. After running migrations, create the first administrator with the artisan command php artisan slmidi:make-admin; its password is entered through a hidden prompt.

Quick start after installing prerequisites:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

Create the slmidi MySQL database first and configure credentials in .env. Optional settings: SLMIDI_MIDI_MAX_KILOBYTES=10240 (10 MiB) and SLMIDI_DOWNLOAD_RATE_LIMIT=30 per minute per client IP.

## Documentation

Requirements, architecture, database design, roadmap, testing, environment, REST API and security hardening notes are in docs/README.md.

## Scope exclusions

The initial portfolio MVP does not include AI features, subscriptions/payments, social networking, mobile apps, music production tools, cloud storage, microservices or commercial-scale infrastructure.

## Project status disclaimer

This repository is an active portfolio project. Windows/XAMPP and manual visual checks are not claimed as complete until performed in that environment. Only MIDI files owned by the project or explicitly licensed/authorized for redistribution may be uploaded.
