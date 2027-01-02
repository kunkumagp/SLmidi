<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MidiImportItem extends Model
{
    protected $fillable = ['admin_id', 'temporary_path', 'original_filename', 'sha256', 'title', 'artist_name', 'matched_artist_id', 'language', 'recognition_source', 'recognition_confidence', 'metadata_evidence', 'status', 'music_id', 'error_message'];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function artist(): BelongsTo
    {
        return $this->belongsTo(Artist::class, 'matched_artist_id');
    }

    public function music(): BelongsTo
    {
        return $this->belongsTo(Music::class);
    }
}
