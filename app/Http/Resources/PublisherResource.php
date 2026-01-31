<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublisherResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'image' => $this->avatar,
            'categories' => ContentCategoryResource::collection($this->whenLoaded('categories')),
            'followers_count' => $this->followers_count,
        ];
    }
}
