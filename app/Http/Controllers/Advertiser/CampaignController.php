<?php

namespace App\Http\Controllers\Advertiser;

use App\Enums\PlatformType;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Package;
use App\Models\Campaign;
use App\Models\CampaignFile;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\ContentCategory;
use App\Http\Controllers\Controller;
use App\Models\PublisherChannel;
use App\Models\Region;
use App\Models\VideoContent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CampaignController extends Controller
{
    public function index(Request $request)
    {
        $campaigns = Campaign::query()->where('user_id', Auth::id());

        $tracking_id = $request->get('tracking_id');
        if ($tracking_id) {
            $campaigns->where('tracking_id', 'like', '%' . $tracking_id . '%');
        }

        $campaigns = $campaigns->latest('id')->paginate(15)->appends($request->query());

        return view('advertiser.campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        $data['categories'] = ContentCategory::all();
        $data['packages'] = Package::active()->get();

        $data['publishers'] = User::publisher()
            ->active()
            ->with('categories')->limit(50)->get();

        return view('advertiser.campaigns.create', $data);
    }

    public function store(Request $request)
    {
        $validator = $request->validate([
            'package_id' => 'required',
            'budget' => 'required|numeric',
            'name' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',

            'category_ids' => 'required|array',
            'category_ids.*' => 'integer',

            'publisher_ids' => 'nullable|array',
            'publisher_ids.*' => 'nullable|exists:users,id',

            'description' => 'nullable|string',
            'negative_keywords' => 'nullable|string',

            'medias' => 'nullable|array',
            'medias.*' => 'required|file|mimes:jpeg,png,jpg,gif,mp4,mov,avi|max:102400',
        ]);

        if ($request->medias != null) {
            foreach ($request->file('medias') as $file) {
                $mimeType = $file->getMimeType();
                if (str_contains($mimeType, 'image/') && $file->getSize() > 10 * 1024 * 1024) {
                    return redirect()->back()->with('warning', 'Image file size must not exceed 10MB');
                }
                if (str_contains($mimeType, 'video/') && $file->getSize() > 100 * 1024 * 1024) {
                    return redirect()->back()->with('warning', 'Video file size must not exceed 100MB.');
                }
            }
        }

        $package = Package::find($request->package_id);

        $alreadyRequested = Campaign::pending()->where([
            'user_id' => Auth::id(),
            'package_id' => $package->id,
            'name' => $request->name,
            'start_date' => $request->start_date,
        ])->first();

        if ($alreadyRequested) {
            return redirect()->back()->with('warning', 'You have already requested for this campaign');
        }

        $user = Auth::user();

        $campaign = Campaign::create([
            'tracking_id' => Campaign::generateTrackingId(),
            'user_id' => $user->id,
            'package_id' => $package->id,
            'package_name' => $package->name,
            'target_views' => $package->target_views,
            'price' => $package->price,

            'name' => $request->name,
            'budget' => $request->budget,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'expires_at' => $request->end_date,
            'duration' => Carbon::parse($request->start_date)->diffInDays(Carbon::parse($request->end_date)),

            'description' => $request->description,
            'negative_keywords' => $request->negative_keywords,
        ]);

        $campaign->categories()->sync($request->category_ids);

        $publisher_ids = $request->input('publisher_ids', []);

        $publisher_ids = explode(',', $publisher_ids[0]);

        $publisher_ids = array_filter($publisher_ids);

        if (count($publisher_ids)) {
            $campaign->publishers()->sync($publisher_ids);
            foreach ($publisher_ids  as $publisher_id) {
                $publisher = User::find($publisher_id);

                if ($publisher) {
                    notify(
                        $publisher->id,
                        'New Campaign',
                        "You have been added to the campaign: {$campaign->name}."
                    );
                }
            }
        }

        if ($request->medias != null) {
            foreach ($request->file('medias') as $file) {
                CampaignFile::create([
                    'campaign_id' => $campaign->id,
                    'filename' => $file->getClientOriginalName(),
                    'file_type' => $file->getMimeType(),
                    'src' => upload_file($file, 'campaign-files'),
                ]);
            }
        }

        $campaign->attachRegions();
        $campaign->attachAgeGroups();

        Notification::notifyAdmins(
            'New Campaign Request!',
            "{$user->name} has requested for a new campaign."
        );

        return redirect()->route('advertiser.campaigns.index')->with('success', 'Campaign Create Successfully');
    }

    public function show(Campaign $campaign)
    {
        $user = Auth::user();
        if ($campaign->user_id !== $user->id) {
            return redirect()->route('advertiser.campaigns.index');
        }

        $regions                = Region::all();
        $campaign_publishers    = DB::table('campaign_publisher')->where('campaign_id', $campaign->id)->get();
        $publisher_ids          = $campaign_publishers->pluck('publisher_id');
        $selected_publishers    = User::publisher()->with('categories')->whereIn('id', $publisher_ids)->get();
        $publishers             = User::publisher()->with('categories')->get();
        $video_content_facebook = VideoContent::approved()->where('campaign_id', $campaign->id)->where('video_platform', 'facebook')->count();
        $video_content_youtube  = VideoContent::approved()->where('campaign_id', $campaign->id)->where('video_platform', 'youtube')->count();


        if ($campaign->start_date <= Carbon::today() && $campaign->status != Campaign::RUNNING && $campaign->status == Campaign::APPROVED) {
            $campaign->status = Campaign::RUNNING;
            $campaign->save();
        }

        $widgets = Campaign::getWidgets($user->id, $campaign->id);

        return view('advertiser.campaigns.show', compact('campaign', 'widgets', 'publishers', 'selected_publishers', 'regions', 'video_content_youtube', 'video_content_facebook', 'campaign_publishers',));
    }

    public function delete(Campaign $campaign)
    {
        $user = Auth::user();
        if ($user->id == $campaign->user_id) {
            $campaign->deleteForever($campaign->id);
            return redirect()->route('advertiser.campaigns.index')->with('success', 'Campaign delete successfully');
        }
        return redirect()->back()->with('warning', 'You don\'t have permission delete this campaign');
    }

    public function loadCategoryPublisher(Request $request)
    {
        $categoryIds = $request->category_ids;

        if (!$categoryIds) {
            return response()->json(['publishers' => []]);
        }

        $publishers = User::publisher()
            ->popular()
            ->with('categories')
            ->whereHas('categories', function ($query) use ($categoryIds) {
                $query->whereIn('publisher_category.category_id', $categoryIds);
            })
            ->get();

        $formattedPublishers = $publishers->map(function ($publisher) {
            return [
                'id' => $publisher->id,
                'name' => $publisher->name,
                'username' => $publisher->username,
                'avatar' => asset($publisher->avatar),
                'categories' => $publisher->categories->pluck('name')->toArray(),
            ];
        });

        return response()->json(['publishers' => $formattedPublishers]);
    }


    public function report(Campaign $campaign)
    {
        if($campaign->user_id != auth()->id()) {
            return redirect()->route('advertiser.dashboard');
        }

        return view('advertiser.campaigns.report', compact('campaign'));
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
            moneyFormat($campaign->price),
            $campaign->publishers_count,
            $campaign->video_contents_count,
            moneyFormat($campaign->cpm),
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

    public function contents(Campaign $campaign)
    {
        $user = Auth::user();
        if ($campaign->user_id !== $user->id) {
            return redirect()->route('advertiser.campaigns.index');
        }
        $platform = request()->query('platform');
        $sort = request()->query('sort');

        $publisher_ids = DB::table('campaign_publisher')
            ->where('campaign_id', $campaign->id)
            ->pluck('publisher_id');

        $publishers = User::publisher()->whereIn('id', $publisher_ids)->get();

        $channels = PublisherChannel::whereIn('user_id', $publisher_ids)->get();

        $video_contents = VideoContent::approved()->with('publisher_channel')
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

        return view('advertiser.campaigns.contents', compact('campaign', 'publishers', 'channels', 'video_contents'));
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
