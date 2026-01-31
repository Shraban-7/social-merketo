<?php

namespace App\Models;

use App\Enums\UserType;
use Carbon\Carbon;
use DateTime;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Campaign extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    const PENDING   = 0;
    const APPROVED  = 1;
    const RUNNING   = 2;
    const COMPLETED = 3;
    const CANCELLED  = 4;
    const REJECTED  = 5;

    const VIEWS = 'views';
    const FIFTEEN_SECONDS_VIEWS = 'fifteen_seconds_views';

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'expires_at' => 'datetime',
    ];

    public function advertiser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class, 'package_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(ContentCategory::class, 'campaign_category', 'campaign_id', 'category_id');
    }

    public function publishers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'campaign_publisher', 'campaign_id', 'publisher_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(CampaignFile::class);
    }

    public function video_contents(): HasMany
    {
        return $this->hasMany(VideoContent::class);
    }

    public function approved_fb_contents(): HasMany
    {
        return $this->hasMany(VideoContent::class)
            ->where('status', 1)
            ->where('video_platform', FACEBOOK);
    }

    public function approved_yt_contents(): HasMany
    {
        return $this->hasMany(VideoContent::class)
            ->where('status', 1)
            ->where('video_platform', YOUTUBE);
    }

    public function content_logs(): HasMany
    {
        return $this->hasMany(VideoContentLog::class);
    }

    public function regions(): BelongsToMany
    {
        return $this->belongsToMany(Region::class, 'campaign_region', 'campaign_id', 'region_id')
            ->withPivot('id', 'value');
    }

    public function age_groups(): BelongsToMany
    {
        return $this->belongsToMany(AudienceAgeGroup::class, 'campaign_age_group', 'campaign_id', 'age_group_id')
            ->withPivot('id', 'male', 'female');
    }

    public static function generateTrackingId()
    {
        return date('Ymdhi');
    }

    public function scopePending($query)
    {
        return $query->where('status', $this::PENDING);
    }

    public function scopeRunning($query)
    {
        return $query->where('status', $this::RUNNING)
            ->orWhere('start_date', '<=', Carbon::today());
    }

    public function scopeComplete($query)
    {
        return $query->where('status', $this::COMPLETED);
    }

    public function scopeCancelled($query)
    {
        return $query->whereIn('status', [$this::CANCELLED, $this::REJECTED]);
    }

    public function scopeNotDeleted($query)
    {
        return $query->whereNotIn('status', [$this::CANCELLED, $this::REJECTED]);
    }

    public function insights(): Attribute
    {
        $insights = [
            'facebook'   => [
                'reach'                 => format_number($this->fb_impressions),
                'views'                 => format_number($this->fb_views),
                'fifteen_seconds_views' => format_number($this->fb_fifteen_seconds_views),
                'likes'                 => format_number($this->fb_likes),
                'comments'              => format_number($this->fb_comments),
            ],
            'youtube'    => [
                'reach'    => format_number($this->yt_impressions),
                'views'    => format_number($this->yt_views),
                'likes'    => format_number($this->yt_likes),
                'comments' => format_number($this->yt_comments),
            ],

            'hook_rate'  => (int) $this->hook_rate,
            'hold_rate'  => (int) $this->hold_rate,
            'vcr'        => (int) $this->vcr,
            'cpm'        => $this->cpm . ' ' . CURRENCY_SYMBOL,
            'cpv'        => $this->cpv . ' ' . CURRENCY_SYMBOL,
            'gender'     => [
                ['title' => 'Male', 'value' => (int) $this->fb_male_audience],
                ['title' => 'Female', 'value' => (int) $this->fb_female_audience],
            ],
            'age_groups' => $this->formatAgeGroup($this->age_groups),
        ];

        return Attribute::make(
            get: fn() => $insights
        );
    }

    private function formatAgeGroup($age_groups)
    {
        $data = [];

        foreach ($age_groups as $group) {
            $data[] = [
                'title'  => $group->from . ($group->to ? "-$group->to" : "+"),
                'male'   => $group->pivot->male,
                'female' => $group->pivot->female,
            ];
        }

        return $data;
    }

    public function remainingDays(): Attribute
    {
        $datetime1 = new DateTime($this->end_date);
        $datetime2 = new DateTime($this->start_date);
        $interval  = $datetime1->diff($datetime2);
        $days      = $interval->format('%a');

        return Attribute::make(
            get: fn() => (int) $days
        );
    }

    public function statusName(): Attribute
    {
        $statusName = '';

        switch ($this->status) {
            case $this::PENDING:
                $statusName = 'Pending';
                break;
            case $this::APPROVED:
                $statusName = 'Approved';
                break;
            case $this::RUNNING:
                $statusName = 'Running';
                break;
            case $this::COMPLETED:
                $statusName = 'Completed';
                break;
            case $this::CANCELLED:
                $statusName = 'Cancelled';
                break;
            case $this::REJECTED:
                $statusName = 'Rejected';
                break;
        }

        return Attribute::make(
            get: fn() => $statusName
        );
    }

    public function progress(): Attribute
    {
        $progress = $total_views = 0;
        $target   = $this->target_views;
        $cpv_type = $this->cpv_type;

        if ($cpv_type == $this::VIEWS) {
            $total_views = $this->fb_views + $this->yt_views;
        }

        if ($cpv_type == $this::FIFTEEN_SECONDS_VIEWS) {
            $total_views = $this->fb_fifteen_seconds_views;
        }

        if ($target > 0 && $total_views > 0) {
            $progress = ($total_views / $target) * 100;
            $progress = ceil($progress);
        }

        if ($progress > 100) $progress = 100;

        return Attribute::make(
            get: fn() => $progress
        );
    }

    public function cpvTypeTitle(): Attribute
    {
        $type     = '';
        $cpv_type = $this->cpv_type;
        if ($cpv_type == $this::FIFTEEN_SECONDS_VIEWS) {
            $type = '15s Views';
        }
        if ($cpv_type == $this::VIEWS) {
            $type = 'Views';
        }

        return Attribute::make(
            get: fn() => $type
        );
    }

    public function attachRegions()
    {
        $regions = Region::get();

        foreach ($regions as $region) {

            DB::table('campaign_region')->insert([
                'campaign_id' => $this->id,
                'region_id'   => $region->id,
            ]);
        }
    }

    public function attachAgeGroups()
    {
        $groups = AudienceAgeGroup::get();

        foreach ($groups as $group) {

            DB::table('campaign_age_group')->insert([
                'campaign_id'  => $this->id,
                'age_group_id' => $group->id,
            ]);
        }
    }

    public function dailyViews()
    {
        return $this->content_logs()
            ->selectRaw('DATE(created_at) as log_date, SUM(views) as total_views')
            ->groupBy('log_date')
            ->orderBy('log_date')
            ->get()
            ->map(function ($log) {
                return [
                    'date'  => $log->log_date,
                    'views' => (int) $log->total_views,
                ];
            });
    }
    public function updateAnalytics()
    {
        $video_contents = VideoContent::where('campaign_id', $this->id)->where('status', 1)->get();

        $fbCompleteViews = $ytCompleteViews = $fbViews = $ytViews = 0;
        $fbFifteenSecondsViews = $ytFifteenSecondsViews = 0;
        $fbThreeSecondsViews = $ytThreeSecondsViews = 0;
        $fbImpressions = $ytImpressions = 0;
        $fbLikes = $ytLikes = 0;
        $fbUniqueViews = $ytUniqueViews = 0;
        $fbComments = $ytComments = 0;

        foreach ($video_contents as $video_content) {
            if ($video_content->video_platform == 'facebook') {
                $fbViews += $video_content->views;
                $fbFifteenSecondsViews += $video_content->fifteen_seconds_views;
                $fbCompleteViews += $video_content->complete_views;
                $fbUniqueViews += $video_content->unique_views;
                $fbImpressions += $video_content->impressions;
                $fbLikes += $video_content->likes;
                $fbComments += $video_content->comments;
            }

            if ($video_content->video_platform == 'youtube') {
                $ytViews  += $video_content->views;
                $ytFifteenSecondsViews += $video_content->fifteen_seconds_views;
                $ytCompleteViews += $video_content->complete_views;
                $ytUniqueViews += $video_content->unique_views;
                $ytImpressions += $video_content->impressions;
                $ytLikes += $video_content->likes;
                $ytComments += $video_content->comments;
            }
        }

        $this->update([
            'fb_views' => $fbViews,
            'fb_fifteen_seconds_views' => $fbFifteenSecondsViews,
            'fb_complete_views' => $fbCompleteViews,
            'fb_unique_views' => $fbUniqueViews,
            'fb_impressions' => $fbImpressions,
            'fb_likes' => $fbLikes,
            'fb_comments' => $fbComments,

            'yt_views' => $ytViews,
            'yt_fifteen_seconds_views' => $ytFifteenSecondsViews,
            'yt_complete_views' => $ytCompleteViews,
            'yt_unique_views' => $ytUniqueViews,
            //'yt_impressions'=> $ytImpressions,
            'yt_likes' => $ytLikes,
            'yt_comments' => $ytComments,

            'hook_rate' => calculateHookRate($fbViews, $fbImpressions),
            'hold_rate' => calculateHoldRate($fbFifteenSecondsViews, $fbViews),
            'vcr' => calculateVcr($fbViews, $fbCompleteViews),
        ]);
    }

    public function fetchVideoData()
    {
        if ($this->status == $this::COMPLETED || $this->status != $this::APPROVED) {
            return false;
        }

        $contents = VideoContent::where('campaign_id', $this->id)
            ->where('status', 1)
            ->get();

        foreach ($contents as $content) {
            if ($content->video_platform == YOUTUBE) {
                $content->syncYoutube();
            }
            if ($content->video_platform == FACEBOOK) {
                $content->syncFacebook();
            }
        }

        $this->updateAnalytics();
    }

    public function report(): Attribute
    {
        $campaign = $this;
        $publisher_count = $campaign->publishers->count();
        $content_count = $campaign->video_contents->count();
        $totalViews = $campaign->fb_views + $campaign->yt_views;

        $cpv = $campaign->cpv;
        if ($totalViews > $campaign->target_views) {
            $cpv = ($campaign->price / $totalViews);
        }

        $cpvLabel = number_format($cpv, 2) . ' ' . CURRENCY_NAME;
        $cpm = $cpv * 1000;
        $cpmLabel = moneyFormat($cpm);

        $report = [
            ['title' => "Campaign Name", "value" => $campaign->name],
            ['title' => "Package Name", "value" => $campaign->package_name],
            ['title' => "Cost", "value" => moneyFormat($campaign->price)],
            ['title' => "Start Date", "value" => $campaign->start_date?->format('Y-m-d')],
            ['title' => "End Date", "value" => $campaign->end_date?->format('Y-m-d')],
            ['title' => "Duration", "value" => "{$campaign->duration} Days"],
            ['title' => "Publishers", "value" => (int) $publisher_count],
        ];

        if ($campaign->status == $this::PENDING) {
            $report[] = ['title' => "Description", "value" => $campaign->description ?? ''];
            $report[] = ['title' => "Negative Keywords", "value" => $campaign->negative_keywords ?? ''];
        } else {
            $report[] = ['title' => "Contents", "value" => (int) $content_count];
            $report[] =  ['title' => "CPV", "value" => $cpvLabel];
            $report[] = ['title' => "CPM", "value" => $cpmLabel];
            $report[] = ['title' => "Hook Rate", "value" => $campaign->hook_rate . '%'];
            $report[] =  ['title' => "Hold Rate", "value" => $campaign->hold_rate . '%'];
            $report[] = ['title' => "VCR", "value" => $campaign->vcr . '%'];
            $report[] =  ['title' => "Views", "value" => number_format($totalViews)];
            $report[] = ['title' => "15s Views", "value" => number_format($campaign->fb_fifteen_seconds_views)];
        }

        return Attribute::make(
            get: fn() => $report
        );
    }

    public static function deleteForever($campaign_id)
    {
        CampaignFile::where('campaign_id', $campaign_id)->delete();
        VideoContent::where('campaign_id', $campaign_id)->delete();
        VideoContentLog::where('campaign_id', $campaign_id)->delete();

        DB::table('campaign_region')->where('campaign_id', $campaign_id)->delete();
        DB::table('campaign_age_group')->where('campaign_id', $campaign_id)->delete();

        $user = Auth::user();

        $campaign = Campaign::where('id', $campaign_id)->first();

        Notification::notifyAdmins(
            'Campaign Deleted',
            "{$user->name} has deleted the campaign: {$campaign->name}."
        );

        $campaign->delete();
    }

    public static function getWidgets($user_id, $campaign_id = null)
    {
        $campaigns = Campaign::query()->where('user_id', $user_id);

        if (!is_null($campaign_id)) {
            $campaigns->where('id', $campaign_id);
        } else {
            $campaigns->whereIn('status', [Campaign::APPROVED, Campaign::RUNNING, Campaign::COMPLETED]);
        }

        $campaigns = $campaigns->withCount('approved_fb_contents', 'approved_yt_contents', 'publishers')->get();

        $contentCount = $publisherCount = $views = $likes = $comments = $impressions = 0;

        foreach ($campaigns as $campaign) {
            $contentCount += ($campaign->approved_fb_contents_count + $campaign->approved_yt_contents_count);
            $publisherCount += $campaign->publishers_count;

            $views += $campaign->fb_views + $campaign->yt_views;
            $impressions += $campaign->fb_impressions + $campaign->yt_impressions;
            $likes += $campaign->fb_likes + $campaign->yt_likes;
            $comments += $campaign->fb_comments + $campaign->yt_comments;
        }

        $widgets = [
            [
                'title' => 'Cost',
                'subtitle' => is_null($campaign_id) ? 'All Campaigns' : 'Total',
                'value' => money((int) $campaigns->sum('price')),
                'icon' => 'money',
            ],
            [
                'title' => 'Campaigns',
                'subtitle' => 'Total',
                'value' => (string) $campaigns->count(),
                'icon' => 'broadcast',
            ],
            [
                'title' => 'Duration',
                'subtitle' => 'Start to end',
                'value' => ($campaign->duration ?? 0) . ' Days',
                'icon' => 'broadcast',
            ],
            [
                'title' => 'Contents',
                'subtitle' => 'Total',
                'value' => (string) $contentCount,
                'icon' => 'film',
            ],
            [
                'title' => 'Publishers',
                'subtitle' => 'Associated',
                'value' => (string) $publisherCount,
                'icon' => 'user-plus',
            ],
            [
                'title' => 'Impressions',
                'subtitle' => number_format($impressions) . ' Total',
                'value' => format_number($impressions),
                'icon' => 'chart',
            ],
            [
                'title' => 'Views',
                'subtitle' => number_format($views) . ' Total',
                'value' => format_number($views),
                'icon' => 'show-alt',
            ],
            [
                'title' => 'Likes',
                'subtitle' => number_format($likes) . ' Total',
                'value' => format_number($likes),
                'icon' => 'like',
            ],
            [
                'title' => 'Comments',
                'subtitle' => number_format($comments) . ' Total',
                'value' => format_number($comments),
                'icon' => 'comment',
            ],
        ];

        return $widgets;
    }
}
