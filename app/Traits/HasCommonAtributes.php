<?php

namespace App\Traits;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Models\User;

trait HasCommonAtributes {
    
    public function created_by()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function updated_by()
    {
        return $this->belongsTo(User::class, 'updater_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function avatar(): Attribute
    {
        return Attribute::make(
            get: fn() => is_null($this->attributes['image']) ? storage_url('images/avatar.png') : storage_url($this->attributes['image'])
        );
    }   
    public function statusName(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->is_active == 1 ? 'Active' : 'Inactive'
        );
    }
}