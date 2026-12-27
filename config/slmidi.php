<?php
return [
    'midi_max_kilobytes' => (int) env('SLMIDI_MIDI_MAX_KILOBYTES', 10240),
    'download_rate_limit' => (int) env('SLMIDI_DOWNLOAD_RATE_LIMIT', 30),
];
