<?php

namespace App\Http\Controllers\Publisher;

use App\Models\User;
use App\Enums\UserType;
use App\Models\Campaign;
use App\Models\Notification;
use App\Models\VideoContent;
use Illuminate\Http\Request;
use App\Models\VideoContentLog;
use App\Models\PublisherChannel;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ContentController extends Controller
{
    public function index()
    {
        $contents = VideoContent::with('campaign')->where('publisher_id', auth()->id())->latest('id')->get();

        return view('publisher.contents.index', compact('contents'));
    }

    public function store(Campaign $campaign, Request $request)
    {
        $request->validate([
            'channel_id' => 'required',
            'title' => 'required',
            'video_id' => 'required',
            'url' => 'required',
        ]);

        $duplicateContent = VideoContent::where([
            'campaign_id' => $campaign->id,
            'video_id' => $request->video_id,
            'url' => $request->url,
        ])->first();

        if ($duplicateContent) {
            return redirect()->back()->with('error', 'This content already added!');
        }

        $channel = PublisherChannel::find($request->channel_id);

        $content = VideoContent::create([
            'url' => $request->url,
            'campaign_id' => $campaign->id,
            'publisher_id' => auth()->id(),
            'advertiser_id' => $campaign->user_id,
            'publisher_channel_id' => $request->channel_id,
            'title' => $request->title,
            'video_id' => $request->video_id,
            'creator_id' => auth()->id(),
            'video_platform' => $channel->platform->value,
        ]);

        $user = Auth::user();

        Notification::notifyAdmins(
            'New Content Added!',
            "{$user->name} added new content."
        );

        return redirect()->back()->with('success', 'Content added successfully');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'url' => 'required',
            'title' => 'required|string',
            'video_id' => 'required',
            'views' => 'nullable|integer|min:0',
            'fifteen_seconds_views' => 'nullable|integer|min:0',
            'likes' => 'nullable|integer|min:0',
            'comments' => 'nullable|integer|min:0',
        ]);

        $content = VideoContent::findOrFail($request->id);

        $campaign = Campaign::find($content->campaign_id);

        $views = trim($request->views ?? $content->views);
        $unique_views = trim($request->unique_views ?? $content->unique_views);
        $complete_views = trim($request->complete_views ?? $content->complete_views);
        $fifteen_seconds_views = trim($request->fifteen_seconds_views ?? $content->fifteen_seconds_views);
        $likes = trim($request->likes ?? $content->likes);
        $comments = trim($request->comments ?? $content->comments);
        $impressions = $request->impressions ?? $content->impressions;

        $video_content_log = VideoContentLog::create([
            'campaign_id' => $content->campaign_id,
            'video_content_id' => $content->id ?? 0,
            'views' => $views ?? 0,
            'unique_views' => $unique_views,
            'impressions' => $impressions,
            'complete_views' => $complete_views,
            'fifteen_seconds_views' => $fifteen_seconds_views,
            'likes' => $likes ?? 0,
            'comments' => $comments ?? 0,
        ]);

        $title    = trim($request->title);
        $url      = trim($request->url);
        $video_id = trim($request->video_id);

        $content->update([
            'url' => $url,
            'title' => $title,
            'video_id' => $video_id,
            'views' => $views,
            'unique_views' => $unique_views,
            'impressions' => $impressions,
            'complete_views' => $complete_views,
            'fifteen_seconds_views' => $fifteen_seconds_views,
            'likes' => $likes,
            'comments' => $comments,
        ]);

        $campaign->updateAnalytics();

        return redirect()->back()->with('success', 'Content update successfully');
    }

    public function delete(Request $request)
    {
        $content     = VideoContent::findOrFail($request->id);
        $content_log = VideoContentLog::where('video_content_id', $content->id);
        if ($content_log->count() > 0) {
            $content_log->delete();
        }

        $campaign = Campaign::find($content->campaign_id);

        $content->delete();

        $user = Auth::user();

        Notification::notifyAdmins(
            'Content Removed!',
            "{$user->name} removed a content."
        );

        $campaign->updateAnalytics();

        return redirect()->back()->with('success', 'Content delete successfully');
    }
}
