<?php

namespace App\\Http\\Controllers\\PublicSite;

use App\\Http\\Controllers\\Controller;
use App\\Models\\Category;
use App\\Models\\Music;
use App\\Services\\MidiFileService;
use Illuminate\\Http\\Request;
use Illuminate\\Validation\\Rule;
use Illuminate\\View\\View;

class MusicController extends Controller
{
    public function index(Request $request, MidiFileService $files): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'language' => ['nullable', Rule::in(['si', 'en', 'hi'])],
            'category' => ['nullable', 'string', 'max:180', 'exists:categories,slug'],
        ]);

        $query = Music::query()
            ->with('category')
            ->where('status', 'published')
            ->whereNotNull('rights_confirmed_at')
            ->whereNotNull('rights_confirmed_by')
            ->where('midi_disk', 'private')
            ->whereNotNull('midi_path')
            ->where(function ($query): void {
                $query->whereNull('category_id')
                    ->orWhereHas('category', fn ($category) => $category->where('is_active', true));
            })
            ->when($filters['q'] ?? null, function ($query, $search): void {
                $term = trim($search);
                $query->where(function ($nested) use ($term): void {
                    $nested->where('title', 'like', '%'.$term.'%')
                        ->orWhere('description', 'like', '%'.$term.'%');
                });
            })
            ->when($filters['language'] ?? null, fn ($query, $language) => $query->where('language', $language))
            ->when($filters['category'] ?? null, fn ($query, $slug) => $query->whereHas('category', fn ($category) => $category->where('slug', $slug)->where('is_active', true)))
            ->orderByDesc('published_at')->orderByDesc('id');

        $music = $query->paginate(12)->withQueryString();
        $music->setCollection($music->getCollection()->filter(fn (Music $item) => $files->hasValidPrivateFile($item))->values());
        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();

        return view('public.music.index', compact('music', 'categories', 'filters'));
    }

    public function show(string $slug, MidiFileService $files): View
    {
        $music = Music::query()
            ->with('category')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('rights_confirmed_at')
            ->whereNotNull('rights_confirmed_by')
            ->where('midi_disk', 'private')
            ->whereNotNull('midi_path')
            ->firstOrFail();

        abort_unless($music->category_id === null || $music->category?->is_active, 404);
        abort_unless($files->hasValidPrivateFile($music), 404);

        $description = trim(strip_tags((string) $music->description));
        $description = $description !== '' ? mb_substr($description, 0, 155) : 'Explore '.$music->title.' in the SLmidi music library.';

        return view('public.music.show', compact('music', 'description'));
    }
}
