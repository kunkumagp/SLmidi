# 5. Feature Breakdown

## 5.1 Public experience

### Homepage
- Responsive brand header, navigation and language discovery.
- Active category navigation.
- Recently published and popular published music sections.
- Responsive layout and footer; empty sections are omitted when no eligible music exists.

**Acceptance:** homepage renders on mobile and desktop; every displayed item links to its public detail page; only published, rights-confirmed entries with existing private MIDI files appear.

### Catalogue listing
- Paginated list of public music.
- Search title and description.
- Language filter (si/en/hi).
- Active category filter.
- Clear filters and preserve filter state across pagination.

**Acceptance:** invalid filters return validation errors; drafts, inactive-category entries and unavailable files never appear; pagination is bounded and query parameters persist.

### Music detail
- Title, description, language and active category.
- Download action only when the private file is available.
- Record-specific SEO title, description and canonical URL.
- Safe not-found behavior.

**Acceptance:** unpublished, unconfirmed, inactive-category and missing-file entries return 404; no storage path is exposed.

### Download
- Controlled route based on stable slug.
- Verify publication state, rights audit and private file existence.
- Stream/download with safe filename.
- Record event and maintain count consistently.

**Acceptance:** direct storage URLs are not exposed; unauthorized/unpublished/missing files cannot be downloaded; successful response attempts are tracked with documented semantics.

## 5.2 Admin area

Admin authentication, category/music CRUD, private MIDI upload lifecycle and rights audit are implemented in prior phases. See the admin guide for operational details.

## 5.3 REST API v1 (Phase 7)
- Read-only endpoints: paginated catalogue, detail, active categories and search.
- Query filters: q, language, category, page, per_page.
- Consistent resource schema and error envelope.

**Acceptance:** stable resource schema, no draft/private fields, no write methods and automated feature tests.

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
