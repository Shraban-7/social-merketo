<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CampaignFileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'filename' => $this->filename,
            'file_type' => $this->file_type,
            'src' => storage_url($this->src),
        ];
    }
}
