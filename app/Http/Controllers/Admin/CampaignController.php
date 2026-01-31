<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PlatformType;
use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Package;
use App\Models\PublisherChannel;
use App\Models\Region;
use App\Models\User;
use App\Models\VideoContent;
use App\Models\VideoContentLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CampaignController extends Controller
{
    public function index(Request $request)
    {
        $is_pending = Campaign::PENDING;
        $is_running = Campaign::RUNNING;
        $is_cancelled = Campaign::CANCELLED;
        $is_approve = Campaign::APPROVED;
        $is_completed = Campaign::COMPLETED;

        $tracking_id = $request->input('tracking_id');
        $campaign_name = $request->input('name');
        $package = $request->input('package');
        $status = $request->input('status');

        $query = Campaign::with('advertiser', 'package');

        if ($tracking_id) {
            $query->where('tracking_id', 'LIKE', '%' . $tracking_id . '%');
        }

        if ($campaign_name) {
            $query->where('name', 'LIKE', '%' . $campaign_name . '%');
        }

        if ($package) {
            $query->where('package_id', $package);
        }

        if (! is_null($status) && $status !== '') {
            $query->where('status', $status);
        }

        $campaigns = $query->latest('id')->paginate(15);

        $packages = Package::all();

        return view('admin.campaigns.index', compact('campaigns', 'packages', 'is_pending', 'is_running', 'is_cancelled', 'is_approve', 'is_completed'));
    }

    public function show(Campaign $campaign)
    {
        $campaign->load('categories', 'files', 'age_groups');

        $regions                = Region::all();
        $campaign_publishers    = DB::table('campaign_publisher')->where('campaign_id', $campaign->id)->get();
        $publisher_ids          = $campaign_publishers->pluck('publisher_id');
        $selected_publishers    = User::publisher()->with('categories')->whereIn('id', $publisher_ids)->get();
        $publishers             = User::publisher()->with('categories')->get();
        $video_content_facebook = VideoContent::where('campaign_id', $campaign->id)->where('video_platform', 'facebook')->count();
        $video_content_youtube  = VideoContent::where('campaign_id', $campaign->id)->where('video_platform', 'youtube')->count();

        if ($campaign->start_date <= Carbon::today() && $campaign->status != Campaign::RUNNING && $campaign->status == Campaign::APPROVED) {
            $campaign->status = Campaign::RUNNING;
            $campaign->save();
        }

        if ($campaign->age_groups->count() == 0) {
            $campaign->attachAgeGroups();
        }

        //$campaign->fetchVideoData();

        $widgets = Campaign::getWidgets($campaign->user_id, $campaign->id);

        return view('admin.campaigns.show', compact('campaign', 'publishers', 'selected_publishers', 'regions', 'video_content_youtube', 'video_content_facebook', 'widgets'));
    }

    public function complete(Campaign $campaign)
    {
        $campaign->status = Campaign::COMPLETED;
        $campaign->save();
        return redirect()->back()->with('success', 'Campaign completed successfully');
    }

    public function delete(Campaign $campaign)
    {
        $campaign->deleteForever($campaign->id);

        return redirect()->route('admin.campaigns.index')->with('success', 'Campaign delete successfully');
    }

    public function report(Campaign $campaign)
    {
        return view('admin.campaigns.report', compact('campaign'));
    }

    public function addPublisher(Request $request, Campaign $campaign)
    {
        $current_publisher_ids = $campaign->publishers->pluck('id')->toArray();
        $updated_publisher_ids = $request->input('publisher_ids', []);
        $campaign->publishers()->sync($updated_publisher_ids);
        $new_publisher_ids = array_diff($updated_publisher_ids, $current_publisher_ids);

        foreach ($new_publisher_ids as $publisher_id) {
            $publisher = User::find($publisher_id);

            if ($publisher) {
                notify(
                    $publisher->id,
                    'New Campaign',
                    "You have been added to the campaign: {$campaign->name}."
                );
            }
        }

        return redirect()->route('admin.campaigns.show', $campaign->id)
            ->with('success', 'Publishers updated for the campaign.');
    }

    public function contents(Campaign $campaign)
    {
        $platform = request()->query('platform');
        $sort = request()->query('sort');

        $publisher_ids = DB::table('campaign_publisher')
            ->where('campaign_id', $campaign->id)
            ->pluck('publisher_id');

        $publishers = User::publisher()->whereIn('id', $publisher_ids)->get();

        $channels = PublisherChannel::whereIn('user_id', $publisher_ids)->get();

        $video_contents = VideoContent::with('publisher_channel')
            ->where('campaign_id', $campaign->id)
            ->when($platform, function ($query, $platform) {
                return $query->where('video_platform', $platform);
            })
            ->when($sort, function ($query, $sort) {
                if ($sort === 'views_asc') {
                    return $query->orderBy('views', 'asc');
                } elseif ($sort === 'views_desc') {
                    return $query->orderBy('views', 'desc');
                }
                return $query;
            }, function ($query) {
                return $query->orderBy('views', 'desc');
            })
            ->get();

        return view('admin.campaigns.contents', compact('campaign', 'publishers', 'channels', 'video_contents'));
    }

    public function downloadContentTable(Campaign $campaign)
    {
        $publisher_ids = DB::table('campaign_publisher')
            ->where('campaign_id', $campaign->id)
            ->pluck('publisher_id');

        $publishers = User::publisher()
            ->whereIn('id', $publisher_ids)
            ->get();

        $channels = PublisherChannel::whereIn('user_id', $publisher_ids)->get();

        $video_contents = VideoContent::with('publisher_channel')
            ->where('campaign_id', $campaign->id)
            ->orderBy('views', 'desc')
            ->get();

        return view('admin.campaigns.download_table', compact('campaign', 'publishers', 'channels', 'video_contents'));
    }

    public function addContents(Request $request, Campaign $campaign)
    {
        $data = $request->validate([
            'url'                  => 'required',
            'publisher_channel_id' => 'required',
            'title'                => 'required|string',
            'video_id'             => 'required',
            'video_platform'       => 'required|string',
        ]);

        $advertiser = User::advertiser()->where('id', $campaign->user_id)->first();

        $channel = PublisherChannel::where('id', $request->publisher_channel_id)->first();

        $publisher = User::publisher()->where('id', $channel->user_id)->first();

        $title    = trim($request->title);
        $url      = trim($request->url);
        $video_id = trim($request->video_id);

        $duplicate = VideoContent::where([
            'campaign_id' => $request->campaign_id,
            'video_id'    => $video_id,
        ])->first();

        if ($duplicate) {
            return redirect()->back()->with('error', 'Already added this content!');
        }

        $content = VideoContent::create([
            'url'                   => $url,
            'campaign_id'           => $campaign->id,
            'publisher_id'          => $publisher->id,
            'advertiser_id'         => $advertiser->id,
            'publisher_channel_id'  => $request->publisher_channel_id,
            'title'                 => $title,
            'video_id'              => $request->video_id,
            'video_platform'        => $channel->platform,
            'views'                 => $request->views ?? 0,
            'unique_views'          => $request->unique_views ?? 0,
            'complete_views'        => $request->complete_views ?? 0,
            'fifteen_seconds_views' => $request->fifteen_seconds_views ?? 0,
            'impressions'           => $request->impressions ?? 0,
            'likes'                 => $request->likes ?? 0,
            'comments'              => $request->comments ?? 0,
            'creator_id'            => auth()->id(),
            'status'                => 1,
        ]);

        if ($content->video_platform == PlatformType::FACEBOOK->value) {
            $content->syncFacebook();
        }

        if ($content->video_platform == PlatformType::YOUTUBE->value) {
            $content->syncYoutube();
        }

        $campaign->updateAnalytics();

        notify(
            $campaign->user_id,
            'New Content',
            "{$campaign->name} has a new content."
        );

        return redirect()->back()->with('success', 'Video content add successfully');
    }

    public function updateContents(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:video_contents,id',
            'url' => 'required',
            'title' => 'required|string',
            'video_id' => 'required',
            'views' => 'nullable|numeric|min:0',
            'impressions' => 'nullable|numeric|min:0',
            'unique_views' => 'nullable|numeric|min:0',
            'complete_views' => 'nullable|numeric|min:0',
            'fifteen_seconds_views' => 'nullable|numeric|min:0',
            'likes' => 'nullable|numeric|min:0',
            'comments' => 'nullable|numeric|min:0',
        ]);

        $content = VideoContent::find($request->id);

        $fetchApi = false;
        $video_id = trim($request->video_id);
        if ($content->video_id != $video_id) {
            $fetchApi = false;
        }

        $content->url = trim($request->url);
        $content->title = trim($request->title);
        $content->video_id = $video_id;
        $content->views = $request->views ?? 0;
        $content->fifteen_seconds_views = $request->fifteen_seconds_views ?? 0;
        $content->likes = $request->likes ?? 0;
        $content->comments = $request->comments ?? 0;
        $content->unique_views = $request->unique_views ?? 0;
        $content->complete_views = $request->complete_views ?? 0;
        $content->impressions = $request->impressions ?? 0;
        $content->save();

        VideoContentLog::create([
            'campaign_id' => $content->campaign_id,
            'video_content_id' => $content->id,
            'views' => $request->views ?? 0,
            'unique_views' => $request->unique_views ?? 0,
            'impressions' => $request->impressions ?? 0,
            'complete_views' => $request->complete_views ?? 0,
            'fifteen_seconds_views' => $request->fifteen_seconds_views ?? 0,
            'likes' => $request->likes ?? 0,
            'comments' => $request->comments ?? 0,
        ]);

        if ($fetchApi) {
            if ($content->video_platform == PlatformType::FACEBOOK->value) {
                $content->syncFacebook();
            }

            if ($content->video_platform == PlatformType::YOUTUBE->value) {
                $content->syncYoutube();
            }
        }

        $campaign = Campaign::find($content->campaign_id);
        $campaign->updateAnalytics();

        return redirect()->back()->with('success', 'Content update successfully');
    }

    public function deleteContents(Request $request)
    {
        $content = VideoContent::findOrFail($request->id);
        $content_log = VideoContentLog::where('video_content_id', $content->id);
        if ($content_log->count() > 0) {
            $content_log->delete();
        }

        $campaign = Campaign::find($content->campaign_id);

        $publisher = User::publisher()->where('id', $content->publisher_id)->first();

        $content_title = $content->title;

        $content->delete();

        notify(
            $publisher->id,
            'Content Removed!',
            "Your content: '{$content_title}', has been removed by admin."
        );

        $campaign->updateAnalytics();

        return redirect()->back()->with('warning', 'Content delete successfully');
    }

    public function approveContents(Request $request)
    {
        $content = VideoContent::findOrFail($request->id);
        $content->status = 1;
        $content->save();

        if ($content->video_platform == PlatformType::FACEBOOK->value) {
            $content->syncFacebook();
        }

        if ($content->video_platform == PlatformType::YOUTUBE->value) {
            $content->syncYoutube();
        }

        $content->campaign->updateAnalytics();

        if ($content->status == 1) {
            notify(
                $content->publisher_id,
                'Content Approved!',
                "Your content: '{$content->title}', has been approved."
            );

            notify(
                $content->campaign->user_id,
                'New Content',
                "{$content->campaign->name} has a new content."
            );
        }

        return redirect()->back()->with('success', 'content approve successfully');
    }

    public function campaignApproval(Request $request, Campaign $campaign)
    {
        $data = $request->validate([
            'start_date' => 'required|date',
            'target_views' => 'required|numeric',
            'cpv' => 'required|numeric',
            'cpv_type' => 'required',
            'price' => 'required'
        ]);

        $campaign->start_date = $request->start_date;
        $campaign->expires_at = $campaign->end_date = $request->end_date;
        $campaign->duration = $campaign->start_date->diffInDays($campaign->end_date);
        $campaign->cpv = $request->cpv;
        $campaign->cpv_type = $request->cpv_type;
        $campaign->cpv_type = $request->cpv_type;
        $campaign->target_views = $request->target_views;
        $campaign->cpm = ($request->cpv * 1000);
        $campaign->price = $request->price;
        $campaign->status = $request->status;

        if ($request->status == Campaign::APPROVED) {

            $campaign->approved_by = Auth::id();

            notify(
                $campaign->user_id,
                'Campaign Approved',
                "Congratulations! Your campaign titled '{$campaign->name}' has been approved."
            );
        } else if ($request->status == Campaign::CANCELLED) {
            notify(
                $campaign->user_id,
                'Campaign Rejected',
                "Your campaign titled '{$campaign->name}' has been rejected."
            );
        }

        $campaign->save();

        return redirect()->back()->with('success', 'Campaign approved successfully');
    }
    public function campaignReject(Campaign $campaign)
    {

        $campaign->status = Campaign::CANCELLED;

        notify(
            $campaign->user_id,
            'Campaign Rejected',
            "Your campaign titled '{$campaign->name}' has been rejected."
        );

        $campaign->save();

        return redirect()->back()->with('warning', 'Campaign rejected successfully');
    }

    public function update(Request $request, Campaign $campaign)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'target_views' => 'required|numeric',
            'cpv' => 'required|numeric',
            'cpv_type' => 'required',
            'price' => 'required'
        ]);

        $campaign->start_date = $request->start_date;
        $campaign->expires_at = $campaign->end_date = $request->end_date;
        $campaign->duration = $campaign->start_date->diffInDays($campaign->end_date);
        $campaign->cpv = $request->cpv;
        $campaign->cpv_type = $request->cpv_type;
        $campaign->target_views = $request->target_views;
        $campaign->cpm = ($request->cpv * 1000);
        $campaign->price = $request->price;

        $campaign->save();

        return redirect()->back()->with('success', 'Campaign approved successfully');
    }

    public function updateInsights(Request $request, Campaign $campaign)
    {
        $data = $request->validate([
            'fb_impressions' => 'required|numeric',
            'fb_views' => 'required|numeric',
            'fb_fifteen_seconds_views' => 'required|numeric',
            'fb_likes' => 'required|numeric',
            'fb_comments' => 'required|numeric',
            'yt_impressions' => 'required|numeric',
            'yt_views' => 'required|numeric',
            'yt_likes' => 'required|numeric',
            'yt_comments' => 'required|numeric',
            'cpm' => 'required|numeric',
            'cpv' => 'required|numeric',
        ]);

        $campaign->update($data);

        return redirect()->back()->with('success', 'Facebook,youtube insights update successfully');
    }

    public function rateEdit(Request $request, Campaign $campaign)
    {
        $data = $request->validate([
            'hook_rate' => 'required|numeric',
            'hold_rate' => 'required|numeric',
            'vcr'       => 'required|numeric',
        ]);

        $campaign->update($data);

        return redirect()->back()->with('success', 'Hook Rate, Hold Rate, VCR update successfully');
    }

    public function audience(Request $request, Campaign $campaign)
    {
        $data = $request->validate([
            'fb_male_audience'   => 'required|numeric',
            'fb_female_audience' => 'required|numeric',
            'males' => 'nullable|array',
            'females' => 'nullable|array',
        ]);

        $campaign->update($data);

        return redirect()->back()->with('success', 'Audience update successfully');
    }

    public function ageGroup(Request $request, Campaign $campaign)
    {
        $data = $request->validate([
            'males' => 'required|array',
            'females' => 'required|array',
        ]);

        $male_age_groups = $request->males;
        $female_age_groups = $request->females;

        foreach ($campaign->age_groups as $age_group) {
            DB::table('campaign_age_group')->where([
                'campaign_id' => $campaign->id,
                'age_group_id' => $age_group->id,
            ])->update([
                'male' => $male_age_groups[$age_group->id][0],
                'female' => $female_age_groups[$age_group->id][0],
            ]);
        }

        return redirect()->back()->with('success', 'Age group update successfully');
    }

    public function campaignRegion(Request $request, Campaign $campaign)
    {
        $data = $request->validate([
            'regions'   => 'required|array',
            'regions.*' => 'integer|min:0',
        ]);

        foreach ($data['regions'] as $regionId => $value) {
            $existingRecord = DB::table('campaign_region')
                ->where('campaign_id', $campaign->id)
                ->where('region_id', $regionId)
                ->first();

            if ($existingRecord) {
                DB::table('campaign_region')
                    ->where('campaign_id', $campaign->id)
                    ->where('region_id', $regionId)
                    ->update([
                        'value'      => $value,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('campaign_region')->insert([
                    'campaign_id' => $campaign->id,
                    'region_id'   => $regionId,
                    'value'       => $value,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }
        }

        return redirect()->back()->with('success', 'Region values updated successfully.');
    }

    public function facebookApi(Campaign $campaign)
    {
        $pages = PublisherChannel::query()->where('platform', 'facebook')
            ->whereHas('manager_account')
            ->with('manager_account')
            ->whereHas('video_contents', function ($contents) use ($campaign) {
                $contents->where('campaign_id', $campaign->id)->whereDoesntHave('logs', function ($log) {
                    $log->whereDate('created_at', Carbon::today());
                });
            })->get();

        return view('admin.campaigns.facebook-api', compact('pages'));
    }

    public function submitFacebookApi(Request $request)
    {
        $request->validate([
            'page_id'           => 'required|numeric',
            'page_access_token' => 'required|string',
        ]);

        $page                    = PublisherChannel::find($request->page_id);
        $page->page_access_token = $request->page_access_token;
        $page->token_expires_at  = now()->addHour(1);
        $page->save();

        $videos = VideoContent::where('publisher_channel_id', $page->id)
            ->whereDoesntHave('logs', function ($log) {
                $log->whereDate('created_at', Carbon::today());
            })->get();

        foreach ($videos as $video) {
            $video->syncFacebook($page->page_access_token);
        }

        return redirect()->back()->with('success', 'Data updated successfully');
    }

    public function downloadCampaignReport(Campaign $campaign)
    {
        $campaign->loadCount('publishers', 'video_contents');

        $jsonData[] = [
            'Campaign Name',
            'Duration',
            'Cost',
            'Publishers',
            'Contents',
            'CPM',
            'Hook Rate',
            'Hold Rate',
            'VCR',
            'Views',
            '15s Views',
        ];

        $jsonData[] = [
            $campaign->name,
            $campaign->duration,
            $campaign->price,
            $campaign->publishers_count,
            $campaign->video_contents_count,
            $campaign->cpm,
            $campaign->hook_rate,
            $campaign->hold_rate,
            $campaign->vcr,
            $campaign->fb_views + $campaign->yt_views,
            $campaign->fb_fifteen_seconds_views,
        ];

        $date = date('d_M_Y');
        $campaignName = str_replace(' ', '_', $campaign->name);
        $filename = "{$campaignName}_Report_{$date}.csv";

        return $this->downloadFile($filename, $jsonData);
    }

    public function downloadReport(Campaign $campaign, Request $request)
    {
        $platform = $request->platform;
        $sort = $request->sort ?? 'views_desc';

        $videos = VideoContent::query()->where('campaign_id', $campaign->id);

        if ($sort === 'views_asc') {
            $videos->orderBy('views', 'asc');
        } elseif ($sort === 'views_desc') {
            $videos->orderBy('views', 'desc');
        }

        if ($platform == PlatformType::FACEBOOK->value || $platform == PlatformType::YOUTUBE->value) {
            $videos->where('video_platform', $platform);
        }

        $videos = $videos->with('publisher_channel', 'publisher_channel')->get();

        $jsonData = [];
        $jsonData[] = [
            'Channel',
            'Title',
            'Views',
            '15s Views',
            'Likes',
            'Comments'
        ];

        foreach ($videos as $video) {
            $jsonData[] = [
                $video->publisher_channel->name,
                $video->title,
                $video->views,
                $video->fifteen_seconds_views,
                $video->likes,
                $video->comments
            ];
        }

        $date = date('d_M_Y');
        $campaignName = str_replace(' ', '_', $campaign->name);
        $filename = "{$campaignName}_Content_Report_{$date}.csv";

        return $this->downloadFile($filename, $jsonData);
    }


    private function downloadFile($filename, $jsonData)
    {
        $output = fopen('php://output', 'w');
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        fwrite($output, "\xEF\xBB\xBF");

        foreach ($jsonData as $row) {
            fputcsv($output, $row);
        }

        fclose($output);

        exit;
    }
}
