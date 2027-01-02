# 3. Database Design

## 3.1 Principles

- MySQL with InnoDB and utf8mb4.
- Laravel migrations are the schema source of truth.
- Use foreign keys, explicit nullability and indexes.
- Store only data required for the MVP.
- All timestamps use the application's configured timezone strategy; store consistently and display in the configured site timezone.
- Use soft deletes only if a demonstrated recovery/audit requirement justifies them; the initial design uses ordinary deletion with safe relationship rules.

## 3.2 Tables

### users

Laravel authentication table for administrator accounts.

| Column | Type / rule | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | Laravel default |
| name | VARCHAR(255) | Admin display name |
| email | VARCHAR(255), unique | Login identifier |
| email_verified_at | TIMESTAMP nullable | Retain if auth scaffolding expects it |
| password | VARCHAR(255) | Secure hash only |
| role | VARCHAR(30), default 'user' | New accounts are non-privileged; admin role is assigned only by trusted provisioning code |
| remember_token | VARCHAR(100) nullable | Laravel session remember support |
| created_at, updated_at | TIMESTAMP nullable | Laravel timestamps |

No public registration. The `role` attribute is not mass assignable; the interactive first-admin command uses an explicit trusted assignment. If the selected authentication starter kit has additional standard columns, include only what is required and document it.

### categories

| Column | Type / rule | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| parent_id | BIGINT UNSIGNED nullable FK | Self-reference; restrict delete; null means top level |
| is_seeded | BOOLEAN default false | Marks taxonomy rows that remain managed by the category seeder; admin edits clear it |
| name | VARCHAR(150) | Default/display name |
| slug | VARCHAR(180), unique | URL-safe identifier |
| name_si | VARCHAR(150) nullable | Sinhala label |
| name_en | VARCHAR(150) nullable | English label |
| name_hi | VARCHAR(150) nullable | Hindi label |
| description | TEXT nullable | Optional admin description |
| is_active | BOOLEAN default true | Inactive categories hidden from public filters |
| sort_order | UNSIGNED SMALLINT default 0 | Stable display ordering |
| created_at, updated_at | TIMESTAMP nullable | |

A category may have many music entries. Deleting a category with assigned music should be blocked or require reassignment; do not silently cascade-delete music.

`category_music(category_id, music_id)` has a composite primary key, foreign keys to both records, a reverse lookup index, and timestamps. `categories.parent_id` is restrictive and indexed with sort order. The hierarchical-category migration removes `music.category_id` after preserving its assignments in the pivot.

### music

| Column | Type / rule | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| title | VARCHAR(200) | Required display title |
| artist | VARCHAR(150) nullable | Optional artist attribution used by public search and artist directory |
| slug | VARCHAR(220), unique | Stable public URL identifier |
| language | CHAR(2) | Allowed values: si, en, hi |
| description | TEXT nullable | Optional public description |
| status | VARCHAR(20), default 'draft' | Allowed values: draft, active, published |
| midi_disk | VARCHAR(50) default 'private' | Logical Laravel disk name |
| midi_path | VARCHAR(500) nullable | Generated relative path on private disk |
| original_filename | VARCHAR(255) nullable | Sanitized display-only source name |
| midi_size_bytes | BIGINT UNSIGNED nullable | Validated size |
| midi_sha256 | CHAR(64) nullable | SHA-256 integrity fingerprint |
| rights_confirmed_at | TIMESTAMP nullable | Timestamp of explicit redistribution-rights confirmation for the current file |
| rights_confirmed_by | BIGINT UNSIGNED nullable FK | Admin user who confirmed rights; null on user deletion |
| download_count | BIGINT UNSIGNED default 0 | Cached aggregate, reconciled from events |
| published_at | TIMESTAMP nullable | Publication timestamp |
| created_at, updated_at | TIMESTAMP nullable | |

Rules:
- `language` is restricted to `si`, `en`, `hi` at validation and preferably a database check constraint where supported.
- `status` is restricted to `draft`, `active`, `published`.
- Active records expose catalogue metadata publicly without offering a MIDI download.
- Published records require a valid MIDI file on the private disk and rights_confirmed_at plus rights_confirmed_by identifying the current upload's explicit rights confirmation.
- Every file replacement requires a new rights confirmation. Removing a file clears its rights audit and requires the record to be a draft first.
- Storage paths, original filenames, file metadata, rights audit fields, download counters and publication timestamps are assigned only by trusted application code and are excluded from mass assignment.
- `midi_path` is a generated relative path on the dedicated private disk rooted outside the public web directory; it is never a public URL.
- Deleting a music record must safely remove its private file and associated download events according to the chosen retention rule; perform storage cleanup carefully around DB transactions.

### download_events

| Column | Type / rule | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| music_id | BIGINT UNSIGNED FK | References music.id |
| downloaded_at | TIMESTAMP | Event timestamp |
| created_at | TIMESTAMP nullable | |
| updated_at | TIMESTAMP nullable | |

Do not store IP addresses, full user-agent strings or personal identifiers. The public download route is rate-limited by client IP using the framework limiter; the IP is not written to the database. If abuse prevention later requires such data, obtain approval, define retention and privacy rules, and minimize collection.

## 3.3 Relationships

- Category has one optional parent and many child Categories.
- Category and Music are many-to-many through `category_music`.
- Music belongs to zero or more Categories.
- Music has many DownloadEvents.
- DownloadEvent belongs to one Music.
- Users authenticate to the admin area; `rights_confirmed_by` optionally links a music record to the administrator who confirmed its current file's redistribution rights. No public member relationship is needed.

## 3.4 Indexes

Recommended:
- `categories.slug` unique.
- `categories(is_active, sort_order)`.
- `music.slug` unique.
- `music(artist)` for artist directory and artist-name search.
- `music(language, status, published_at)` for language-filtered public listing.
- `categories(parent_id, sort_order)` for child navigation.
- `category_music(category_id, music_id)` and `category_music(music_id, category_id)` for category filters and song detail links.
- `music(status, published_at)` for recent published content.
- `music(status, download_count)` for popular content.
- `download_events(music_id, downloaded_at)` for per-item statistics.
- `download_events(downloaded_at)` for date-based reporting.

MySQL full-text indexing is not required initially. Search can use bounded, validated `LIKE` conditions on title, artist and description. Reassess only if catalogue size or measured performance requires it.

## 3.5 Integrity and deletion

- Use foreign keys with restrictive behavior for category deletion; block deletion while the category has children or assigned music.
- For download events, choose cascade deletion with music only if event history is not required after content deletion; otherwise prevent deletion or retain an anonymized tombstone. MVP recommendation: cascade events when a music entry is permanently deleted, and document that deletion removes its statistics.
- Update `download_count` atomically with event creation in one database transaction. A recorded event means the application accepted/prepared the response, not that the client received every byte.
- Keep file operations outside assumptions of database atomicity. Handle orphan files and failed DB updates explicitly.

## 3.6 Seed and test data

- Seed the curated category taxonomy. Do not seed MIDI files or copyrighted music assets.
- Do not include copyrighted MIDI files or content whose redistribution rights are unknown.
- Automated upload tests should generate synthetic tiny MIDI fixtures in test setup, not commit commercial or copyrighted tracks.
- Do not include production credentials in seeders or repository files.
