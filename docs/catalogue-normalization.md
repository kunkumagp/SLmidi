# SLmidi catalogue data model

## Songs and languages
A MIDI arrangement has one primary content language (si, en, or hi), matching the existing catalogue filter and API contract. Language is not a multi-select property of a single MIDI file; a multilingual release should be represented by separate arrangements/records so that each downloadable file has an unambiguous language.

## Relationships and compatibility
Artists and lyrics are normalized records. Songs may relate to multiple artists, lyrics, and categories through artist_music, lyric_music, and category_music; lyrics may relate to multiple artists through artist_lyric. Existing music.artist and music.category_id remain as compatibility/primary-display fields. The additive migration backfills existing artist strings as one whole name (it does not split ambiguous collaborations) and copies existing category assignments into the category pivot. No MIDI file is moved or deleted by the migration.

## MIDI metadata
The original Standard MIDI file remains the private source of truth. On each upload/replacement, a bounded parser records MIDI format, track/channel/note counts, PPQ, explicit key-signature and time-signature events, initial tempo, tempo map, and duration where determinable. Format 2 duration and unified tempo values are left unknown because its tracks are independent sequences. SMPTE division and unsupported/malformed files are rejected by the metadata parser. Key is only populated when the file contains an explicit MIDI key-signature meta event; no key is guessed from notes. Parsed fields are stored separately from editable editorial overrides (musical_key, musical_mode, bpm, duration_seconds, time_signature). Unknown values remain null.

## Publication and rights
MIDI files remain on the private disk and use the existing controlled download route. Active music records expose catalogue metadata publicly without a download. Published music requires private-file validation and explicit redistribution-rights confirmation. Lyrics are draft by default and can only be published when the admin confirms ownership or permission to publish/distribute the lyric text.

## Migration
Deploy code, back up the database, then run php artisan migrate --force. Do not use migrate:fresh on production. The migration is additive; its down migration removes the newly created catalogue tables and metadata columns, so take a backup before rollback. It does not delete or move any MIDI files.
