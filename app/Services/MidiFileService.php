<?php

namespace App\Services;

use App\Models\Music;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class MidiFileService
{
    public function hasValidPrivateFile(Music $music): bool
    {
        return $music->midi_disk === 'private'
            && is_string($music->midi_path)
            && $this->isSafePath($music, $music->midi_path)
            && Storage::disk('private')->exists($music->midi_path);
    }

    public function absolutePrivatePath(Music $music): ?string
    {
        return $this->hasValidPrivateFile($music)
            ? Storage::disk('private')->path($music->midi_path)
            : null;
    }

    public function replace(Music $music, UploadedFile $file, User $admin, array $attributes = [], array $trustedAttributes = [], bool $allowUnparsed = false): void
    {
        try {
            $parsed = (new MidiMetadataParser())->parse($file->getRealPath());
        } catch (Throwable $exception) {
            if (! $allowUnparsed) {
                throw $exception;
            }

            // Bulk imports may retain unrecognized files as private drafts for manual review.
            $parsed = [
                'midi_format' => null,
                'track_count' => null,
                'channel_count' => null,
                'note_count' => null,
                'ticks_per_quarter_note' => null,
                'parsed_musical_key' => null,
                'parsed_musical_mode' => null,
                'parsed_bpm' => null,
                'parsed_tempo_changes' => null,
                'parsed_duration_seconds' => null,
                'parsed_time_signature' => null,
            ];
        }
        $newPath = $file->storeAs('music/'.$music->getKey(), Str::uuid().'.mid', 'private');
        if (! is_string($newPath) || $newPath === '') {
            throw new RuntimeException('The MIDI file could not be stored on the private disk.');
        }

        $oldPath = $music->midi_disk === 'private' ? $music->midi_path : null;
        $hash = hash_file('sha256', $file->getRealPath());
        $originalName = $this->safeOriginalFilename($file->getClientOriginalName());

        try {
            DB::transaction(function () use ($music, $file, $admin, $attributes, $trustedAttributes, $newPath, $hash, $originalName, $parsed): void {
                $music->fill($attributes);
                $saved = $music->forceFill(array_merge($trustedAttributes, $parsed, [
                    'midi_disk' => 'private',
                    'midi_path' => $newPath,
                    'original_filename' => $originalName,
                    'midi_size_bytes' => $file->getSize(),
                    'midi_sha256' => $hash,
                    'midi_uploaded_at' => now(),
                    'rights_confirmed_at' => now(),
                    'rights_confirmed_by' => $admin->getKey(),
                ]))->save();

                if (! $saved) {
                    throw new RuntimeException('The MIDI metadata update was cancelled.');
                }
            });
        } catch (Throwable $exception) {
            $this->deletePrivatePath($newPath, $music);
            throw $exception;
        }

        if (is_string($oldPath) && $oldPath !== $newPath) {
            $this->deletePrivatePath($oldPath, $music);
        }
    }

    public function remove(Music $music, array $attributes = [], array $trustedAttributes = []): void
    {
        $oldPath = $music->midi_disk === 'private' ? $music->midi_path : null;

        DB::transaction(function () use ($music, $attributes, $trustedAttributes): void {
            $music->fill($attributes);
            $saved = $music->forceFill(array_merge($trustedAttributes, [
                'midi_disk' => 'private',
                'midi_path' => null,
                'original_filename' => null,
                'midi_size_bytes' => null,
                'midi_sha256' => null,
                'parsed_musical_key' => null,
                'parsed_musical_mode' => null,
                'parsed_bpm' => null,
                'parsed_tempo_changes' => null,
                'parsed_duration_seconds' => null,
                'parsed_time_signature' => null,
                'midi_format' => null,
                'track_count' => null,
                'channel_count' => null,
                'note_count' => null,
                'ticks_per_quarter_note' => null,
                'rights_confirmed_at' => null,
                'rights_confirmed_by' => null,
            ]))->save();

            if (! $saved) {
                throw new RuntimeException('The MIDI removal update was cancelled.');
            }
        });

        if (is_string($oldPath)) {
            $this->deletePrivatePath($oldPath, $music);
        }
    }

    public function deleteRecord(Music $music): void
    {
        $oldPath = $music->midi_disk === 'private' ? $music->midi_path : null;
        DB::transaction(function () use ($music): void {
            if (! $music->delete()) {
                throw new RuntimeException('The music deletion was cancelled.');
            }
        });

        if (is_string($oldPath)) {
            $this->deletePrivatePath($oldPath, $music);
        }
    }

    public function downloadFilename(Music $music): string
    {
        $name = $this->safeOriginalFilename($music->original_filename ?: $music->slug.'.mid');
        return preg_match('/\.(mid|midi)$/i', $name) === 1 ? $name : $music->slug.'.mid';
    }

    private function safeOriginalFilename(string $filename): string
    {
        $filename = basename(str_replace('\\', '/', $filename));
        $filename = preg_replace('/[\x00-\x1F\x7F]/u', '', $filename) ?? '';
        $filename = trim($filename, " .\t\n\r\0\x0B");
        return $filename === '' ? 'midi-file.mid' : mb_substr($filename, 0, 255);
    }

    private function isSafePath(Music $music, string $path): bool
    {
        return str_starts_with($path, 'music/'.$music->getKey().'/')
            && ! str_contains($path, '..')
            && ! str_starts_with($path, '/')
            && ! str_contains($path, '\\');
    }

    private function deletePrivatePath(string $path, Music $music): void
    {
        if (! $this->isSafePath($music, $path)) {
            Log::warning('SLmidi skipped deletion of an unsafe MIDI storage path.', ['music_id' => $music->getKey()]);
            return;
        }

        try {
            Storage::disk('private')->delete($path);
        } catch (Throwable $exception) {
            Log::error('SLmidi could not remove an obsolete private MIDI file.', [
                'music_id' => $music->getKey(),
                'exception' => $exception::class,
            ]);
        }
    }
}
