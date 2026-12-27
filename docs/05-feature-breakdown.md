# 5. Feature Breakdown

## 5.1 Public experience

### Homepage
- Brand/header and navigation.
- Language and category navigation.
- Recent published music.
- Popular published music.
- Responsive layout and footer.
- Empty states when no content exists.

**Acceptance:** homepage renders on mobile and desktop; every displayed item links to its public detail page; only published entries appear.

### Catalogue listing
- Paginated list of published music.
- Search query.
- Language filter (si/en/hi).
- Active category filter.
- Clear filters and preserve filter state across pagination.

**Acceptance:** invalid filters are rejected or safely ignored; drafts never appear; pagination is bounded.

### Music detail
- Title, description, language and category.
- Download action only when the file is available.
- SEO title and description.
- Safe not-found behavior.

**Acceptance:** unpublished entries return 404 to visitors; missing files do not expose paths or stack traces.

### Download
- Controlled route based on a stable identifier.
- Verify publication state and private file existence.
- Stream/download with safe filename.
- Record event and maintain count consistently.

**Acceptance:** direct storage URLs are not exposed; unauthorized/unpublished/missing files cannot be downloaded; successful response attempts are tracked with documented semantics.

## 5.2 Admin area

### Authentication and dashboard
- Admin login/logout.
- Protected dashboard.
- Summary counts and recent download activity.
- No public sign-up.

**Acceptance:** guests cannot access any admin endpoint; authenticated non-admin roles, if introduced, cannot perform admin actions.

### Category management
- List, create, edit and delete categories.
- Localized names and active/sort-order fields.
- Server-generated slug and uniqueness.
- Prevent unsafe deletion when music is assigned.

**Acceptance:** validation errors are shown clearly; category deletion never silently removes assigned music.

### Music management
- List/search/filter admin entries.
- Create, edit and delete title, language, description, category and publication status; generate unique slugs server-side.
- Draft/published workflow; publishing requires a verified private MIDI file and the Phase 5 rights-confirmation flow.
- File availability indicator.
- Safe deletion.

**Acceptance:** duplicate slugs are rejected; invalid language/status values are rejected; public visibility changes immediately after publish/unpublish.

### MIDI file management
- Upload, replace and remove file.
- Validate .mid/.midi extension, Standard MIDI File header and declared track chunks, and configurable size; do not trust client MIME metadata.
- Require an explicit per-upload redistribution-rights confirmation and audit timestamp/admin.
- Store in private disk using generated path.
- Store sanitized display filename, size, SHA-256 and rights-confirmation audit.
- Safe cleanup on failed replacement/deletion; unpublish before removing a file.
- Provide a rate-limited controlled download route for published, rights-confirmed files; update download events and counters atomically.

**Acceptance:** malformed, spoofed or oversized files are rejected; files are never publicly addressable; publishing requires a valid private file and current rights confirmation; storage failures retain the old file or log an orphan for maintenance.

### Statistics
- Overall download count.
- Recent download events.
- Most downloaded published entries.
- Optional date filter if straightforward.

**Acceptance:** values reconcile with download events; no unnecessary visitor personal data is collected.

## 5.3 REST API v1

| Method | Endpoint | Purpose |
|---|---|---|
| GET | /api/v1/music | Paginated published catalogue |
| GET | /api/v1/music/{slug} | Published item detail |
| GET | /api/v1/categories | Active public categories |
| GET | /api/v1/search?q=... | Search published entries |

Query filters for catalogue: `q`, `language`, `category`, `page`, `per_page`. Validate and cap `per_page`.

**Acceptance:** stable resource schema, consistent error envelope, no draft/private fields, no write methods and automated feature tests.

## 5.4 Shared quality features

- Responsive Blade layouts and reusable components.
- Localization-ready interface strings.
- SEO metadata and readable slugs.
- Validation and authorization.
- Logging and safe error pages.
- Database indexes and eager loading.
- Automated tests and documented setup.

## 5.5 Explicitly not included

AI features, payments, subscriptions, social/community functionality, public accounts, mobile applications, audio/MIDI editing or production, third-party search infrastructure and enterprise-scale services.
