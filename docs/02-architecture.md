# 2. Architecture

## Application style

SLmidi uses a modular Laravel monolith with server-rendered Blade pages and a read-only REST API planned for a later phase.

- Public-site controllers provide the homepage, catalogue filters, pagination and music detail pages.
- Public catalogue queries include only published music with private-disk metadata and a rights-confirmation audit; the MIDI file service verifies safe generated paths and file existence before a record is displayed or downloaded.
- Admin controllers handle authentication and catalogue CRUD.
- Form Requests validate all state-changing admin inputs.
- Eloquent models represent users, categories, music and download events.
- A dedicated MIDI file service owns private storage paths, validation metadata, replacement, cleanup and download filename handling.
- A controlled download controller verifies publication, rights audit and private file availability before streaming.
- API v1 uses dedicated controllers and JSON resources under /api/v1. It is read-only, rate-limited, paginated and shares the public catalogue eligibility checks. JSON resources expose only public metadata and a controlled download link; private storage paths, hashes, original filenames, file sizes and rights audit details are never serialized.

## Request flow

Public browsing: route → public controller → Eloquent query → private-file availability check → Blade view.

API read: /api/v1 route → JSON middleware and rate limiter → API controller → public catalogue eligibility check → JSON resource/envelope.

Admin write: route → auth/admin middleware → Form Request → controller → model/service → database/private storage.

Download: public route → rate limiter → download controller → rights/publication check → private storage check → atomic event/count transaction → file response.

## Storage

MIDI files are stored on the dedicated private disk under storage/app/private/midi. Generated paths are scoped by music record ID. No public storage URL or symlink is used for MIDI content.

## Security boundaries

- Session authentication and explicit admin role middleware protect all admin routes.
- Public users cannot enumerate draft music or private file paths.
- Only published, rights-confirmed records with existing safe private files are visible and downloadable.
- Uploaded files are validated as Standard MIDI Files and size-limited.
- File metadata and rights audit fields are not mass assignable.
- Downloads are rate-limited and event/counter updates are atomic.
- Query values are validated and bound; Blade escapes user-provided metadata by default.
