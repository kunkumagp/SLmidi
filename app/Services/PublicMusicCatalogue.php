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
            ->with(['categories' => fn ($categories) => $categories->where('is_active', true), 'artists'])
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
                $query->whereDoesntHave('categories')
                    ->orWhereHas('categories', fn (Builder $category) => $category->where('is_active', true));
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    public function paginateAvailable(Builder $query, MidiFileService $files, int $perPage, int $page, string $path, array $queryParameters = []): LengthAwarePaginator
    {
        // Bound filesystem checks to the requested database page.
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
        if (! in_array($music->status, ['active', 'published'], true) || ! $this->hasActiveCategory($music)) {
            return false;
        }

        return $music->status === 'active' || $this->isAvailable($music, $files);
    }

    public function isAvailable(Music $music, MidiFileService $files): bool
    {
        if ($music->status !== 'published'
            || ! $music->rights_confirmed_at
            || ! $music->rights_confirmed_by
            || $music->midi_disk !== 'private'
            || ! is_string($music->midi_path)
            || ! $this->hasActiveCategory($music)) {
            return false;
        }

        return $files->hasValidPrivateFile($music);
    }

    private function hasActiveCategory(Music $music): bool
    {
        if ($music->relationLoaded('categories') && $music->categories->contains('is_active', true)) {
            return true;
        }

        if ($music->categories()->where('is_active', true)->exists()) {
            return true;
        }

        return ! $music->categories()->exists();
    }
}
