<?php

namespace App\Http\Controllers\Admin\Catalogue;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMusicRequest;
use App\Http\Requests\Admin\UpdateMusicRequest;
use App\Models\Category;
use App\Models\Music;
use App\Services\MidiFileService;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Throwable;

class MusicController extends Controller
{
    public function __construct(private readonly MidiFileService $files)
    {
    }

    public function index(): View
    {
        $filters = request()->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'language' => ['nullable', Rule::in(['si', 'en', 'hi'])],
            'status' => ['nullable', Rule::in(['draft', 'published'])],
        ]);

        $music = Music::query()
            ->with('category')
            ->when($filters['q'] ?? null, function ($query, $search): void {
                $term = trim($search);
                $query->where(function ($nested) use ($term): void {
                    $nested->where('title', 'like', '%'.$term.'%')
                        ->orWhere('artist', 'like', '%'.$term.'%');
                });
            })
            ->when($filters['language'] ?? null, fn ($query, $language) => $query->where('language', $language))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest('id')->paginate(15)->withQueryString();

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
        $file = $data['midi_file'] ?? null;
        $status = $data['status'];

        if ($status === 'published' && ! $file) {
            return back()->withErrors(['status' => 'Upload a valid MIDI file and confirm redistribution rights before publishing.'])->withInput();
        }

        unset($data['midi_file'], $data['rights_confirmed'], $data['remove_midi']);
        $data['status'] = 'draft';

        $music = new Music($data);
        $music->forceFill([
            'slug' => UniqueSlug::generate($data['title'], Music::class, null, 220),
            'published_at' => null,
        ])->save();

        try {
            if ($file) {
                $this->files->replace(
                    $music,
                    $file,
                    $request->user(),
                    ['status' => $status],
                    ['published_at' => $status === 'published' ? now() : null],
                );
            }
        } catch (Throwable $exception) {
            Log::error('SLmidi could not complete a new music file upload.', [
                'music_id' => $music->getKey(),
                'exception' => $exception::class,
            ]);
            $this->files->deleteRecord($music);
            return back()->withErrors(['midi_file' => 'The MIDI file could not be saved. Please try again.'])->withInput();
        }

        return redirect()->route('admin.music.index')->with('success', 'Music record saved successfully.');
    }

    public function edit(Music $music): View
    {
        $categories = Category::query()->orderBy('name')->get();
        return view('admin.music.edit', compact('music', 'categories'));
    }

    public function update(UpdateMusicRequest $request, Music $music): RedirectResponse
    {
        $data = $request->validated();
        $file = $data['midi_file'] ?? null;
        $removeFile = (bool) ($data['remove_midi'] ?? false);
        $status = $data['status'];
        unset($data['midi_file'], $data['rights_confirmed'], $data['remove_midi']);

        $trusted = [
            'published_at' => $status === 'published' ? ($music->published_at ?? now()) : null,
        ];
        if ($music->title !== $data['title']) {
            $trusted['slug'] = UniqueSlug::generate($data['title'], Music::class, $music->id, 220);
        }

        if ($removeFile && $status === 'published') {
            return back()->withErrors(['remove_midi' => 'Unpublish this record before removing its MIDI file.'])->withInput();
        }

        if ($status === 'published') {
            $hasUpload = $file instanceof \Illuminate\Http\UploadedFile;
            $hasExistingFile = $this->files->hasValidPrivateFile($music)
                && $music->rights_confirmed_at && $music->rights_confirmed_by;
            if (! $hasUpload && ! $hasExistingFile) {
                return back()->withErrors(['status' => 'A valid private MIDI file and current rights confirmation are required before publishing.'])->withInput();
            }
        }

        try {
            if ($file) {
                $this->files->replace($music, $file, $request->user(), $data, $trusted);
            } elseif ($removeFile) {
                $this->files->remove($music, $data, $trusted);
            } else {
                $music->fill($data);
                if (! $music->forceFill($trusted)->save()) {
                    throw new \RuntimeException('The music metadata update was cancelled.');
                }
            }
        } catch (Throwable $exception) {
            Log::error('SLmidi could not update a music record or MIDI file.', [
                'music_id' => $music->getKey(),
                'exception' => $exception::class,
            ]);
            return back()->withErrors(['midi_file' => 'The music record could not be updated. The previous file has been retained.'])->withInput();
        }

        return redirect()->route('admin.music.index')->with('success', 'Music record updated successfully.');
    }

    public function destroy(Music $music): RedirectResponse
    {
        try {
            $this->files->deleteRecord($music);
        } catch (Throwable $exception) {
            Log::error('SLmidi could not delete a music record.', [
                'music_id' => $music->getKey(),
                'exception' => $exception::class,
            ]);
            return back()->withErrors(['music' => 'The music record could not be deleted.']);
        }

        return redirect()->route('admin.music.index')->with('success', 'Music record deleted successfully.');
    }
}
