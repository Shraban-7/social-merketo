<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $campaigns = Campaign::withCount('approved_fb_contents', 'approved_yt_contents', 'publishers')
            ->where('user_id', auth()->id())
            ->whereIn('status', [Campaign::APPROVED, Campaign::RUNNING, Campaign::COMPLETED])
            ->get();

        $contentCount = $publisherCount = $views = $likes = $comments = $impressions = 0;
        foreach ($campaigns as $campaign) {
            $contentCount += ($campaign->approved_fb_contents_count + $campaign->approved_yt_contents_count);
            $publisherCount += $campaign->publishers_count;

            $views = $campaign->fb_views + $campaign->yt_views;
            $impressions += $campaign->fb_impressions + $campaign->yt_impressions;
            $likes = $campaign->fb_likes + $campaign->yt_likes;
            $comments = $campaign->fb_comments + $campaign->yt_likes;
        }

        $totalSpend = $campaigns->sum('price');
        $totalSpend = number_format($totalSpend);

        $data['insights'] = [
            'spent' => $totalSpend,
            'campaigns' => (int) $campaigns->count(),
            'contents' => (int) $contentCount,
            'publishers' => (int) $publisherCount,
            'reach' => [
                'count' => format_number($impressions),
                'total' => number_format($impressions),
            ],
            'views' => [
                'count' => format_number($views),
                'total' => number_format($views),
            ],
            'likes' => [
                'count' => format_number($likes),
                'total' => number_format($likes),
            ],
            'comments' => [
                'count' => format_number($comments),
                'total' => number_format($comments),
            ],
        ];

        return apiResponse($data);
    }
}
