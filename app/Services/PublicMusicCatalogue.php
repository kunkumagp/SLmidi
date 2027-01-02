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
            ->with(['category', 'artists'])
            ->where(function (Builder $public): void {
                $public->where('status', 'active')
                    ->orWhere(function (Builder $downloadable): void {
                        $downloadable->where('status', 'published')
                            ->whereNotNull('rights_confirmed_at')
                            ->whereNotNull('rights_confirmed_by')
                            ->where('midi_disk', 'private')
                            ->whereNotNull('midi_path');
                    });
            })
            ->where(function (Builder $query): void {
                $query->where(fn (Builder $uncategorized) => $uncategorized->whereNull('category_id')->whereDoesntHave('categories'))
                    ->orWhereHas('category', fn (Builder $category) => $category->where('is_active', true))
                    ->orWhereHas('categories', fn (Builder $category) => $category->where('is_active', true));
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    public function paginateAvailable(Builder $query, MidiFileService $files, int $perPage, int $page, string $path, array $queryParameters = []): LengthAwarePaginator
    {
        // Keep database work and filesystem checks bounded to the requested page.
        // The total reflects eligible database records; a missing disk file can
        // make an individual page shorter until its metadata is repaired.
        $paginator = $query->paginate($perPage, ['*'], 'page', $page);
        $paginator->setCollection(
            $paginator->getCollection()
                ->filter(fn (Music $music): bool => $this->isPublic($music, $files))
                ->values()
        );

        return $paginator->withPath($path)->appends($queryParameters);
    }

    public function isPublic(Music $music, MidiFileService $files): bool
    {
        if (! in_array($music->status, ['active', 'published'], true)
            || (($music->category_id !== null || $music->categories()->exists()) && ! $music->category?->is_active && ! $music->categories()->where('is_active', true)->exists())) {
            return false;
        }

        return $music->status === 'active' || $this->isDownloadable($music, $files);
    }

    public function isDownloadable(Music $music, MidiFileService $files): bool
    {
        if ($music->status !== 'published'
            || ! $music->rights_confirmed_at
            || ! $music->rights_confirmed_by
            || $music->midi_disk !== 'private'
            || ! is_string($music->midi_path)
            || (($music->category_id !== null || $music->categories()->exists()) && ! $music->category?->is_active && ! $music->categories()->where('is_active', true)->exists())) {
            return false;
        }

        return $files->hasValidPrivateFile($music);
    }
}
