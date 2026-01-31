<?php

namespace App\Http\Controllers\Publisher;

use App\Http\Controllers\Controller;
use App\Models\PublisherChannel;
use App\Services\Facebook;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        $pages = PublisherChannel::where('user_id', auth()->id())->where('platform', FACEBOOK)->get();

        return view('publisher.pages.index', compact('pages'));
    }

    public function updateToken(Request $request, PublisherChannel $page)
    {
        $request->validate([
            'page_access_token' => 'required|string',
            'facebook_app_id' => 'required|string',
            'facebook_app_secret' => 'required|string',
        ]);

        $token  = $request->page_access_token;
        $appId = $request->facebook_app_id;
        $appSecret = $request->facebook_app_secret;

        $longToken = (new Facebook)->refreshToken($token, $appId, $appSecret);
        if($longToken['token'] == null) {
            return redirect()->back()->with('error', $longToken['message']);
        }

        $page->page_access_token = $token;
        $page->page_access_token_long = $longToken['token'];
        $page->facebook_app_id = $appId;
        $page->facebook_app_secret = $appSecret;
        $page->token_expires_at = now()->addSeconds($longToken['expires_in']);
        $page->token_updated_at = now();
        $page->updater_id = auth()->id();
        $page->save();    
        
        return redirect()->back()->with('success', 'Token updated successfully');
    }
}
