<?php

namespace App\\Http\\Controllers\\Admin\\Catalogue;

use App\\Http\\Controllers\\Controller;
use App\\Http\\Requests\\Admin\\StoreMusicRequest;
use App\\Http\\Requests\\Admin\\UpdateMusicRequest;
use App\\Models\\Category;
use App\\Models\\Music;
use App\\Support\\UniqueSlug;
use Illuminate\\Http\\RedirectResponse;
use Illuminate\\Support\\Facades\\Storage;
use Illuminate\\View\\View;
use Illuminate\\Validation\\Rule;

class MusicController extends Controller
{
    public function index(): View
    {
        $filters = request()->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'language' => ['nullable', Rule::in(['si', 'en', 'hi'])],
            'status' => ['nullable', Rule::in(['draft', 'published'])],
        ]);

        $music = Music::query()
            ->with('category')
            ->when($filters['q'] ?? null, fn ($query, $search) => $query->where('title', 'like', '%'.trim($search).'%'))
            ->when($filters['language'] ?? null, fn ($query, $language) => $query->where('language', $language))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.music.index', compact('music'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.music.create', ['music' => new Music(), 'categories' => $categories]);
    }

    public function store(StoreMusicRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($data['status'] === 'published') {
            return back()->withErrors(['status' => 'A verified private MIDI file is required before publishing. File upload and rights confirmation are part of Phase 5.'])->withInput();
        }

        $music = new Music($data);
        $music->forceFill([
            'slug' => UniqueSlug::generate($data['title'], Music::class, null, 220),
            'published_at' => null,
        ])->save();

        return redirect()->route('admin.music.index')->with('success', 'Music record created as a draft.');
    }

    public function edit(Music $music): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.music.edit', compact('music', 'categories'));
    }

    public function update(UpdateMusicRequest $request, Music $music): RedirectResponse
    {
        $data = $request->validated();

        if ($data['status'] === 'published') {
            $disk = $music->midi_disk ?: 'private';
            if ($disk !== 'private' || ! $music->midi_path || ! Storage::disk('private')->exists($music->midi_path)) {
                return back()->withErrors(['status' => 'A verified private MIDI file is required before publishing. File upload and rights confirmation are part of Phase 5.'])->withInput();
            }
        }

        $trusted = [
            'published_at' => $data['status'] === 'published'
                ? ($music->published_at ?? now())
                : null,
        ];

        if ($music->title !== $data['title']) {
            $trusted['slug'] = UniqueSlug::generate($data['title'], Music::class, $music->id, 220);
        }

        $music->fill($data);
        $music->forceFill($trusted)->save();

        return redirect()->route('admin.music.index')->with('success', 'Music record updated successfully.');
    }

    public function destroy(Music $music): RedirectResponse
    {
        $music->delete();

        return redirect()->route('admin.music.index')->with('success', 'Music record deleted successfully.');
    }
}
