<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VideoContentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'platform' => $this->video_platform,
            'title' => $this->title,
            'thumbnail' => $this->thumbnail,
            'url' => $this->url,
            'views' => (string) $this->views,
            'fifteen_seconds_views' => (string) $this->fifteen_seconds_views,
            'likes' => (string) $this->likes,
            'comments' => (string) $this->comments,
        ];
    }
}
