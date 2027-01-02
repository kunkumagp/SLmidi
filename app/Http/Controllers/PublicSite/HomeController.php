<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Music;
use App\Services\MidiFileService;
use App\Services\PublicMusicCatalogue;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(PublicMusicCatalogue $catalogue, MidiFileService $files): View
    {
        $recent = $catalogue->query()->limit(30)->get()
            ->filter(fn ($music) => $catalogue->isPublic($music, $files))
            ->take(6)
            ->values();

        $popular = $catalogue->query()->reorder()
            ->orderByDesc('download_count')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(30)
            ->get()
            ->filter(fn ($music) => $catalogue->isPublic($music, $files))
            ->take(6)
            ->values();

        $categories = Category::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $artists = $catalogue->query()
            ->whereNotNull('artist')
            ->where('artist', '<>', '')
            ->limit(40)
            ->get()
            ->filter(fn (Music $music): bool => $catalogue->isPublic($music, $files))
            ->pluck('artist')
            ->unique()
            ->take(4)
            ->values();

        return view('public.home', compact('recent', 'popular', 'categories', 'artists'));
    }
}
