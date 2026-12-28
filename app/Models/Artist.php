<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Artist extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    public function music(): BelongsToMany
    {
        return $this->belongsToMany(Music::class, 'artist_music');
    }

    public function lyrics(): BelongsToMany
    {
        return $this->belongsToMany(Lyric::class, 'artist_lyric');
    }
}
