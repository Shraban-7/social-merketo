<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PublisherChannel;
use App\Http\Controllers\Controller;
use App\Services\Facebook;

class PublisherChannelController extends Controller
{
    public function index(Request $request)
    {
        $name = $request->input('name');
        $link = $request->input('link');
        $publisher = $request->input('publisher');

        $query = PublisherChannel::with(['publisher', 'video_contents']);

        if ($name) {
            $query->where('name', 'LIKE', '%' . $name . '%');
        }

        if ($publisher) {
            $query->where('user_id', $publisher);
        }

        $channels = $query->latest()->paginate(15);

        $publishers = User::publisher()->get();

        $campaignCounts = DB::table('campaign_publisher')
            ->select('publisher_id', DB::raw('count(*) as campaign_count'))
            ->groupBy('publisher_id')
            ->get()
            ->keyBy('publisher_id');

        return view('admin.publisher-channels.index', compact('channels', 'publishers', 'campaignCounts'));
    }


    public function store(Request $request)
    {
        $validator = validateRequest($request, [
            'name' => 'required|string|max:255',
            'platform' => 'required',
            'link' => 'required',
            'image' => 'nullable|file|mimes:jpg,jpeg,png',
            'followers_count' => 'required|numeric',
            'manager_account_id' => 'nullable',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        if ($request->hasFile('image')) {
            $data['image'] = upload_file($request->file('image'), 'images/pages_channels');
        }

        $data['user_id'] = $request->user_id;
        $data['slug'] = str_slug($request->name);
        $data['is_active'] = 1;
        $data['creator_id'] = auth()->id();

        PublisherChannel::create($data);

        $publisher = User::find($request->user_id);
        $publisher->followers_count = $publisher->totalFollowers;
        $publisher->save();

        return redirect()->back()->with('success', 'Page/Channel created successfully.');
    }

    public function update(PublisherChannel $page, Request $request)
    {
        $validator = validateRequest($request, [
            'name' => 'required|string|max:255',
            'platform' => 'required',
            'link' => 'required',
            'image' => 'nullable|file|mimes:jpg,jpeg,png',
            'followers_count' => 'required|numeric',
            'manager_account_id' => 'nullable',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        if ($request->hasFile('image')) {
            $data['image'] = upload_file($request->file('image'), 'images/pages_channels');
        }

        $data['slug'] = str_slug($request->name);
        $data['updater_id'] = auth()->id();

        $publisher = $page->publisher;
        $publisher->followers_count = $publisher->totalFollowers;
        $publisher->save();

        $page->update($data);

        return redirect()->back()->with('success', 'Page/Channel updated successfully.');
    }

    public function pages(Request $request)
    {
        $query = PublisherChannel::where('platform', FACEBOOK)
            ->with('manager_account');

        $name = $request->input('name');

        if ($name) {
            $query->where('name', 'LIKE', '%' . $name . '%');
        }

        $pages=$query->paginate(15);

        return view('admin.publisher-channels.pages', compact('pages'));
    }

    public function updateToken(Request $request, PublisherChannel $page)
    {
        $request->validate([
            'page_access_token' => 'required|string',
        ]);

        $manager = $page->manager_account;
        if (!$manager || $manager->facebook_app_id == null || $manager->facebook_app_secret == null) {
            return redirect()->back()->with('error', 'Manager account does not have App ID or App Secret!');
        }

        $token = $request->page_access_token;
        $longToken = (new Facebook)->refreshToken($token, $manager->facebook_app_id, $manager->facebook_app_secret);
        if ($longToken['token'] == null) {
            return redirect()->back()->with('error', $longToken['message']);
        }

        $page->page_access_token = $token;
        $page->page_access_token_long = $longToken['token'];
        $page->token_expires_at = now()->addSeconds($longToken['expires_in']);
        $page->token_updated_at = now();
        $page->updater_id = auth()->id();

        $page->save();

        return redirect()->back()->with('success', 'Token updated successfully');
    }
}
