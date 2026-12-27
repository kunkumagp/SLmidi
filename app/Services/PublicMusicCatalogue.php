<?php

namespace App\Services;

use App\Models\Music;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class PublicMusicCatalogue
{
    public function query(): Builder
    {
        return Music::query()
            ->with('category')
            ->where('status', 'published')
            ->whereNotNull('rights_confirmed_at')
            ->whereNotNull('rights_confirmed_by')
            ->where('midi_disk', 'private')
            ->whereNotNull('midi_path')
            ->where(function (Builder $query): void {
                $query->whereNull('category_id')
                    ->orWhereHas('category', fn (Builder $category) => $category->where('is_active', true));
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    public function paginateAvailable(Builder $query, MidiFileService $files, int $perPage, int $page, string $path, array $queryParameters = []): LengthAwarePaginator
    {
        // File existence is a filesystem concern, so filter after the database query
        // to ensure totals and page contents include only genuinely downloadable files.
        $available = $query->get()
            ->filter(fn (Music $music): bool => $files->hasValidPrivateFile($music))
            ->values();

        return new LengthAwarePaginator(
            $available->forPage($page, $perPage)->values(),
            $available->count(),
            $perPage,
            $page,
            ['path' => $path, 'query' => $queryParameters]
        );
    }

    public function isAvailable(Music $music, MidiFileService $files): bool
    {
        if ($music->status !== 'published'
            || ! $music->rights_confirmed_at
            || ! $music->rights_confirmed_by
            || $music->midi_disk !== 'private'
            || ! is_string($music->midi_path)
            || ($music->category_id !== null && ! $music->category?->is_active)) {
            return false;
        }

        return $files->hasValidPrivateFile($music);
    }
}
