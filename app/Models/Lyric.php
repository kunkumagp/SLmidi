<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lyric extends Model
{
    protected $fillable = ['title', 'slug', 'language', 'body', 'status', 'rights_confirmed_at', 'rights_confirmed_by'];

    protected function casts(): array
    {
        return ['rights_confirmed_at' => 'datetime'];
    }

    public function rightsConfirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rights_confirmed_by');
    }

    public function music(): BelongsToMany
    {
        return $this->belongsToMany(Music::class, 'lyric_music');
    }

    public function artists(): BelongsToMany
    {
        return $this->belongsToMany(Artist::class, 'artist_lyric');
    }
}
