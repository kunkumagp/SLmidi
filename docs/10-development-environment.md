# Development environment

## Local development — Windows with XAMPP

The owner's local development computer uses Windows and XAMPP. Local setup has not yet been run or verified on that computer; the instructions below are the intended setup path and must not be described as a successful local test.

### Requirements

- Windows 10/11.
- XAMPP with Apache and MySQL/MariaDB.
- PHP 8.3 or another version supported by the locked Laravel 12 dependencies.
- Composer 2.
- Node.js 22 and npm.
- Git for Windows.

Enable required PHP extensions in the active XAMPP php.ini, especially fileinfo, mbstring, openssl, pdo_mysql, tokenizer, xml, curl, dom, intl and zip. Confirm that the PHP executable used by the terminal is the intended XAMPP PHP installation.

### First-time setup

1. Start MySQL in the XAMPP Control Panel. Apache is only required when using the Apache virtual-host route; Laravel's development server can be used for a simple local start.
2. Create a database named slmidi with utf8mb4 character set and utf8mb4_unicode_ci collation in phpMyAdmin.
3. Clone the repository into a development folder, for example C:\\xampp\\htdocs\\SLmidi.
4. Open Command Prompt or PowerShell in the project folder.
5. Run composer install.
6. Copy .env.example to .env; keep DB_CONNECTION=mysql, DB_HOST=127.0.0.1, DB_PORT=3306, DB_DATABASE=slmidi, and set the XAMPP MySQL username/password if they differ from the local defaults.
7. Run php artisan key:generate.
8. Run php artisan migrate --seed.
9. Run `php artisan slmidi:make-admin` and follow the hidden prompts to create the first administrator. Use a unique password of at least 12 characters; the command does not accept passwords as command-line arguments. Do not share or commit the password.
10. Run npm ci and npm run build.
11. For a simple local start, run php artisan serve and open http://127.0.0.1:8000.

Open `/admin/login` to sign in. New accounts default to a non-privileged role; never change the role to `admin` unless the account is an authorized administrator.

### Using Apache

The web server document root must point to the Laravel public directory, never the repository root. Configure an Apache virtual host whose DocumentRoot is C:/xampp/htdocs/SLmidi/public, enable mod_rewrite, and grant access to that directory. Set APP_URL to the matching local virtual-host URL. Do not expose .env, vendor, storage, or other project-root files through Apache.

### Notes

- The XAMPP package's MySQL-compatible server may report itself as MariaDB. Laravel's mysql connection is intended for compatible MySQL/MariaDB versions; confirm the actual installed version locally before deployment.
- Keep MIDI uploads on the dedicated Laravel private disk rooted at storage/app/private/midi. Do not run storage:link for private MIDI content.
- Ensure PHP's upload_max_filesize is at least the configured MIDI maximum and post_max_size is slightly larger; otherwise PHP may reject a request before Laravel validation runs.
- Optional environment settings: SLMIDI_MIDI_MAX_KILOBYTES=10240 (10 MiB default) and SLMIDI_DOWNLOAD_RATE_LIMIT=30 (per-minute per-client-IP default).
- Never commit .env, local database dumps, passwords, or uploaded music.
- If Composer reports a missing PHP extension, enable it in the PHP configuration used by the CLI, restart the terminal, and rerun composer check-platform-reqs.

## GitHub Actions environment

CI runs on GitHub-hosted Ubuntu 24.04 runners, independently of the owner's Windows computer. It uses PHP 8.3, Composer 2, Node.js 22 and a disposable MySQL 8.4 service. The Laravel CI workflow installs the committed dependency locks, runs the actual repository migrations and seeders against MySQL, runs the automated test suite, builds frontend assets and checks registered routes. CI credentials are disposable and are not production credentials.

## Verification status

- Laravel 12 application skeleton and Composer/npm lockfiles were generated in GitHub Actions.
- The bootstrap workflow completed successfully.
- The Windows/XAMPP setup steps have not been executed on the owner's PC.
- Phase 2 CI completed successfully: Composer validation, MySQL 8.4 migrations/seeders, 7 tests (20 assertions), Vite production build and route verification passed.
- Phase 3 CI completed successfully: Composer validation, MySQL 8.4 migrations/seeders, 16 tests (64 assertions), Vite production build and route verification passed.
- Phase 5 CI completed successfully: Composer validation, MySQL 8.4 migrations/seeders, 50 tests (271 assertions), Vite production build and Laravel route verification passed.
- The separate pull-request CI run also completed successfully.
- Local Windows/XAMPP execution remains unverified and is intentionally deferred until the owner runs the project locally.
