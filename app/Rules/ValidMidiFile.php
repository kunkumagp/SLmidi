<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class ValidMidiFile implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            $fail('Please upload a valid MIDI file.');
            return;
        }

        if (! in_array(strtolower($value->getClientOriginalExtension()), ['mid', 'midi'], true)) {
            $fail('The uploaded file must use the .mid or .midi extension.');
            return;
        }

        $contents = file_get_contents($value->getRealPath());
        if (! is_string($contents) || strlen($contents) < 26 || substr($contents, 0, 4) !== 'MThd') {
            $fail('The file does not contain a valid Standard MIDI File header.');
            return;
        }

        $headerLength = unpack('Nlength', substr($contents, 4, 4))['length'] ?? 0;
        if ($headerLength !== 6) {
            $fail('The MIDI header is malformed.');
            return;
        }

        $header = unpack('nformat/ntracks/ndivision', substr($contents, 8, 6));
        if (! is_array($header) || $header['format'] > 2 || $header['tracks'] < 1
            || $header['division'] === 0 || ($header['format'] === 0 && $header['tracks'] !== 1)) {
            $fail('The MIDI header contains unsupported or invalid values.');
            return;
        }

        $offset = 14;
        $length = strlen($contents);
        for ($track = 0; $track < $header['tracks']; $track++) {
            if ($length - $offset < 8 || substr($contents, $offset, 4) !== 'MTrk') {
                $fail('The MIDI file is missing a declared track chunk.');
                return;
            }

            $trackLength = unpack('Nlength', substr($contents, $offset + 4, 4))['length'] ?? -1;
            $offset += 8;
            if ($trackLength < 0 || $trackLength > $length - $offset) {
                $fail('A MIDI track chunk has an invalid length.');
                return;
            }
            $offset += $trackLength;
        }

        if ($offset !== $length) {
            $fail('The MIDI file contains unexpected trailing data.');
        }
    }
}
