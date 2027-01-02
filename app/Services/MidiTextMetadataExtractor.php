<?php

namespace App\Services;

use RuntimeException;

class MidiTextMetadataExtractor
{
    public function extract(string $path): array
    {
        $data = file_get_contents($path);
        if (! is_string($data) || strlen($data) < 14 || substr($data, 0, 4) !== 'MThd' || unpack('N', substr($data, 4, 4))[1] !== 6) {
            throw new RuntimeException('Invalid MIDI header.');
        }
        $tracks = unpack('n', substr($data, 10, 2))[1];
        $offset = 14;
        $length = strlen($data);
        $found = [];
        for ($track = 0; $track < $tracks; $track++) {
            if ($offset + 8 > $length || substr($data, $offset, 4) !== 'MTrk') {
                break;
            }
            $size = unpack('N', substr($data, $offset + 4, 4))[1];
            $pos = $offset + 8;
            $end = $pos + $size;
            if ($end > $length) {
                throw new RuntimeException('Truncated MIDI track.');
            }$running = null;
            while ($pos < $end) {
                $this->vlq($data, $pos, $end);
                if ($pos >= $end) {
                    break;
                }$status = ord($data[$pos]);
                if ($status < 128) {
                    if ($running === null) {
                        throw new RuntimeException('Invalid running status.');
                    }$status = $running;
                } else {
                    $pos++;
                    if ($status >= 128 && $status <= 239) {
                        $running = $status;
                    }
                }
                if ($status === 255) {
                    if ($pos >= $end) {
                        break;
                    }$type = ord($data[$pos++]);
                    $n = $this->vlq($data, $pos, $end);
                    if ($n > $end - $pos) {
                        throw new RuntimeException('Truncated meta event.');
                    }$raw = substr($data, $pos, $n);
                    $pos += $n;
                    if (in_array($type, [1, 2, 3, 6, 7], true)) {
                        $text = trim(mb_convert_encoding($raw, 'UTF-8', 'UTF-8'));
                        if ($text !== '') {
                            $found[] = 'Track '.($track + 1).' meta 0x'.strtoupper(dechex($type)).': '.mb_substr($text, 0, 180);
                        }
                    }if ($type === 47) {
                        break;
                    }
                } elseif ($status === 240 || $status === 247) {
                    $n = $this->vlq($data, $pos, $end);
                    $pos += $n;
                    if ($pos > $end) {
                        throw new RuntimeException('Truncated sysex event.');
                    }
                } elseif ($status >= 128 && $status <= 239) {
                    $kind = $status & 240;
                    $pos += in_array($kind, [192, 208], true) ? 1 : 2;
                    if ($pos > $end) {
                        throw new RuntimeException('Truncated channel event.');
                    }
                } else {
                    throw new RuntimeException('Unsupported MIDI event.');
                }
            }$offset = $end;
        }

return array_values(array_unique($found));
    }

    private function vlq(string $data, int &$pos, int $end): int
    {
        $v = 0;
        for ($i = 0; $i < 4; $i++) {
            if ($pos >= $end) {
                throw new RuntimeException('Invalid MIDI VLQ.');
            }$b = ord($data[$pos++]);
            $v = ($v << 7) | ($b & 127);
            if (($b & 128) === 0) {
                return $v;
            }
        }throw new RuntimeException('MIDI VLQ too long.');
    }
}
