<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'username' => $this->username,
            'organization_name' => $this->organization_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'image' => storage_url(is_null($this->image) ? 'images/avatar.png' : $this->image),
        ];
    }
}
