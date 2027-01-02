<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MusicResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'language' => $this->language,
            'description' => $this->description,
            'category' => $this->categories->isNotEmpty() ? CategoryResource::make($this->categories->first()) : null,
            'categories' => CategoryResource::collection($this->categories),
            'download_count' => (int) $this->download_count,
            'published_at' => $this->published_at?->toISOString(),
            'links' => [
                'self' => url('/api/v1/music/'.$this->slug),
                'download' => route('music.download', $this->slug),
            ],
        ];
    }
}
