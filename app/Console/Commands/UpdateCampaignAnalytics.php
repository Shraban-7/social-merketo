<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use App\Models\VideoContent;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UpdateCampaignAnalytics extends Command
{
    protected $signature = 'app:update-campaign-analytics';

    protected $description = 'Update Running Campaign Analytics Daily';

    public function handle()
    {
        $today = Carbon::today();

        $campaigns = Campaign::running()->select('id', 'status')->get();

        $contents = VideoContent::whereIn('campaign_id', $campaigns->pluck('id')->toArray())
            // ->whereDoesntHave('logs', function ($query) use ($today) {
            //     $query->whereDate('created_at', $today);
            // })
            ->with('campaign')
            ->where('status', 1)
            ->get();

        foreach($contents as $content) {
            if($content->video_platform == YOUTUBE) {
                $this->info(">>> Fetching data from YouTube");
                $content->syncYoutube();
                sleep(1);
            }
            if($content->video_platform == FACEBOOK) {
                $this->info(">>> Fetching data from Facebook");
                $content->syncFacebook();
                sleep(1);
            }

            $content->campaign->updateAnalytics();
        }
    }
}
