<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Package;
use App\Models\Campaign;
use App\Models\CampaignFile;
use App\Models\Notification;
use App\Models\VideoContent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\PackageResource;
use App\Http\Resources\CampaignResource;
use App\Http\Resources\PublisherResource;
use App\Http\Resources\CampaignListResource;
use App\Http\Resources\VideoContentResource;
use App\Http\Resources\ContentCategoryResource;

class CampaignController extends Controller
{
    public function index(Request $request)
    {
        $campaigns = Campaign::query()->where('user_id', Auth::id());

        $tracking_id = $request->get('tracking_id');
        if ($tracking_id != '') {
            $campaigns->where('tracking_id', $tracking_id);
        }

        $campaigns = $campaigns->latest('id')->paginate(15)->appends($request->query());

        return apiResourceResponse(CampaignListResource::collection($campaigns));
    }

    public function show(Campaign $campaign)
    {
        $campaign->load('files', 'regions', 'publishers');

        $campaign->loadCount('publishers', 'approved_fb_contents', 'approved_yt_contents');
        $data['campaign'] = CampaignResource::make($campaign);
        $data['widgets'] = Campaign::getWidgets($campaign->user_id, $campaign->id);
        $data['report'] = $campaign->report;

        //$campaign->fetchVideoData();

        return apiResponse($data);
    }

    public function contents(Campaign $campaign)
    {
        return apiResourceResponse(VideoContentResource::collection(
            VideoContent::where('campaign_id', $campaign->id)
                ->where('status', 1)
                ->orderBy('views', 'DESC')
                ->get()
        ));
    }

    public function data()
    {
        $data['categories'] = ContentCategoryResource::collection(categories());
        $data['packages'] = PackageResource::collection(Package::active()->get());

        $data['publishers'] = PublisherResource::collection(
            User::publisher()
                ->popular()
                ->active()
                ->limit(50)
                ->with('categories')
                ->get()
        );

        return apiResponse($data);
    }

    public function store(Request $request)
    {
        $validator = validateRequest($request, [
            'package_id' => 'required',
            'name' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',

            'category_ids' => 'required',
            'publisher_ids' => 'nullable',

            'description' => 'nullable|string',
            'negative_keywords' => 'nullable|string',

            'medias' => 'nullable|array',
            'medias.*' => 'required|file|mimes:jpeg,png,jpg,gif,mp4,mov,avi|max:102400',
        ]);

        if ($validator->fails()) {
            return sendValidationError($validator->errors());
        }

        if ($request->medias != null) {
            foreach ($request->file('medias') as $file) {
                $mimeType = $file->getMimeType();
                if (str_contains($mimeType, 'image/') && $file->getSize() > 10 * 1024 * 1024) {
                    return errorResponse("Image file size must not exceed 10MB", 422);
                }
                if (str_contains($mimeType, 'video/') && $file->getSize() > 100 * 1024 * 1024) {
                    return errorResponse("Video file size must not exceed 100MB.", 422);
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
            return errorResponse("You have already requested for this campaign!");
        }

        $user = Auth::user();

        $expiryDate = Carbon::createFromDate($request->start_date)->addDays($package->duration);
        if($request->end_date) {
            $expiryDate = $request->end_date;
        }

        $campaign = Campaign::create([
            'tracking_id' => Campaign::generateTrackingId(),
            'user_id' => $user->id,
            'package_id' => $package->id,
            'package_name' => $package->name,
            'price' => $package->price,
            'name' => $request->name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'expires_at' => $expiryDate,
            'description' => $request->description,
            'negative_keywords' => $request->negative_keywords,
        ]);

        $campaign->categories()->sync(json_decode($request->category_ids));

        $publisher_ids = $request->publisher_ids ? json_decode($request->publisher_ids) : [];
        if (count($publisher_ids)) {
            $campaign->publishers()->sync($publisher_ids);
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

        return successResponse("Campaign created successfully");
    }

    public function delete(Campaign $campaign)
    {
        if($campaign->status != Campaign::PENDING) {
            return errorResponse("You can delete PENDING campaigns only!");
        }

        Campaign::deleteForever($campaign->id);

        return successResponse("Campaign deleted successfully");
    }
}
