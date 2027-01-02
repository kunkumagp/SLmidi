<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\Category;
use App\Models\MidiImportItem;
use App\Models\Music;
use App\Services\MidiFileService;
use App\Services\MidiTextMetadataExtractor;
use App\Support\UniqueSlug;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Throwable;

class BulkMidiImportController extends Controller
{
    public function __construct(
        private readonly MidiFileService $files,
        private readonly MidiTextMetadataExtractor $metadata
    ) {}

    public function index(): View
    {
        $items = MidiImportItem::where('admin_id', auth()->id())
            ->with('artist')
            ->latest()
            ->paginate(30);
        $counts = MidiImportItem::where('admin_id', auth()->id())
            ->selectRaw('status,COUNT(*) total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $artists = Artist::query()->orderBy('name')->get(['id', 'name']);
        $categories = Category::query()->orderBy('name')->get(['id', 'name', 'name_en', 'name_si', 'name_hi', 'parent_id']);
        $byId = $categories->keyBy('id');
        foreach ($categories as $category) {
            $parts = [$category->name];
            $parent = $byId->get($category->parent_id);
            while ($parent) {
                array_unshift($parts, $parent->name);
                $parent = $byId->get($parent->parent_id);
            }
            $category->setAttribute('display_path', implode(' / ', $parts));
            $category->setAttribute('search_names', implode(' ', array_filter([$category->display_path, $category->name_si, $category->name_en, $category->name_hi])));
        }

        return view('admin.bulk-import.index', compact('items', 'counts', 'artists', 'categories'));
    }

    public function scan(Request $r): JsonResponse|RedirectResponse
    {
        $v = $r->validate([
            'midi_files' => ['required', 'array', 'min:1', 'max:25'],
            'midi_files.*' => [
                'required',
                'file',
                'max:'.config('slmidi.midi_max_kilobytes'),
                function ($attribute, $file, $fail) {
                    if (! ($file instanceof UploadedFile) || ! in_array(strtolower($file->getClientOriginalExtension()), ['mid', 'midi'], true)) {
                        $fail('Each file must have a .mid or .midi extension.');
                    }
                },
            ],
        ]);

        $new = 0;
        $dupes = 0;

        foreach ($v['midi_files'] as $file) {
            $hash = hash_file('sha256', $file->getRealPath());
            if (Music::where('midi_sha256', $hash)->exists()
                || MidiImportItem::where('admin_id', auth()->id())->where('sha256', $hash)->whereIn('status', ['pending', 'imported'])->exists()) {
                $dupes++;

                continue;
            }

            $name = basename(str_replace('\\', '/', $file->getClientOriginalName()));
            $stem = trim(pathinfo($name, PATHINFO_FILENAME));
            $parts = preg_split('/\s+(?:-|–|—|by)\s+/iu', $stem, 2);
            $title = count($parts) === 2 ? trim($parts[0]) : str_replace(['_', '-'], ' ', $stem);
            $artistName = count($parts) === 2 ? trim($parts[1]) : null;
            $artist = $artistName ? Artist::whereRaw('LOWER(name)=?', [mb_strtolower($artistName)])->first() : null;

            if (! $artist && count($parts) === 2) {
                $reverse = Artist::whereRaw('LOWER(name)=?', [mb_strtolower(trim($parts[0]))])->first();
                if ($reverse) {
                    $title = trim($parts[1]);
                    $artistName = $reverse->name;
                    $artist = $reverse;
                }
            }

            $evidence = [];
            try {
                $evidence = $this->metadata->extract($file->getRealPath());
            } catch (Throwable) {
                $evidence[] = 'MIDI structure or embedded metadata could not be parsed. File retained for manual review.';
            }

            $path = $file->storeAs('bulk-import/'.auth()->id(), bin2hex(random_bytes(16)).'.mid', 'private');
            if (! $path) {
                continue;
            }

            MidiImportItem::create([
                'admin_id' => auth()->id(),
                'temporary_path' => $path,
                'original_filename' => mb_substr($name, 0, 255),
                'sha256' => $hash,
                'title' => mb_substr($title, 0, 200),
                'artist_name' => $artistName,
                'matched_artist_id' => $artist?->id,
                'recognition_source' => $artist ? 'filename+existing_artist' : (count($parts) === 2 ? 'filename_pattern' : 'filename'),
                'recognition_confidence' => $artist ? 'medium' : 'low',
                'metadata_evidence' => $evidence ? implode(PHP_EOL, $evidence) : null,
                'status' => 'pending',
            ]);
            $new++;
        }

        $message = "$new MIDI file(s) scanned. $dupes duplicate(s) skipped.";

        if ($r->expectsJson()) {
            return response()->json(['success' => true, 'scanned' => $new, 'duplicates' => $dupes, 'message' => $message]);
        }

        return redirect()->route('admin.bulk-import.index')->with('success', $message);
    }

    public function import(Request $r): RedirectResponse
    {
        $v = $r->validate([
            'rights_confirmed' => ['required', 'accepted'],
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'default_category_ids' => ['nullable', 'array'],
            'default_category_ids.*' => ['integer', 'distinct', 'exists:categories,id'],
            'items.*.selected' => ['sometimes', 'boolean'],
            'items.*.title' => ['required_with:items.*.selected', 'string', 'max:200'],
            'items.*.artist_id' => ['nullable', 'integer', 'exists:artists,id'],
            'items.*.language' => ['nullable', 'in:si,en,hi'],
            'items.*.categories_present' => ['sometimes', 'accepted'],
            'items.*.category_ids' => ['nullable', 'array'],
            'items.*.category_ids.*' => ['integer', 'distinct', 'exists:categories,id'],
        ]);

        $selected = collect($v['items'])->filter(fn ($row) => ! empty($row['selected']));
        $validator = Validator::make(
            $selected->all(),
            [
                '*.title' => ['required', 'string', 'max:200'],
                '*.artist_id' => ['nullable', 'integer', 'exists:artists,id'],
                '*.language' => ['required', 'in:si,en,hi'],
                '*.category_ids' => ['nullable', 'array'],
                '*.category_ids.*' => ['integer', 'distinct', 'exists:categories,id'],
            ],
            [
                '*.language.required' => 'Choose a language for every selected song, or use Apply language to all.',
                '*.language.in' => 'Choose a valid language for every selected song.',
            ]
        );
        $validator->validate();

        $count = 0;

        $defaultCategoryIds = array_map('intval', $v['default_category_ids'] ?? []);
        foreach ($selected as $id => $row) {
            $item = MidiImportItem::where('admin_id', auth()->id())
                ->where('status', 'pending')
                ->find($id);

            if (! $item || ! Storage::disk('private')->exists($item->temporary_path)) {
                continue;
            }

            try {
                DB::transaction(function () use ($item, $row, $defaultCategoryIds, &$count) {
                    $artist = ! empty($row['artist_id'])
                        ? Artist::find($row['artist_id'])
                        : null;
                    $title = trim($row['title']);
                    $music = new Music([
                        'title' => $title,
                        'artist' => $artist?->name,
                        'language' => $row['language'],
                        'status' => 'draft',
                    ]);
                    $music->forceFill([
                        'slug' => UniqueSlug::generate($title, Music::class, null, 220),
                        'published_at' => null,
                    ])->save();

                    $temp = Storage::disk('private')->path($item->temporary_path);
                    $upload = new UploadedFile($temp, $item->original_filename, 'audio/midi', null, true);
                    $this->files->replace(
                        $music,
                        $upload,
                        auth()->user(),
                        ['title' => $title, 'artist' => $artist?->name, 'language' => $row['language'], 'status' => 'draft'],
                        ['published_at' => null],
                        true
                    );

                    if ($artist) {
                        $music->artists()->sync([$artist->id]);
                    }
                    $categoryIds = isset($row['categories_present']) ? array_map('intval', $row['category_ids'] ?? []) : $defaultCategoryIds;
                    $music->categories()->sync($categoryIds);

                    $item->update([
                        'status' => 'imported',
                        'music_id' => $music->id,
                        'error_message' => null,
                    ]);
                    Storage::disk('private')->delete($item->temporary_path);
                    $count++;
                });
            } catch (Throwable $e) {
                $item->update(['status' => 'failed', 'error_message' => 'Import failed. Scan the file again to retry.']);
                report($e);
            }
        }

        return redirect()->route('admin.bulk-import.index')->with('success', "$count MIDI file(s) imported as drafts.");
    }
}
