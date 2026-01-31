<?php

namespace App\Models;

use App\Services\Facebook;
use App\Services\YouTube;
use App\Traits\HasCommonAtributes;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VideoContent extends Model
{
    use HasFactory, HasCommonAtributes;

    protected $guarded = ['id'];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'publisher_id');
    }

    public function publisher_channel(): BelongsTo
    {
        return $this->belongsTo(PublisherChannel::class, 'publisher_channel_id');
    }

    public function advertiser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'advertiser_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(VideoContentLog::class, 'video_content_id');
    }

    public function last_log(): HasOne
    {
        return $this->hasOne(VideoContentLog::class, 'video_content_id')
            ->whereDate('created_at', Carbon::today());
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 1);
    }

    public function thumbnail(): Attribute
    {
        $image = (is_null($this->attributes['image'])) ? asset('assets/images/thumbnail.jpg') : storage_url($this->attributes['image']);

        if ($this->video_platform == YOUTUBE && $this->attributes['image'] != null) {
            $image = $this->attributes['image'];
        }

        return Attribute::make(
            get: fn() => $image
        );
    }

    public function syncYoutube()
    {
        $data = (new YouTube)->getAnalytics($this->video_id);

        if ($data['views'] == 0) {
            return;
        }

        $content = VideoContent::with('campaign')->find($this->id);

        if ($data['views'] == 0 || $data['views'] <=  $content->views) {
            return false;
        }

        $content->views = $data['views'];
        $content->likes = $data['likes'];
        $content->comments = $data['comments'];
        $content->image = $data['thumbnail'];
        $content->save();

        VideoContentLog::create([
            'video_content_id' => $content->id,
            'campaign_id' => $content->campaign_id,
            'views' => $data['views'],
            'likes' =>  $data['likes'],
            'comments' =>  $data['comments'],
        ]);

        return $data;
    }

    public function syncFacebook()
    {
        $content = VideoContent::with('campaign', 'publisher_channel')->find($this->id);

        $page = $content->publisher_channel;

        if (!$page || $page->page_access_token_long == null || $page->tokenExpired == true) {
            return false;
        }

        $data = (new Facebook)->getAnalytics($content->video_id, $page->page_access_token_long);

        if ($data['status'] == 0) {
            return false;
        }

        if ($data['views'] == 0 || $data['views'] <=  $content->views) {
            return false;
        }

        $content->views = $data['views'];
        $content->fifteen_seconds_views = $data['fifteen_seconds_views'];
        $content->unique_views = $data['unique_views'];
        $content->complete_views = $data['complete_views'];
        $content->impressions = $data['impressions'];
        $content->likes = $data['likes'];
        $content->comments = $data['comments'];
        $content->save();

        VideoContentLog::create([
            'campaign_id' => $content->campaign_id,
            'video_content_id' => $content->id,
            'views' => $data['views'],
            'fifteen_seconds_views' => $data['fifteen_seconds_views'],
            'unique_views' => $data['unique_views'],
            'complete_views' => $data['complete_views'],
            'impressions' => $data['impressions'],
            'likes' =>  $data['likes'],
            'comments' =>  $data['comments'],
        ]);

        return $data;
    }
}
