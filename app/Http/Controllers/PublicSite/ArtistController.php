<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Services\MidiFileService;
use App\Services\PublicMusicCatalogue;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class ArtistController extends Controller
{
    public function index(Request $request, MidiFileService $files, PublicMusicCatalogue $catalogue): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $query = Artist::query()
            ->with(['music' => fn ($music) => $music
                ->where('status', 'published')
                ->whereNotNull('rights_confirmed_at')
                ->whereNotNull('rights_confirmed_by')
                ->where('midi_disk', 'private')
                ->whereNotNull('midi_path')])
            ->orderBy('name');

        if ($search = trim((string) ($filters['q'] ?? ''))) {
            $query->where('name', 'like', '%'.$search.'%');
        }

        $available = $query->get()->map(function (Artist $artist) use ($files, $catalogue): Artist {
            $tracks = $artist->music->filter(fn ($song) => $catalogue->isAvailable($song, $files))->values();
            $artist->setRelation('music', $tracks);
            $artist->setAttribute('music_count', $tracks->count());
            return $artist;
        })->filter(fn (Artist $artist) => $artist->music_count > 0)->values();

        $perPage = 24;
        $page = max(1, $request->integer('page', 1));
        $artists = new LengthAwarePaginator(
            $available->forPage($page, $perPage)->values(),
            $available->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('public.artists.index', compact('artists'));
    }

    public function show(Artist $artist, MidiFileService $files, PublicMusicCatalogue $catalogue): View
    {
        $artist->load([
            'music' => fn ($music) => $music
                ->where('status', 'published')
                ->whereNotNull('rights_confirmed_at')
                ->whereNotNull('rights_confirmed_by')
                ->where('midi_disk', 'private')
                ->whereNotNull('midi_path')
                ->with('category')
                ->orderBy('title'),
            'lyrics' => fn ($lyrics) => $lyrics
                ->where('status', 'published')
                ->whereNotNull('rights_confirmed_at')
                ->whereNotNull('rights_confirmed_by')
                ->orderBy('title'),
        ]);
        $artist->setRelation('music', $artist->music->filter(fn ($song) => $catalogue->isAvailable($song, $files))->values());

        return view('public.artists.show', compact('artist'));
    }
}
