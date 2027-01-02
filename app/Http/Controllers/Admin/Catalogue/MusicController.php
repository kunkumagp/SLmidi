<?php

namespace App\Http\Controllers\Admin\Catalogue;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMusicRequest;
use App\Http\Requests\Admin\UpdateMusicRequest;
use App\Models\Artist;
use App\Models\Category;
use App\Models\Lyric;
use App\Models\Music;
use App\Services\MidiFileService;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class MusicController extends Controller
{
    public function __construct(private readonly MidiFileService $files) {}

    public function index(): View
    {
        $filters = request()->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'language' => ['nullable', Rule::in(['si', 'en', 'hi'])],
            'status' => ['nullable', Rule::in(['draft', 'active', 'published'])],
        ]);

        $music = Music::query()
            ->with(['categories.parent', 'artists'])
            ->when($filters['q'] ?? null, function ($query, $search): void {
                $term = trim($search);
                $query->where(function ($nested) use ($term): void {
                    $nested->where('title', 'like', '%'.$term.'%')
                        ->orWhere('artist', 'like', '%'.$term.'%')
                        ->orWhereHas('artists', fn ($artists) => $artists->where('name', 'like', '%'.$term.'%'));
                });
            })
            ->when($filters['language'] ?? null, fn ($query, $language) => $query->where('language', $language))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.music.index', compact('music'));
    }

    public function create(): View
    {
        return view('admin.music.create', ['music' => new Music, 'categories' => $this->categoryOptions(), 'artists' => Artist::orderBy('name')->get(), 'lyrics' => Lyric::orderBy('title')->get()]);
    }

    public function store(StoreMusicRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $file = $data['midi_file'] ?? null;
        $status = $data['status'];
        if ($status === 'published' && ! $file) {
            return back()->withErrors(['status' => 'Upload a valid MIDI file and confirm redistribution rights before publishing.'])->withInput();
        }
        $this->extractRelations($data);
        $data['status'] = 'draft';
        $music = new Music($data);
        $music->forceFill(['slug' => UniqueSlug::generate($data['title'], Music::class, null, 220), 'published_at' => null])->save();
        try {
            $this->syncRelations($music, $data);
            if ($file) {
                $this->files->replace($music, $file, $request->user(), array_merge($data, ['status' => $status]), ['published_at' => $status === 'published' ? now() : null]);
            } elseif ($status === 'active') {
                $music->forceFill(['status' => 'active'])->save();
            }
        } catch (Throwable $e) {
            Log::error('SLmidi music create failed', ['music_id' => $music->id, 'exception' => $e::class]);
            $this->files->deleteRecord($music);

            return back()->withErrors(['midi_file' => 'The music record could not be saved.'])->withInput();
        }

        return redirect()->route('admin.music.index')->with('success', 'Music record saved successfully.');
    }

    public function edit(Music $music): View
    {
        $music->load(['artists', 'lyrics', 'categories']);

        return view('admin.music.edit', ['music' => $music, 'categories' => $this->categoryOptions(), 'artists' => Artist::orderBy('name')->get(), 'lyrics' => Lyric::orderBy('title')->get()]);
    }

    private function categoryOptions(): Collection
    {
        $categories = Category::query()->orderBy('name')->get();
        $byId = $categories->keyBy('id');
        foreach ($categories as $category) {
            $parts = [$category->name];
            $parent = $byId->get($category->parent_id);
            $rootId = $category->id;
            while ($parent) {
                array_unshift($parts, $parent->name);
                $rootId = $parent->id;
                $parent = $byId->get($parent->parent_id);
            }
            $category->setAttribute('display_path', implode(' / ', $parts));
            $category->setAttribute('hierarchy_depth', count($parts) - 1);
            $category->setAttribute('root_id', $rootId);
        }

        return $categories;
    }

    public function update(UpdateMusicRequest $request, Music $music): RedirectResponse
    {
        $data = $request->validated();
        $file = $data['midi_file'] ?? null;
        $remove = (bool) ($data['remove_midi'] ?? false);
        $status = $data['status'];
        $this->extractRelations($data);
        $trusted = ['published_at' => $status === 'published' ? ($music->published_at ?? now()) : null];
        if ($music->title !== $data['title']) {
            $trusted['slug'] = UniqueSlug::generate($data['title'], Music::class, $music->id, 220);
        }
        if ($remove && $status === 'published') {
            return back()->withErrors(['remove_midi' => 'Unpublish before removing the MIDI file.'])->withInput();
        }
        if ($status === 'published' && ! ($file instanceof UploadedFile) && ! ($this->files->hasValidPrivateFile($music) && $music->rights_confirmed_at && $music->rights_confirmed_by)) {
            return back()->withErrors(['status' => 'A valid private MIDI file and rights confirmation are required.'])->withInput();
        }
        try {
            $this->syncRelations($music, $data);
            if ($file) {
                $this->files->replace($music, $file, $request->user(), $data, $trusted);
            } elseif ($remove) {
                $this->files->remove($music, $data, $trusted);
            } else {
                $music->fill($data);
                if (! $music->forceFill($trusted)->save()) {
                    throw new \RuntimeException('Music update cancelled.');
                }
            }
        } catch (Throwable $e) {
            Log::error('SLmidi music update failed', ['music_id' => $music->id, 'exception' => $e::class]);

            return back()->withErrors(['midi_file' => 'The music record could not be updated.'])->withInput();
        }

        return redirect()->route('admin.music.index')->with('success', 'Music record updated successfully.');
    }

    private function extractRelations(array &$data): void
    {
        $data['_artist_ids_present'] = isset($data['artist_ids_present']);
        $data['_artist_ids'] = $data['artist_ids'] ?? [];
        $data['_category_ids'] = $data['category_ids'] ?? [];
        $data['_lyric_ids'] = $data['lyric_ids'] ?? [];
        unset($data['artist_ids_present'],$data['artist_ids'],$data['category_ids'],$data['lyric_ids'],$data['remove_midi'],$data['rights_confirmed'],$data['midi_file']);
    }

    private function syncRelations(Music $music, array $data): void
    {
        $artistIds = $data['_artist_ids'];
        $categoryIds = $data['_category_ids'];
        $lyricIds = $data['_lyric_ids'];
        $music->artists()->sync($artistIds);
        $music->categories()->sync(array_unique(array_map('intval', $categoryIds)));
        $music->lyrics()->sync($lyricIds);
        $firstArtist = Artist::find($artistIds[0] ?? null);
        if (! $firstArtist && ! $data['_artist_ids_present'] && trim((string) ($data['artist'] ?? '')) !== '') {
            $name = trim($data['artist']);
            $firstArtist = Artist::firstOrCreate(['name' => $name], ['slug' => UniqueSlug::generate($name, Artist::class, null, 180)]);
            $music->artists()->syncWithoutDetaching([$firstArtist->id]);
        }
        $music->forceFill(['artist' => $firstArtist?->name])->save();
    }

    public function destroy(Music $music): RedirectResponse
    {
        try {
            $this->files->deleteRecord($music);
        } catch (Throwable $e) {
            Log::error('SLmidi music delete failed', ['music_id' => $music->id, 'exception' => $e::class]);

            return back()->withErrors(['music' => 'The music record could not be deleted.']);
        }

        return redirect()->route('admin.music.index')->with('success', 'Music record deleted successfully.');
    }
}
