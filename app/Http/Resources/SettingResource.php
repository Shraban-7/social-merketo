<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'app_name' => $this->app_name,
            'logo' => storage_url($this->logo),
            'app_version' => $this->app_version,
            'maintenance_mode' => $this->maintenance_mode,
            'maintenance_text' => $this->maintenance_text,
        ];
    }
}
