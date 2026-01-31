<?php

namespace App\Http\Controllers\Publisher;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\PublisherChannel;
use App\Models\VideoContent;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::whereHas('publishers', function ($query) {
            return $query->where('publisher_id', auth()->id());
        })->latest('id')->paginate(15);

        return view('publisher.campaigns.index', compact('campaigns'));
    }

    public function show(Campaign $campaign)
    {
        $contents = VideoContent::where('publisher_id', auth()->id())
            ->where('campaign_id', $campaign->id)
            ->latest('id')
            ->get();

        $channels = PublisherChannel::where('user_id', auth()->id())->get();

        return view('publisher.campaigns.show', compact('campaign', 'contents', 'channels'));
    }
}
