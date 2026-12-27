<?php

namespace App\Http\Controllers\Downloads;

use App\Http\Controllers\Controller;
use App\Models\Music;
use App\Services\MidiFileService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DownloadController extends Controller
{
    public function __invoke(Music $music, MidiFileService $files)
    {
        if ($music->status !== 'published' || ! $music->rights_confirmed_at || ! $music->rights_confirmed_by) {
            abort(404);
        }

        $path = $files->absolutePrivatePath($music);
        if (! $path || ! is_file($path) || ! is_readable($path)) {
            Log::warning('SLmidi published music file is unavailable.', ['music_id' => $music->getKey()]);
            abort(404);
        }

        DB::transaction(function () use ($music): void {
            $locked = Music::query()->lockForUpdate()->findOrFail($music->getKey());
            if ($locked->status !== 'published' || ! $locked->rights_confirmed_at || ! $locked->rights_confirmed_by) {
                abort(404);
            }

            $locked->increment('download_count');
            $locked->downloadEvents()->create(['downloaded_at' => now()]);
        });

        return response()->download($path, $files->downloadFilename($music), [
            'Content-Type' => 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
