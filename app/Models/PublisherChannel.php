<?php

namespace App\Models;

use App\Enums\PlatformType;
use App\Traits\HasCommonAtributes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PublisherChannel extends Model
{
    use HasFactory, HasCommonAtributes;

    protected $guarded = ['id'];

    protected $casts = [
        'platform' => PlatformType::class,
        'token_expires_at' => 'datetime',
        'token_updated_at' => 'datetime',
    ];

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function manager_account(): BelongsTo
    {
        return $this->belongsTo(FacebookManagerAccount::class, 'manager_account_id');
    }

    public function video_contents(): HasMany
    {
        return $this->hasMany(VideoContent::class);
    }

    public function scopeExpired($query)
    {
        $query->whereDate('token_expires_at', '<', now())
            ->orWhere('token_expires_at', '=',  null)
            ->orWhere('page_access_token_long', '=', null);
    }

    public function scopePopular($query)
    {
        $query->orderBy('followers_count', 'DESC');
    }

    public function tokenExpired(): Attribute
    {
        $expired = true;
        
        if($this->token_expires_at != null && $this->token_expires_at > now())  {
            $expired = false;
        }

        return Attribute::make(
            get: fn() => $expired
        );
    }
}
