<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Music;
use App\Services\MidiFileService;
use App\Services\PublicMusicCatalogue;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MusicController extends Controller
{
    public function index(Request $request, PublicMusicCatalogue $catalogue, MidiFileService $files): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'language' => ['nullable', Rule::in(['si', 'en', 'hi'])],
            'category' => ['nullable', 'string', 'max:180', Rule::exists('categories', 'slug')->where('is_active', true)],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['string', 'distinct', 'max:180', Rule::exists('categories', 'slug')->where('is_active', true)],
        ]);

        $query = $catalogue->query()
            ->when($filters['q'] ?? null, function ($query, $search): void {
                $term = trim($search);
                $query->where(function ($nested) use ($term): void {
                    $nested->where('title', 'like', '%'.$term.'%')
                        ->orWhere('artist', 'like', '%'.$term.'%')
                        ->orWhere('description', 'like', '%'.$term.'%')
                        ->orWhereHas('artists', fn ($artists) => $artists->where('name', 'like', '%'.$term.'%'));
                });
            })
            ->when($filters['language'] ?? null, fn ($query, $language) => $query->where('language', $language))
            ->when(($filters['categories'] ?? []) !== [] || ($filters['category'] ?? null), function ($query) use ($filters): void {
                $slugs = array_unique(array_merge($filters['categories'] ?? [], isset($filters['category']) ? [$filters['category']] : []));
                $ids = Category::query()->whereIn('slug', $slugs)->where('is_active', true)->get()->flatMap(fn (Category $category) => $category->descendantIds())->unique()->values();
                $query->whereHas('categories', fn ($category) => $category->whereIn('categories.id', $ids)->where('is_active', true));
            });

        $music = $catalogue->paginateAvailable(
            $query,
            $files,
            12,
            max(1, $request->integer('page', 1)),
            $request->url(),
            $request->query()
        );

        $categories = Category::query()->where('is_active', true)->with(['parent' => fn ($parent) => $parent->where('is_active', true)])->orderBy('sort_order')->orderBy('name')->get();

        return view('public.music.index', compact('music', 'categories', 'filters'));
    }

    public function artists(Request $request, PublicMusicCatalogue $catalogue, MidiFileService $files): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:100']]);

        $artistNames = $catalogue->query()
            ->whereNotNull('artist')
            ->where('artist', '<>', '')
            ->select('artist')
            ->distinct()
            ->reorder()
            ->orderBy('artist')
            ->pluck('artist');

        $artistCards = $artistNames->map(function (string $name) use ($catalogue, $files): ?array {
            $availableTracks = $catalogue->query()
                ->where('artist', $name)
                ->get()
                ->filter(fn (Music $music): bool => $files->hasValidPrivateFile($music));

            if ($availableTracks->isEmpty()) {
                return null;
            }

            return ['name' => $name, 'track_count' => $availableTracks->count()];
        })->filter()->values();

        if ($search = trim((string) ($filters['q'] ?? ''))) {
            $needle = mb_strtolower($search);
            $artistCards = $artistCards->filter(
                fn (array $artist): bool => mb_strpos(mb_strtolower($artist['name']), $needle) !== false
            )->values();
        }

        $perPage = 24;
        $page = max(1, $request->integer('page', 1));
        $artistPage = new LengthAwarePaginator(
            $artistCards->forPage($page, $perPage)->values(),
            $artistCards->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('public.artists.index', compact('artistPage', 'filters'));
    }

    public function show(string $slug, PublicMusicCatalogue $catalogue, MidiFileService $files): View
    {
        $music = $catalogue->query()->with(['artists', 'lyrics'])->where('slug', $slug)->firstOrFail();
        abort_unless($catalogue->isAvailable($music, $files), 404);

        $description = trim(strip_tags((string) $music->description));
        $description = $description !== '' ? mb_substr($description, 0, 155) : 'Explore '.$music->title.' in the SLmidi music library.';

        $publishedLyrics = $music->lyrics->where('status', 'published')->whereNotNull('rights_confirmed_at')->whereNotNull('rights_confirmed_by');

        return view('public.music.show', compact('music', 'description', 'publishedLyrics'));
    }

    public function genres(Request $request): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $categories = Category::query()->where('is_active', true)->with(['parent' => fn ($parent) => $parent->where('is_active', true)])->withCount(['songs as songs_count' => fn ($songs) => $songs
            ->where('music.status', 'published')
            ->whereNotNull('music.rights_confirmed_at')
            ->whereNotNull('music.rights_confirmed_by')
            ->where('music.midi_disk', 'private')
            ->whereNotNull('music.midi_path')])
            ->when($filters['q'] ?? null, function ($query, $search): void {
                $term = '%'.trim($search).'%';
                $query->where(fn ($match) => $match->where('name', 'like', $term)->orWhere('name_en', 'like', $term)->orWhere('name_si', 'like', $term)->orWhere('name_hi', 'like', $term));
            })->orderBy('sort_order')->orderBy('name')->paginate(36)->withQueryString();

        return view('public.genres.index', compact('categories', 'filters'));
    }

    public function genre(Category $category, Request $request, PublicMusicCatalogue $catalogue, MidiFileService $files): View
    {
        abort_unless($category->is_active, 404);
        $ids = collect($category->descendantIds())->push($category->id)->unique();
        $query = $catalogue->query()->whereHas('categories', fn ($related) => $related->whereIn('categories.id', $ids)->where('is_active', true));
        $music = $catalogue->paginateAvailable($query, $files, 24, max(1, $request->integer('page', 1)), $request->url(), $request->query());
        $breadcrumbs = collect($category->ancestors())->where('is_active', true)->values();

        return view('public.genres.show', compact('category', 'breadcrumbs', 'music'));
    }
}
