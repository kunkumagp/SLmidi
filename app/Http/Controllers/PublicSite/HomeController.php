<?php

namespace App\\Http\\Controllers\\PublicSite;

use App\\Http\\Controllers\\Controller;
use App\\Models\\Category;
use App\\Models\\Music;
use App\\Services\\MidiFileService;
use Illuminate\\View\\View;

class HomeController extends Controller
{
    public function __invoke(MidiFileService $files): View
    {
        $base = Music::query()
            ->where('status', 'published')
            ->whereNotNull('rights_confirmed_at')
            ->whereNotNull('rights_confirmed_by')
            ->where('midi_disk', 'private')
            ->whereNotNull('midi_path');

        $recent = (clone $base)->with('category')->orderByDesc('published_at')->orderByDesc('id')->limit(30)->get()
            ->filter(fn (Music $music) => $files->hasValidPrivateFile($music))->take(6)->values();

        $popular = (clone $base)->with('category')->orderByDesc('download_count')->orderByDesc('published_at')->limit(30)->get()
            ->filter(fn (Music $music) => $files->hasValidPrivateFile($music))->take(6)->values();

        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();

        return view('public.home', compact('recent', 'popular', 'categories'));
    }
}
