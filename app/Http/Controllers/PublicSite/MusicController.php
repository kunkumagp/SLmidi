<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Music;
use App\Services\MidiFileService;
use App\Services\PublicMusicCatalogue;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MusicController extends Controller
{
    public function index(Request $request, PublicMusicCatalogue $catalogue, MidiFileService $files): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'language' => ['nullable', Rule::in(['si', 'en', 'hi'])],
            'category' => ['nullable', 'string', 'max:180', 'exists:categories,slug'],
        ]);

        $query = $catalogue->query()
            ->when($filters['q'] ?? null, function ($query, $search): void {
                $term = trim($search);
                $query->where(function ($nested) use ($term): void {
                    $nested->where('title', 'like', '%'.$term.'%')
                        ->orWhere('artist', 'like', '%'.$term.'%')
                        ->orWhere('description', 'like', '%'.$term.'%');
                });
            })
            ->when($filters['language'] ?? null, fn ($query, $language) => $query->where('language', $language))
            ->when($filters['category'] ?? null, fn ($query, $slug) => $query->whereHas('category', fn ($category) => $category->where('slug', $slug)->where('is_active', true)));

        $music = $catalogue->paginateAvailable(
            $query,
            $files,
            12,
            max(1, $request->integer('page', 1)),
            $request->url(),
            $request->query()
        );

        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();

        return view('public.music.index', compact('music', 'categories', 'filters'));
    }

    public function artists(Request $request, PublicMusicCatalogue $catalogue, MidiFileService $files): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:100']]);

        $artistPage = $catalogue->query()
            ->whereNotNull('artist')
            ->where('artist', '<>', '')
            ->when($filters['q'] ?? null, fn ($query, $search) => $query->where('artist', 'like', '%'.trim($search).'%'))
            ->select('artist')
            ->distinct()
            ->reorder()
            ->orderBy('artist')
            ->paginate(24)
            ->withQueryString();

        $artistCards = $artistPage->getCollection()->map(function (Music $record) use ($catalogue, $files): ?array {
            $name = (string) $record->artist;
            $availableTracks = $catalogue->query()
                ->where('artist', $name)
                ->get()
                ->filter(fn (Music $music): bool => $files->hasValidPrivateFile($music));

            if ($availableTracks->isEmpty()) {
                return null;
            }

            return ['name' => $name, 'track_count' => $availableTracks->count()];
        })->filter()->values();

        return view('public.artists.index', compact('artistPage', 'artistCards', 'filters'));
    }

    public function show(string $slug, PublicMusicCatalogue $catalogue, MidiFileService $files): View
    {
        $music = $catalogue->query()->where('slug', $slug)->firstOrFail();
        abort_unless($catalogue->isAvailable($music, $files), 404);

        $description = trim(strip_tags((string) $music->description));
        $description = $description !== '' ? mb_substr($description, 0, 155) : 'Explore '.$music->title.' in the SLmidi music library.';

        return view('public.music.show', compact('music', 'description'));
    }
}
