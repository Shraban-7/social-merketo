<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $notifications = Notification::where('user_id', $user->id)
            ->latest()
            ->paginate(15);

        foreach ($notifications as $notification) {
            $notification->has_read = 1;
            $notification->save();
        }

        Notification::clearCache($user->id);

        if(trim($user->user_type) == \App\Enums\UserType::ADVERTISER->value) {
            return view("advertiser.notification", compact("notifications"));
        }else{
            return view("admin.notification.index", compact("notifications"));
        }

    }

    public function count()
    {
        return apiResponse(['count' => Auth::user()->unreadNotificationCount]);
    }

    public function update(Request $request, Notification $notification)
    {
        $notification->has_read = $request->has_read;
        $notification->save();
        return redirect()->back()->with("success", "Notification set mark as read");
    }

    public function destroy(string $id)
    {
        //
    }
}
