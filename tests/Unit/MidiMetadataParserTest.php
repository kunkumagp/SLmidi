<?php

namespace Tests\Unit;

use App\Services\MidiMetadataParser;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class MidiMetadataParserTest extends TestCase
{
    private function midi(int $format = 1, string $events = "\x00\xFF\x51\x03\x07\xA1\x20\x00\xFF\x59\x02\x00\x00\x00\xFF\x58\x04\x04\x02\x18\x08\x00\x90\x3C\x40\x60\x80\x3C\x00\x00\xFF\x2F\x00"): string
    {
        return 'MThd'.pack('Nnnn',6,$format,1,96).'MTrk'.pack('N',strlen($events)).$events;
    }

    public function test_reads_explicit_tempo_key_signature_time_signature_and_note_counts(): void
    {
        $path=tempnam(sys_get_temp_dir(),'slmidi-');file_put_contents($path,$this->midi());
        try {
            $data=(new MidiMetadataParser())->parse($path);
            self::assertSame(1,$data['midi_format']);
            self::assertSame(1,$data['track_count']);
            self::assertSame(1,$data['channel_count']);
            self::assertSame(1,$data['note_count']);
            self::assertSame(96,$data['ticks_per_quarter_note']);
            self::assertSame('C',$data['parsed_musical_key']);
            self::assertSame('Major',$data['parsed_musical_mode']);
            self::assertSame(120.0,$data['parsed_bpm']);
            self::assertSame('4/4',$data['parsed_time_signature']);
            self::assertSame(0.5,$data['parsed_duration_seconds']);
        } finally { @unlink($path); }
    }


    public function test_records_tempo_changes_and_uses_them_for_duration(): void
    {
        $events = "\x00\xFF\x51\x03\x07\xA1\x20\x60\xFF\x51\x03\x0F\x42\x40\x60\xFF\x2F\x00";
        $path = tempnam(sys_get_temp_dir(), 'slmidi-');
        file_put_contents($path, $this->midi(1, $events));
        try {
            $data = (new MidiMetadataParser())->parse($path);
            self::assertCount(2, $data['parsed_tempo_changes']);
            self::assertSame(1.5, $data['parsed_duration_seconds']);
        } finally {
            @unlink($path);
        }
    }

    public function test_format_two_duration_remains_unknown(): void
    {
        $path=tempnam(sys_get_temp_dir(),'slmidi-');file_put_contents($path,$this->midi(2));
        try { $data = (new MidiMetadataParser())->parse($path); self::assertNull($data['parsed_duration_seconds']); self::assertNull($data['parsed_bpm']); self::assertNull($data['parsed_tempo_changes']); }
        finally { @unlink($path); }
    }

    public function test_rejects_non_midi_files(): void
    {
        $path=tempnam(sys_get_temp_dir(),'slmidi-');file_put_contents($path,'not midi');
        try { $this->expectException(RuntimeException::class);(new MidiMetadataParser())->parse($path); }
        finally { @unlink($path); }
    }
}
