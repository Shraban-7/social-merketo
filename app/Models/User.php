<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\UserType;
use Laravel\Sanctum\HasApiTokens;

use App\Traits\HasCommonAtributes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Cache;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasCommonAtributes, HasRoles;

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function scopeWhereUsername($query, $username)
    {
        return $query->where('username', $username);
    }

    public function scopeWhereEmail($query, $email)
    {
        return $query->where('email', $email);
    }

    public function scopeWhereType($query, $user_type)
    {
        return $query->where('user_type', $user_type);
    }

    public function scopeAdvertiser($query)
    {
        return $query->where('user_type', UserType::ADVERTISER->value);
    }

    public function scopePublisher($query)
    {
        return $query->where('user_type', UserType::PUBLISHER->value);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function categories()
    {
        return $this->belongsToMany(ContentCategory::class, 'publisher_category', 'publisher_id', 'category_id');
    }

    public function scopePopular($query)
    {
        $query->orderBy('followers_count', 'DESC');
    }

    public function totalFollowers(): Attribute
    {
        $followersCount = PublisherChannel::where('user_id', $this->id)->sum('followers_count');

        return Attribute::make(
            get: fn() => (int) $followersCount
        );
    }

    public function unreadNotificationCount(): Attribute
    {
        $count = Cache::remember("unreadNotificationCount{$this->id}", 3600, function(){
            return Notification::unread()->where('user_id', $this->id)->count();
        });

        return Attribute::make(
            get: fn() => (int) $count
        );
    }
}
