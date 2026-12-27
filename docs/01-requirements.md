# 1. Requirements

## 1.1 Purpose

Build a completely new SLmidi website as a professional, functional Laravel portfolio project. The concept is a multilingual music catalogue with controlled MIDI downloads. The former SLmidi site may inspire the product concept only; its code, database, files and infrastructure are not the foundation of this project.

The immediate success criterion is a well-engineered MVP that can be demonstrated and accurately described in a CV and public GitHub repository. It is not intended to be a complete commercial platform.

## 1.2 Goals

- Present a responsive, accessible public music catalogue.
- Organize music content by language: Sinhala (`si`), English (`en`) and Hindi (`hi`).
- Allow visitors to browse, search, filter and view published music entries.
- Serve authorized MIDI files through a controlled download endpoint.
- Provide a protected admin area for managing categories, music metadata and MIDI files.
- Record successful download events and expose useful popular/recent content sections.
- Provide a documented, read-only versioned REST API.
- Demonstrate sound Laravel practices, security, database design and automated testing.

## 1.3 Users and permissions

### Visitor
- Can view public pages and published music.
- Can search and filter the public catalogue.
- Can request a MIDI download for a published item that has an available authorized file.
- Can access read-only public API endpoints.
- Cannot access administration, drafts, private file paths or write API operations.

### Administrator
- Signs in through the admin authentication flow.
- Can create, view, update and delete categories and music entries, subject to safe deletion rules.
- Can upload and replace MIDI files and edit metadata.
- Can view basic download statistics.
- Does not receive public self-registration functionality.

No separate public member account is required for the MVP.

## 1.4 Functional requirements

### Public website
- Responsive homepage with introductory content, category/language navigation, recent items and popular items.
- Catalogue listing with pagination.
- Search by supported text fields and filters for language/category.
- Music detail page with title, language, category, description/metadata and download availability.
- Only published records are visible.
- SEO-friendly slugs/URLs, page titles, descriptions and canonical metadata where applicable.
- User-facing interface supports Sinhala, English and Hindi. Content language classification is distinct from the interface locale.

### Catalogue and categories
- Each music entry has a title, unique slug, language code, publication status and timestamps.
- A music entry may belong to one category; category assignment may be optional.
- Category names/slugs are managed by administrators.
- Draft entries are never exposed through public pages or public API.
- Recent and popular lists use deterministic ordering and pagination/limits.

### MIDI file management and downloads
- Accept only approved MIDI file extensions and validated MIDI content; enforce a configurable size limit.
- Store files on a private local disk, outside the public web root.
- Never expose raw storage paths or direct public file URLs.
- Download requests pass through an authorized controller/service that checks publication state and file availability.
- Use a safe server-generated download filename; do not trust user-supplied paths or filenames.
- Record a download event only after the file response is successfully prepared/served according to the chosen response lifecycle.
- Missing files produce a safe user-facing error and are logged for administrator diagnosis.
- Only owned, licensed or otherwise authorized MIDI files may be uploaded and distributed.

### Administration
- Admin authentication; no public registration.
- Authorization enforced server-side, not only by hiding links.
- Dashboard summary for catalogue totals and download activity.
- Validated CRUD for categories and music.
- Upload, replace and remove MIDI files safely.
- Display basic recent/popular download statistics.

### REST API v1
Read-only endpoints:
- `GET /api/v1/music` — paginated published catalogue; supports search and language/category filters.
- `GET /api/v1/music/{slug}` — one published item.
- `GET /api/v1/categories` — public categories with published-item counts where practical.
- `GET /api/v1/search?q=...` — published catalogue search.

Responses use a consistent JSON envelope and stable resource fields. No write endpoints, authentication tokens, third-party integrations or API download bypasses are included in the MVP. API download links, if returned, must point to the same controlled download route.

## 1.5 Non-functional requirements

- Maintainable Laravel MVC structure with clear service boundaries for file handling.
- Server-side validation and authorization for all admin mutations.
- CSRF protection for session-based web forms.
- Safe output escaping and parameterized/Eloquent query usage.
- Database constraints and indexes aligned with common listing/filtering queries.
- Graceful handling of invalid input, missing records and missing files.
- Consistent API status codes and error format.
- Responsive layout and basic accessibility: semantic HTML, labels, keyboard focus and meaningful link text.
- Configuration through environment variables; never commit secrets.
- Automated tests for critical business rules, access control, uploads, downloads and API visibility.
- Installation and setup steps documented in the root README.

## 1.6 MVP exclusions

Explicitly excluded unless separately approved:
- AI recommendations, AI content generation or chatbots.
- Payments, subscriptions, donations or advertising systems.
- Social profiles, comments, messaging or community features.
- Mobile applications or offline synchronization.
- Music production, notation, audio playback/editing or MIDI composition tools.
- Complex recommendation/search infrastructure, microservices or commercial-scale deployment automation.
- Public user accounts and user-uploaded content.

## 1.7 Acceptance criteria

The MVP is acceptable when:
1. A visitor can browse, search and open published music entries in the three language categories.
2. Draft or unavailable content cannot be retrieved through public routes or API.
3. An administrator can securely manage categories, music metadata and authorized MIDI files.
4. MIDI downloads are delivered through a controlled route with safe filenames and download-event recording.
5. The API v1 read endpoints return consistent, tested JSON responses.
6. Core security and validation cases have automated tests.
7. The application runs from documented setup instructions in a verified compatible environment.
8. The repository contains no secrets or unauthorized MIDI assets.
9. Implemented features are accurately reflected in README and portfolio descriptions.
