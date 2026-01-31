<?php

namespace App\Http\Controllers\Publisher;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\PublisherChannel;
use App\Models\User;
use App\Models\VideoContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $user_id = auth()->id();

        $campaign_ids = DB::table('campaign_publisher')->where('publisher_id', $user_id)->pluck('campaign_id')->toArray();
        $channel_ids = PublisherChannel::where('user_id', $user_id)->pluck('id')->toArray();
        $all_contents = VideoContent::where('status', 1)->where('publisher_id', $user_id)->get();
        $contents = VideoContent::where('status', 1)->where('publisher_id', $user_id)->latest('id')->limit(10)->get();

        $campaigns = Campaign::notDeleted()->whereIn('id', $campaign_ids)->get();

        $count = [
            'campaigns' => $campaigns->count(),
            'contents' => $all_contents->count(),
            'channels' => count($channel_ids),
            'likes' => $all_contents->sum('likes'),
            'comments' => $all_contents->sum('comments'),
            'views' => $all_contents->sum('views'),
        ];

        return view('publisher.dashboard', compact('count', 'campaigns', 'contents'));
    }
}
