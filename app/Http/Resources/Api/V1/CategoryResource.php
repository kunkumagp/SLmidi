<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'localized_names' => [
                'si' => $this->name_si,
                'en' => $this->name_en,
                'hi' => $this->name_hi,
            ],
            'description' => $this->description,
        ];
    }
}
