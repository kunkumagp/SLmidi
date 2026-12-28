# Bulk MIDI Import

Admin > Bulk MIDI Import lets an administrator select a local folder in a modern desktop browser. Nested folders are included; only .mid and .midi files are uploaded, in batches of 10.

Review the proposed song title and artist. A filename like Song Title - Artist Name.mid is parsed as a candidate; if one side exactly matches an existing artist, that match helps resolve the order. Correct the title, artist and language before importing. Confirm redistribution rights. Imported music records remain drafts.

This initial release does not perform melody recognition. Standard MIDI files often contain no song/artist metadata, so filename candidates are not proof of original attribution. Unknowns require manual review. Reliable melody matching requires a licensed reference catalogue or authorized recognition provider.

All routes require admin authentication and CSRF protection. Uploads must be genuine successful browser uploads with a .mid or .midi filename and stay within the configured size limit. A missing or unrecognized Standard MIDI header does not block the bulk-import queue: the file is stored privately, MIDI metadata parsing is skipped, and a warning is shown for manual review. Such files are imported only as drafts, never published automatically. SHA-256 duplicate checks are applied, temporary files are stored privately and moved through MidiFileService. The normal single-file MIDI upload flow continues to enforce strict Standard MIDI validation.