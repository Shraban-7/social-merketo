<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\PublisherChannel;
use App\Models\User;
use App\Models\VideoContent;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $campaigns = Campaign::get();

        $count = [
            'campaigns' => $campaigns->count(),
            'running_campaigns' => $campaigns->where('status', Campaign::RUNNING)->count(),
            'pending_campaigns' => $campaigns->where('status', Campaign::PENDING)->count(),
            'complete_campaigns' => $campaigns->where('status', Campaign::COMPLETED)->count(),
            'cancelled_campaigns' => $campaigns->where('status', Campaign::CANCELLED)->count(),
            'contents' => VideoContent::count(),
            'publishers' => User::publisher()->count(),
            'channels' => PublisherChannel::count(),
            'advertisers' => User::advertiser()->count(),
            'admins' => User::where('user_type', UserType::ADMIN->value)->count(),
        ];

        $campaigns = Campaign::latest('id')->limit(5)->get();

        return view('admin.dashboard', compact('count', 'campaigns'));
    }
}
