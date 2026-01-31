<?php

namespace App\Models;

use App\Enums\UserType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Notification extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function scopeUnread($query)
    {
        return $query->where('has_read', 0);
    }

    public static function notifyAdmins($title ,$body)
    {
        $admins = User::where('user_type', UserType::ADMIN->value)->get();

        foreach($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title' => $title,
                'body' => $body,
            ]);
        }
    }

    public static function clearCache($user_id)
    {
        Cache::forget("unreadNotificationCount{$user_id}");
    }
}
