<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\MidiFileService;
use App\Services\PublicMusicCatalogue;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(PublicMusicCatalogue $catalogue, MidiFileService $files): View
    {
        $recent = $catalogue->query()->limit(30)->get()
            ->filter(fn ($music) => $files->hasValidPrivateFile($music))
            ->take(6)
            ->values();

        $popular = $catalogue->query()->reorder()
            ->orderByDesc('download_count')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(30)
            ->get()
            ->filter(fn ($music) => $files->hasValidPrivateFile($music))
            ->take(6)
            ->values();

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.home', compact('recent', 'popular', 'categories'));
    }
}
