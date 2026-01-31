<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CampaignListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tracking_id' => $this->tracking_id,
            'name' => $this->name,
            'status' => $this->statusName,
            'remaining_days' => $this->remainingDays,
            'completion_rate' => $this->progress
        ];
    }
}
