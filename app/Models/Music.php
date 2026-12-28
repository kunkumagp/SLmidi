<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Music extends Model
{
    use HasFactory;

    protected $table = 'music';

    protected $fillable = ['category_id', 'title', 'artist', 'language', 'description', 'status', 'musical_key', 'musical_mode', 'bpm', 'duration_seconds', 'time_signature'];

    protected function casts(): array
    {
        return [
            'midi_size_bytes' => 'integer',
            'download_count' => 'integer',
            'published_at' => 'datetime',
            'rights_confirmed_at' => 'datetime',
            'midi_uploaded_at' => 'datetime',
            'tempo_changes' => 'array',
            'parsed_tempo_changes' => 'array',
            'bpm' => 'decimal:3',
            'parsed_bpm' => 'decimal:3',
            'duration_seconds' => 'decimal:3',
            'parsed_duration_seconds' => 'decimal:3',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function downloadEvents(): HasMany
    {
        return $this->hasMany(DownloadEvent::class);
    }

    public function rightsConfirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rights_confirmed_by');
    }

    public function artists(): BelongsToMany
    {
        return $this->belongsToMany(Artist::class, 'artist_music');
    }

    public function lyrics(): BelongsToMany
    {
        return $this->belongsToMany(Lyric::class, 'lyric_music');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_music');
    }
}
