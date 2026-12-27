# 7. Testing Plan

## 7.1 Approach

Use the Laravel-compatible test framework selected during environment discovery (PHPUnit or Pest). Prefer automated feature tests for observable behavior, unit tests for focused domain/service logic, and a small manual browser checklist for layout and real file behavior.

Tests must use an isolated test database and temporary test storage. Never run destructive tests against production data.

## 7.2 Test layers

### Unit tests
- Language and status validation rules.
- Safe download filename generation.
- MIDI file validation decisions.
- Download counter/event consistency logic.
- Service behavior for missing files and storage failures.

### Feature tests — public website
- Homepage shows only published entries.
- Catalogue pagination and filters work.
- Search returns matching published entries.
- Language and category filters compose correctly.
- Draft detail pages return 404.
- Invalid slug returns 404.
- Missing MIDI file produces safe unavailable response.
- SEO metadata uses expected record values.

### Feature tests — admin
- Guest cannot view dashboard or CRUD endpoints.
- Admin can authenticate and access authorized pages.
- Non-admin accounts cannot authenticate to or access the admin area.
- Login attempts are rate limited by normalized email and client IP.
- Session ID changes after login; logout invalidates the session and rotates the CSRF token.
- First-admin Artisan command creates an explicitly privileged account without exposing its password.
- New accounts default to a non-privileged role; mass assignment cannot promote a user to admin.
- No public registration route exists.
- Category CRUD validates required fields, localized labels, active state and sort order; generated slugs remain unique.
- Assigned category cannot be deleted without reassignment.
- Music CRUD validates language, status and category; generated slugs remain unique and update safely.
- Publishing is rejected until a verified private MIDI file is present; public-disk paths are never accepted.
- Music file paths, storage metadata and download counters cannot be set through mass assignment.
- Non-admin access is denied if additional roles are introduced.

### File and download tests
- Accept valid synthetic MIDI fixture within size limit; validate header format, track count and chunk boundaries.
- Reject invalid extension, spoofed .mid content, malformed header/track chunks and oversized upload; never rely on client MIME metadata.
- Confirm uploaded file is stored on dedicated private test disk with generated path, size and SHA-256 metadata.
- Confirm generated path is not exposed in page/API responses.
- Require explicit rights confirmation for each upload/replacement and record the admin/timestamp.
- Replace file safely; old file cleanup occurs only after successful DB commit; verify previous file remains when validation/storage/DB update fails.
- Remove a file only after unpublishing; clear rights audit. Delete a record and cascade events while cleaning its private file.
- Download route rejects drafts, missing files, unsafe paths and missing rights confirmation; enforce rate limit.
- Download response uses safe filename.
- Download event/count update is atomic and consistent with documented response lifecycle; no IP/user-agent is stored.
- Reject path traversal and crafted storage paths.

### API tests
- GET catalogue returns paginated JSON envelope.
- GET detail returns published item only.
- GET categories returns active categories.
- GET search validates query and returns published entries.
- Invalid language/page/per_page values return predictable validation errors.
- Page size is capped.
- API never serializes private paths, unpublished records or internal admin fields.
- Unsupported write methods are not implemented.

### Database tests
- Foreign keys enforce category/music/event relationships.
- Unique slug constraints work.
- Indexes are present in migrations.
- Deletion behavior matches the documented retention decision.

## 7.3 Security checks

- Authentication and authorization bypass attempts.
- CSRF protection on state-changing web forms.
- Mass-assignment protection.
- XSS-safe rendering of user-entered metadata.
- SQL injection resistance through Eloquent/query bindings.
- Upload content and size validation.
- Path traversal and unsafe filename handling.
- Private storage inaccessible through public web root.
- Error pages do not disclose stack traces, SQL, secrets or filesystem paths.
- Login throttling and secure password hashing.

## 7.4 Manual verification checklist

- [ ] Homepage and navigation at mobile and desktop widths.
- [ ] Sinhala, English and Hindi interface text renders correctly.
- [ ] Search, filters and pagination work together.
- [ ] Draft and published workflow behaves correctly.
- [ ] Admin upload, replace and delete flows.
- [ ] Downloaded file opens as a valid MIDI file in an appropriate player/tool.
- [ ] Missing file behavior is understandable and safe.
- [ ] API responses can be inspected with a REST client.
- [ ] README setup instructions work from a fresh clone.

## 7.5 Completion criteria

- All required automated tests pass.
- Critical security tests pass.
- No known critical/high severity defect remains.
- Manual checklist is completed for the supported environment.
- Test results and any known limitations are recorded in project documentation.
