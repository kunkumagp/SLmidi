<?php

namespace App\Services;

use RuntimeException;

class MidiMetadataParser
{
    private const KEYS = ['C','G','D','A','E','B','F#','C#','Ab','Eb','Bb','F'];

    public function parse(string $path): array
    {
        $size = filesize($path);
        if ($size === false || $size < 14 || $size > 33554432) {
            throw new RuntimeException('MIDI file size is outside parser limits.');
        }
        $data = file_get_contents($path);
        if (!is_string($data) || substr($data, 0, 4) !== 'MThd') {
            throw new RuntimeException('Invalid MIDI header.');
        }
        $headerLength = $this->u32($data, 4);
        if ($headerLength < 6 || 8 + $headerLength > strlen($data)) {
            throw new RuntimeException('Invalid MIDI header length.');
        }
        $format = $this->u16($data, 8);
        $trackCount = $this->u16($data, 10);
        $division = $this->u16($data, 12);
        if ($format > 2 || $trackCount < 1 || $trackCount > 256 || ($division & 0x8000) || $division === 0) {
            throw new RuntimeException('Unsupported MIDI format or time division.');
        }

        $offset = 8 + $headerLength;
        $tempos = [];
        $key = null;
        $mode = null;
        $signature = null;
        $notes = 0;
        $channels = [];
        $maxTick = 0;
        for ($track = 0; $track < $trackCount; $track++) {
            if (substr($data, $offset, 4) !== 'MTrk') {
                throw new RuntimeException('Missing MIDI track chunk.');
            }
            $length = $this->u32($data, $offset + 4);
            $start = $offset + 8;
            $end = $start + $length;
            if ($end > strlen($data)) {
                throw new RuntimeException('Truncated MIDI track.');
            }
            $pos = $start;
            $tick = 0;
            $running = null;
            while ($pos < $end) {
                $tick += $this->vlq($data, $pos, $end);
                if ($pos >= $end) break;
                $status = ord($data[$pos]);
                if ($status < 0x80) {
                    if ($running === null) throw new RuntimeException('Invalid MIDI running status.');
                    $status = $running;
                } else {
                    $pos++;
                    $running = $status < 0xF0 ? $status : null;
                }
                if ($status === 0xFF) {
                    if ($pos >= $end) break;
                    $type = ord($data[$pos++]);
                    $n = $this->vlq($data, $pos, $end);
                    if ($pos + $n > $end) throw new RuntimeException('Truncated MIDI meta event.');
                    $value = substr($data, $pos, $n);
                    $pos += $n;
                    if ($type === 0x51 && $n === 3) {
                        $microseconds = unpack('N', "\0".$value)[1];
                        if ($microseconds > 0) $tempos[] = ['tick' => $tick, 'microseconds' => $microseconds];
                    } elseif ($type === 0x59 && $n === 2) {
                        $sf = unpack('c', $value[0])[1];
                        $mi = ord($value[1]);
                        if ($sf >= -7 && $sf <= 7 && $mi <= 1) {
                            $key = self::KEYS[($sf + 12) % 12];
                            $mode = $mi === 1 ? 'Minor' : 'Major';
                        }
                    } elseif ($type === 0x58 && $n >= 2 && ord($value[1]) <= 7) {
                        $signature = ord($value[0]).'/'.(2 ** ord($value[1]));
                    }
                    if ($type === 0x2F) break;
                } elseif ($status === 0xF0 || $status === 0xF7) {
                    $n = $this->vlq($data, $pos, $end);
                    $pos += $n;
                    if ($pos > $end) throw new RuntimeException('Truncated system-exclusive event.');
                } elseif ($status >= 0x80 && $status <= 0xEF) {
                    $kind = $status & 0xF0;
                    $channel = $status & 0x0F;
                    $bytes = in_array($kind, [0xC0, 0xD0], true) ? 1 : 2;
                    if ($pos + $bytes > $end) throw new RuntimeException('Truncated channel event.');
                    $a = ord($data[$pos++]);
                    $velocity = $bytes === 2 ? ord($data[$pos++]) : 0;
                    if ($kind === 0x90 && $velocity > 0) $notes++;
                    if ($kind === 0x80 || $kind === 0x90) $channels[$channel] = true;
                } else {
                    throw new RuntimeException('Unsupported MIDI event.');
                }
            }
            $maxTick = max($maxTick, $tick);
            $offset = $end;
        }

        usort($tempos, fn ($a, $b) => $a['tick'] <=> $b['tick']);
        $tempoMap = [];
        foreach ($tempos as $event) $tempoMap[$event['tick']] = $event['microseconds'];
        ksort($tempoMap);
        $changes = [];
        foreach ($tempoMap as $tick => $microseconds) {
            $changes[] = ['tick' => (int) $tick, 'bpm' => round(60000000 / $microseconds, 3)];
        }
        $initialTempo = $tempoMap[0] ?? 500000;
        $duration = null;
        if ($format === 2) {
            $changes = [];
        }
        if ($format !== 2) {
            $seconds = 0.0;
            $lastTick = 0;
            $tempo = 500000;
            foreach ($tempoMap as $tick => $microseconds) {
                if ($tick > $maxTick) break;
                $seconds += (($tick - $lastTick) / $division) * ($tempo / 1000000);
                $lastTick = (int) $tick;
                $tempo = $microseconds;
            }
            $seconds += (($maxTick - $lastTick) / $division) * ($tempo / 1000000);
            $duration = round($seconds, 3);
        }
        return [
            'midi_format' => $format,
            'track_count' => $trackCount,
            'channel_count' => count($channels),
            'note_count' => $notes,
            'ticks_per_quarter_note' => $division,
            'parsed_musical_key' => $key,
            'parsed_musical_mode' => $mode,
            'parsed_bpm' => $format === 2 ? null : round(60000000 / $initialTempo, 3),
            'parsed_tempo_changes' => $format === 2 ? null : $changes,
            'parsed_duration_seconds' => $duration,
            'parsed_time_signature' => $signature,
        ];
    }

    private function u16(string $data, int $offset): int { return unpack('n', substr($data, $offset, 2))[1]; }
    private function u32(string $data, int $offset): int { return unpack('N', substr($data, $offset, 4))[1]; }

    private function vlq(string $data, int &$offset, int $end): int
    {
        $value = 0;
        for ($i = 0; $i < 4; $i++) {
            if ($offset >= $end) throw new RuntimeException('Invalid MIDI variable-length quantity.');
            $byte = ord($data[$offset++]);
            $value = ($value << 7) | ($byte & 0x7F);
            if (($byte & 0x80) === 0) return $value;
        }
        throw new RuntimeException('MIDI variable-length quantity is too long.');
    }
}
