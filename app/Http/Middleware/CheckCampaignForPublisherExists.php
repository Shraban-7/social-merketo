<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckCampaignForPublisherExists
{
    public function handle(Request $request, Closure $next): Response
    {
        $campaign = $request->route('campaign');

        $is_publisher = DB::table('campaign_publisher')
            ->where('campaign_id', $campaign->id)
            ->where('publisher_id', auth()->id())
            ->exists();

        if ($is_publisher) {
            return $next($request);
        }

        return redirect()->route('publisher.campaigns.index')->with('error', 'Not found');
    }
}
