<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;

class Music extends Model
{
    use HasFactory;

    protected $table = 'music';

    // File paths, storage metadata, publication timestamps and counters are assigned only by trusted application code.
    protected $fillable = ['category_id', 'title', 'language', 'description', 'status'];

    protected function casts(): array
    {
        return [
            'midi_size_bytes' => 'integer',
            'download_count' => 'integer',
            'published_at' => 'datetime',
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
}
