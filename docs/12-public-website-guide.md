# Public Website Guide

This guide describes the visitor-facing SLmidi public website and its Version 2 visual design.

## Public pages

The shared public layout provides responsive navigation to Home, Songs, Artists, About Us and Contact Us. The light interface uses a purple accent palette, rounded content cards, keyboard-visible focus states and an optional dark theme. Navigation collapses into an accessible mobile menu on smaller screens.

## Homepage

The homepage introduces the Sinhala, English and Hindi music collection and links directly to each language filter. Active categories, active or published tracks and artist highlights are shown through the public catalogue. Active records show catalogue metadata without a download; published records include an authorized available MIDI file. When the catalogue is empty, visitors see a clear empty-state message rather than sample or placeholder tracks.

## Browse Songs / MIDI Tracks

Visitors can:
- Search by song title, artist name or description.
- Filter by Sinhala, English or Hindi.
- Filter by one or more active categories; a parent category includes its active descendants.
- Combine search and filters.
- Clear all filters.
- Navigate through paginated results while retaining selected filters.

Artist relationships are maintained through the artist catalogue. Existing music records remain valid when the artist is not known. The public catalogue exposes active metadata records and published records with a current rights-confirmation audit and safe available MIDI file. Drafts and records assigned only to inactive categories remain private.

Visitors can search the `/genres` directory and open `/genres/{slug}` for category pages that include tracks assigned to active descendants. Music detail pages link to all active assigned categories.

## Artists

The Artists page derives its directory from artist relationships assigned to eligible public music records. An artist appears when at least one active or published track is public. Selecting an artist opens their public Songs page.

## Music detail pages

Each public music page uses its stable slug URL and displays the title, optional artist, language, all active assigned categories, description, publication date and recorded download count. The page includes a record-specific SEO title, description and canonical URL.

Draft and inactive-category records return a not-found response. Active records have no download link. Published downloads still require an available private file and current rights confirmation. Internal storage paths, hashes and administrator audit fields are never rendered.

## About Us and Contact Us

About Us describes the actual SLmidi purpose and supported languages. Contact Us currently explains that a public contact address and message delivery service have not been configured. It intentionally does not display a non-working form or claim that messages were sent.

## MIDI downloads

The Download MIDI link uses the existing rate-limited controlled download route. The application checks publication status, rights audit, safe private storage path and file availability before returning the file. It does not expose a direct public storage URL.

The download counter and event record are updated atomically before the response is prepared. A counted download represents an accepted response attempt, not proof that the visitor received or saved every byte.

## Content rights

Only MIDI files owned by the project or explicitly authorized for redistribution may be uploaded. The administrator's confirmation is an audit attestation; it is not an independent legal verification of ownership or licensing.

## Current limitations

- Public page labels and navigation are currently English-first; content-language filters support Sinhala, English and Hindi.
- Artist metadata is optional. Records created before the artist field migration remain unchanged and have no artist assigned until an administrator edits them.
- The Contact Us page has no public submission form until a verified contact destination and delivery workflow are configured.
- Manual mobile/desktop browser, keyboard-only and screen-reader checks remain required on the owner's Windows/XAMPP environment.
- REST API v1 remains read-only and its contract is unchanged by the public website redesign.
