<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CampaignResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $price = is_null($this->price) ? "" : moneyFormat($this->price);
        
        return [
            'id' => $this->id,
            'tracking_id' => $this->tracking_id,
            'name' => $this->name,
            'package_name' => $this->package_name,
            'target' => format_number($this->target_views) . ' Views',
            'price' => $price,
            'description' => $this->description,
            'negative_keywords' => $this->negative_keywords,

            'start_date' => $this->start_date->format('Y-m-d'),
            'expires_at' => is_null($this->end_date) ? '' : Carbon::parse($this->end_date)->format('Y-m-d'),

            'publishers_count' => $this->whenCounted('publishers'),
            'youtube_video_count' => $this->whenCounted('approved_yt_contents'),
            'facebook_video_ccount' => $this->whenCounted('approved_fb_contents'),

            'status' => $this->statusName,

            'publishers' => PublisherResource::collection($this->whenLoaded('publishers')),

            'files' => CampaignFileResource::collection($this->whenLoaded('files')),
            'regions' => CampaignRegionResource::collection($this->whenLoaded('regions')),

            'daily_views' => $this->dailyViews(),
            'insights' => $this->insights,

            'download_links' => array(
                'campaign' => route('campaigns.downloadCampaignReport', $this->id),
                'contents' => route('campaigns.downloadReport', $this->id),
            ),
        ];
    }
}
