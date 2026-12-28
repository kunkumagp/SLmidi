<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lyric extends Model
{
    protected $fillable = ['title', 'slug', 'language', 'body', 'status'];

    public function music(): BelongsToMany
    {
        return $this->belongsToMany(Music::class, 'lyric_music');
    }

    public function artists(): BelongsToMany
    {
        return $this->belongsToMany(Artist::class, 'artist_lyric');
    }
}
