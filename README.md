# SLmidi

**A multilingual MIDI music discovery platform** for Sinhala, English and Hindi music.

SLmidi is a new Laravel portfolio project. It is being developed as a functional MVP with a public music catalogue, controlled downloads, an administration area and a read-only REST API.

## Current status

- Laravel 12 foundation and Phase 3 administrator authentication have been verified by GitHub Actions.
- Phase 4 category/music administration passed GitHub Actions verification: 33 automated tests (125 assertions), Composer validation, MySQL migrations/seeders, Vite production build and Laravel route verification.
- Phase 5 private MIDI upload, rights confirmation and controlled downloads passed GitHub Actions verification: 50 automated tests (271 assertions), Composer validation, MySQL migrations/seeders, Vite production build and Laravel route verification.
- PHP 8.3 / Composer 2 / Node.js 22 are used by GitHub Actions.
- Local development target: Windows with XAMPP and MySQL/MariaDB.
- GitHub Actions runs on Ubuntu; this is a separate CI environment.
- Windows/XAMPP setup on the owner's PC remains untested; local verification is deferred.

## Planned MVP features

- Sinhala, English and Hindi music catalogue.
- Search, language/category browsing and music detail pages.
- Private MIDI storage and controlled downloads.
- Admin authentication with role-protected dashboard and no public registration.
- Administrator category and music CRUD, language/status management, unique slugs and protected draft workflow (Phase 4 verified).
- Private MIDI upload validation, rights audit, safe replacement/removal, controlled downloads and download tracking (Phase 5 verified).
- Basic download statistics.
- Read-only REST API v1.

Only MIDI files owned by the project or explicitly licensed/authorized for redistribution may be uploaded. No copyrighted sample music is included.

## Technology

- PHP 8.3+
- Laravel 12
- MySQL / compatible MariaDB
- Blade templates
- Tailwind CSS 4 and Vite
- PHPUnit
- GitHub Actions

## Local setup

See docs/10-development-environment.md for Windows/XAMPP setup instructions. After running migrations, create the first administrator with `php artisan slmidi:make-admin`; its password is entered through a hidden prompt.

Quick start after installing the prerequisites:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

Create the slmidi MySQL database first and configure the database credentials in .env. Optional settings: SLMIDI_MIDI_MAX_KILOBYTES=10240 (10 MiB) and SLMIDI_DOWNLOAD_RATE_LIMIT=30 per minute per client IP.

## Documentation

Project requirements, architecture, database design, roadmap, testing and development environment notes are in the docs directory (docs/README.md).

## Scope exclusions

The initial portfolio MVP does not include AI features, subscriptions/payments, social networking, mobile apps, music production tools, cloud storage, microservices or commercial-scale infrastructure.

## Project status disclaimer

This repository is an active portfolio project. Features are described as planned until they are implemented and verified. No performance claims or production-readiness claims are made.
