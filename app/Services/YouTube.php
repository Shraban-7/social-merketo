<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class YouTube {

    public function getAnalytics($videoId)
    {
        $apiKey = settings()->youtube_api_key;
        $cacheKey = "youtube_video_{$videoId}";
        $views = $likes = $comments = 0;
        $thumbnail = $videoDetails = null;

        if(!is_null($apiKey)) {
            $videoData = Cache::remember($cacheKey, 120, function () use ($videoId) {
                $response = Http::get("https://www.googleapis.com/youtube/v3/videos", [
                    'id' => $videoId,
                    'part' => 'snippet,statistics',
                    'key' => settings()->youtube_api_key
                ]);
    
                if ($response->successful()) {
                    return $response->json();
                } else {
                    return null;
                }
            });
    
            if($videoData && !empty($videoData['items'])) {
    
                $videoDetails = $videoData['items'][0];
    
                $views = $videoDetails['statistics']['viewCount'];
                $likes = $videoDetails['statistics']['likeCount'];
                $comments = $videoDetails['statistics']['commentCount'];
                $thumbnail = $videoDetails['snippet']['thumbnails']['default']['url'];
            }
        }

        $response = array(
            'status' => $videoDetails == null ? 0 : 1,
            'views' => $views,
            'likes' => $likes,
            'comments' => $comments,
            'thumbnail' => $thumbnail,
        );

        return $response;
    }
}