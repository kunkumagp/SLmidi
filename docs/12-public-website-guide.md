# Public Website Guide

This guide describes the visitor-facing SLmidi website delivered in Phase 6.

## Homepage

The homepage introduces the Sinhala, English and Hindi music collection and provides direct links to browse each language. Active categories are shown when available. Recently published and popular tracks are displayed only when they meet the public visibility checks. When the catalogue is empty, visitors see a clear empty-state message rather than sample or placeholder tracks.

## Browse the music library

Open the Music Library navigation link or choose Explore music library on the homepage.

Visitors can:
- Search music titles and descriptions.
- Filter by Sinhala, English or Hindi.
- Filter by an active category.
- Combine search and filters.
- Clear all filters.
- Navigate through paginated results while retaining the selected filters.

The public catalogue does not expose drafts, records without a current rights-confirmation audit, inactive-category records, or records whose MIDI file is missing or has an unsafe private storage path.

## Music detail pages

Each public music page uses its stable slug URL and displays the title, language, category when assigned, description, publication date and recorded download count. The page includes a record-specific SEO title, description and canonical URL.

Unpublished, rights-unconfirmed, unavailable-file and inactive-category records return a not-found response. Internal storage paths, hashes and administrator audit fields are never rendered.

## MIDI downloads

The Download MIDI link uses the existing rate-limited controlled download route. The application checks publication status, rights audit, safe private storage path and file availability before returning the file. It does not expose a direct public storage URL.

The download counter and event record are updated atomically before the response is prepared. A counted download represents an accepted response attempt, not proof that the visitor received or saved every byte.

## Content rights

Only MIDI files owned by the project or explicitly authorized for redistribution may be uploaded. The administrator's confirmation is an audit attestation; it is not an independent legal verification of ownership or licensing.

## Current limitations

- The public interface is currently English-first; music content is classified as Sinhala, English or Hindi. Full interface translation is not part of Phase 6.
- Manual mobile/desktop browser checks and the owner's Windows/XAMPP setup remain deferred; GitHub Actions is the automated verification environment.
- REST API v1 is planned for Phase 7.
