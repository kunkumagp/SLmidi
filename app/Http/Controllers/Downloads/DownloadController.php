<?php

namespace App\Http\Controllers\Downloads;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Music;
use App\Services\MidiFileService;
use App\Services\PublicMusicCatalogue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DownloadController extends Controller
{
    public function __invoke(Music $music, MidiFileService $files, PublicMusicCatalogue $catalogue)
    {
        $download = DB::transaction(function () use ($music, $files, $catalogue): array {
            $locked = Music::query()->lockForUpdate()->findOrFail($music->getKey());

            if ($locked->category_id !== null) {
                $category = Category::query()->lockForUpdate()->find($locked->category_id);
                $locked->setRelation('category', $category);
            }

            abort_unless($catalogue->isDownloadable($locked, $files), 404);

            $path = $files->absolutePrivatePath($locked);
            if (! $path || ! is_file($path) || ! is_readable($path)) {
                Log::warning('SLmidi published music file is unavailable.', ['music_id' => $locked->getKey()]);
                abort(404);
            }

            $locked->increment('download_count');
            $locked->downloadEvents()->create(['downloaded_at' => now()]);

            return [
                'path' => $path,
                'filename' => $files->downloadFilename($locked),
            ];
        });

        return response()->download($download['path'], $download['filename'], [
            'Content-Type' => 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
