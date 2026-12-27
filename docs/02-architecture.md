# 2. Architecture

## 2.1 Architectural style

Use a conventional **modular Laravel monolith**. The application is one deployable Laravel codebase with clear public, admin and API boundaries. Avoid microservices and unnecessary abstractions.

The selected Laravel version must be a stable release compatible with the PHP version and available environment discovered during the environment-inspection phase. Blade renders server-side pages; Tailwind CSS provides styling. MySQL is the relational database.

## 2.2 Logical components

- **Public web:** homepage, catalogue, category/language filtering, search, detail pages and controlled downloads.
- **Admin web:** session authentication, dashboard, category management, music management, file operations and statistics.
- **API v1:** read-only JSON resources for published catalogue data.
- **Domain/data layer:** Eloquent models, relationships, query scopes and database constraints.
- **Validation/authorization:** Form Request classes, policies or gates, and middleware.
- **MIDI file service:** validates uploads, writes to private storage, replaces/deletes files safely, and resolves download responses.
- **Download tracking:** records successful download activity without storing unnecessary personal data.

## 2.3 Request flows

### Public catalogue
1. Browser requests a public route.
2. Controller validates query parameters and calls Eloquent query scopes or a focused query service.
3. Query returns only published records, eager-loading required category data.
4. Blade view renders a paginated result.
5. Search/filter parameters are preserved in pagination links.

### Admin upload
1. Authenticated administrator submits a multipart form.
2. Middleware and policy verify access.
3. Form Request validates metadata, .mid/.midi extension, Standard MIDI File header/track chunk structure and configured size; client MIME metadata is not trusted.
4. MIDI service writes the file to the private disk using a generated storage name.
5. Database metadata is updated transactionally where possible.
6. On replacement, the old file is removed only after the new file has been stored and the database update succeeds; failure paths clean up orphaned new files.
7. Activity is reported to the administrator without exposing physical paths.

### Controlled download
1. Visitor requests a route using a stable music identifier/slug.
2. Controller resolves the record and checks it is published and has an explicit rights-confirmation audit.
3. Download service verifies the stored file exists and is within the configured private disk.
4. The application returns a download response with a safe generated filename.
5. A download event and counter increment are committed atomically when the server accepts and prepares the download response. This does not prove that the remote client received every byte.
6. Missing files return a safe 404/availability message and create an operational log entry.

### API
1. Request enters the `/api/v1` route group.
2. Controller validates query parameters and calls the same published catalogue query logic as the public web layer.
3. API Resource classes serialize stable fields.
4. A consistent JSON envelope is returned with appropriate HTTP status codes.
5. API routes never expose drafts, private paths or direct storage URLs.

## 2.4 Data model overview

Core tables:
- `users`: administrator accounts, with a role/authorization mechanism appropriate to the single-admin-role MVP.
- `categories`: multilingual catalogue grouping metadata (category label fields may be localized).
- `music`: catalogue entries, language code, optional category, publication state and private MIDI file metadata.
- `download_events`: one record per accepted download response, linked to music.

Use Laravel's standard migrations and Eloquent relationships. The detailed schema and indexes are in [Database design](03-database-design.md).

## 2.5 Storage design

- Use a Laravel **private local filesystem disk** for MIDI files.
- Configure the root outside the public web directory.
- Store a generated relative storage path in the database, never a client-provided absolute path.
- Do not create symbolic links for the MIDI private disk.
- Restrict allowed file types and sizes through environment/config values (SLMIDI_MIDI_MAX_KILOBYTES).
- Use a dedicated private disk rooted at storage/app/private/midi; no public symlink or static URL is created.
- Public downloads are limited to 30 requests per minute per client IP by default; IP addresses are not stored in the download-event table.
- Require per-upload rights confirmation and record the confirmation timestamp and admin account.
- Validate the Standard MIDI File header and declared track chunks; do not trust browser-supplied MIME metadata.
- Keep original display filename separately only if required; sanitize it and never use it as a filesystem path.
- Backups and retention are operational concerns; no external storage provider is required for the MVP.

## 2.6 Authentication and authorization

- Use Laravel's supported authentication approach compatible with the selected framework version.
- Only accounts explicitly assigned the `admin` role can sign in; new accounts default to the non-privileged `user` role. No public registration route exists.
- The first administrator is created through the interactive `php artisan slmidi:make-admin` command. The password is entered through a hidden prompt, must be at least 12 characters, and is never supplied as a command-line option.
- Login attempts are limited to five per minute per normalized email and client IP. Session IDs are regenerated after login; logout invalidates the session and rotates the CSRF token.
- Protect every admin route with authentication middleware and explicit admin authorization checks.
- Category and music create/update endpoints use Form Requests; catalogue slugs are generated server-side and made unique.
- The `users.role` attribute is not mass assignable. Only trusted provisioning code (the interactive first-admin command) may assign the `admin` role.
- Use policies/gates for destructive or sensitive operations.
- Validate and throttle login attempts using framework facilities.
- Passwords are stored using Laravel's secure hashing.
- Music storage paths, original filenames, file hashes/sizes, rights audit fields, publication timestamps and download counters are not mass assignable; trusted application services/controllers own those values.
- Do not commit seeded real credentials. Development admin creation must be documented as a local setup step or use a clearly marked non-production development seeder with a forced password change.

## 2.7 Search and performance

- Use MySQL indexes and bounded `LIKE` queries for the small/medium MVP catalogue.
- Paginate public listings; cap API page sizes.
- Eager-load categories and avoid N+1 queries.
- Add indexes for language/status/date, category/status/date and download statistics.
- Do not introduce an external search engine in the MVP.
- Cache only after measurement demonstrates a need; ensure admin edits invalidate relevant cached content if caching is later added.

## 2.8 API conventions

- Prefix: `/api/v1`.
- Read-only GET operations only.
- Use Laravel API Resource classes.
- Success envelope: `data` plus `meta` for pagination where relevant.
- Error envelope: `error` containing a stable machine-readable `code` and safe human-readable `message`.
- Use standard HTTP codes: 200, 404, 422 and 500 as appropriate.
- Do not expose stack traces, SQL details, private file paths or unpublished data.

## 2.9 Configuration and deployment assumptions

- Environment-specific settings belong in `.env`; commit only `.env.example`.
- Database, app URL, app key, locale, timezone, private storage, MIDI upload size and download rate limits are configurable.
- Local development is the first deployment target.
- Hosting/provider, production web server, domain, TLS, backup automation and monitoring are not selected in this planning task.
- Confirm PHP extensions, Composer, Node/npm (if required by the selected asset workflow), database availability and filesystem permissions before selecting exact dependency versions.

## 2.10 Observability and error handling

- Use Laravel logging for upload failures, missing files and unexpected errors.
- Show generic errors to visitors; retain technical context in protected logs.
- Never log passwords, secrets or unnecessary personal data.
- Provide a custom not-found response for unavailable public music.
