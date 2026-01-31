<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class Facebook
{
    private $baseURL = "https://graph.facebook.com";
    //private $apiVersion = "v21.0";
    private $apiVersion = "v22.0";

    public function getAnalytics($videoId, $pageAccessToken)
    {
        $cacheKey = "facebook_video_{$videoId}";

        $views = $three_seconds_views = $fifteen_seconds_views = $unique_views = $reach = $impressions = $complete_views = $likes = $comments = 0;

        $status = 1;
        $message = 'Data fetched successfully';

        $response = Cache::remember($cacheKey, 120, function () use ($pageAccessToken, $videoId) {

            try {
                //$url = "{$this->baseURL}/{$this->apiVersion}/{$videoId}/video_insights?metric(post_video_views,post_engaged_users,post_reactions_by_type_total)&access_token={$pageAccessToken}";

                $url = "{$this->baseURL}/{$this->apiVersion}/{$videoId}/video_insights?metric=total_video_views,total_video_15s_views,total_video_views_unique,total_video_complete_views,total_video_reactions_by_type_total,total_video_30s_views,total_video_impressions,total_video_impressions_unique,total_video_stories_by_action_type&access_token={$pageAccessToken}";

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPGET, true);
                $response = curl_exec($ch);
                if (curl_errno($ch)) {
                    return null;
                }
                curl_close($ch);

                return $response;
            } catch (Exception $e) {
                $status = 0;
                $message = $e->getMessage();
            }
        });

        $data = json_decode($response, true);

        if (isset($data['data'])) {
            foreach ($data['data'] as $metric) {
                switch ($metric['name']) {
                    case 'total_video_views':
                        $views = $metric['values'][0]['value'] ?? 0;
                        break;
                    case 'total_video_15s_views':
                        $fifteen_seconds_views = $metric['values'][0]['value'] ?? 0;
                        break;
                    case 'total_video_views_unique':
                        $unique_views = $metric['values'][0]['value'] ?? 0;
                        break;
                    case 'total_video_complete_views':
                        $complete_views = $metric['values'][0]['value'] ?? 0;
                        break;
                    case 'total_video_reactions_by_type_total':
                        $likes = $metric['values'][0]['value']['like'] ?? 0;
                        break;
                    case 'total_video_30s_views':
                        $three_seconds_views = $metric['values'][0]['value'] ?? 0;
                        break;
                    case 'total_video_impressions':
                        $impressions = $metric['values'][0]['value'] ?? 0;
                        break;
                    case 'total_video_impressions_unique':
                        $reach = $metric['values'][0]['value'] ?? 0;
                        break;
                    case 'total_video_stories_by_action_type':
                        $comments =  $metric['values'][0]['value']['comment'] ?? 0;
                        break;
                }
            }
        }

        //$comments = $this->getCommentsCount($videoId, $pageAccessToken);

        $responseData = array(
            'status' => $status,
            'message' => $message,
            'views' => $views,
            'fifteen_seconds_views' => $fifteen_seconds_views,
            'unique_views' => $unique_views,
            'complete_views' => $complete_views,
            'likes' => $likes,
            'three_seconds_views' => $three_seconds_views,
            'impressions' => $impressions,
            'reach' => $reach,
            'comments' => $comments,
        );

        return $responseData;
    }

    public function refreshToken($pageAccessToken, $appID, $appSecret)
    {
        $url = "{$this->baseURL}/{$this->apiVersion}/oauth/access_token?grant_type=fb_exchange_token&client_id={$appID}&client_secret={$appSecret}&fb_exchange_token={$pageAccessToken}";

        $response = Http::get($url);

        $json = $response->json();

        if (array_key_exists('error', $json)) {
            return array(
                'token' => null,
                'message' => $json['error']['message'] ?? 'Failed to update the token!'
            );
        }

        // $pageInfo = $this->getPageInfo($json['access_token']);
        // if (array_key_exists('error', $pageInfo)) {
        //     return array(
        //         'token' => null,
        //         'message' => $pageInfo['error']['message'] ?? 'Failed to update the token!'
        //     );
        // }

        // $pageId = $pageInfo['id'];

        // $pageTokenResponse = $this->generatePermanentToken($pageId, $json['access_token']);

        // if (array_key_exists('error', $pageTokenResponse)) {
        //     return array(
        //         'token' => null,
        //         'message' => $json['error']['message'] ?? 'Failed to update the token!'
        //     );
        // }

        return array(
            'token' => $json['access_token'],
            'expires_in' => $json['expires_in'] ?? 5183944
        );
    }

    // public function generatePermanentToken($pageId, $longAccessToken)
    // {
    //     $url = "{$this->baseURL}/{$this->apiVersion}/{$pageId}?fields=access_token&access_token={$longAccessToken}";

    //     $response = Http::get($url);

    //     return $response->json();
    // }

    public function getPageInfo($pageAccessToken)
    {
        $pageUrl = "{$this->baseURL}/{$this->apiVersion}/me?fields=id,name&access_token={$pageAccessToken}";

        $response =  Http::get($pageUrl);

        return $response->json();
    }

    public function debugToken($appID, $appSecret, $token)
    {
        $url = "https://graph.facebook.com/debug_token?input_token={$appID}|{$appSecret}&access_token={$token}";
    }

    public function getCommentsCount($videoId, $pageAccessToken)
    {
        $url = "{$this->baseURL}/{$this->apiVersion}/{$videoId}/comments.summary(total_count)&access_token={$pageAccessToken}";

        $response = Http::get($url);

        $json = $response->json();

        return $json['comments']['summary']['total_count'] ?? 0;
    }
}