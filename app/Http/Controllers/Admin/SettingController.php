<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        if ($request->isMethod('GET')) {

            $settings = Setting::first();

            return view('admin.settings', compact('settings'));
        }

        $data = $request->validate([
            // 'app_version' => 'required',
            // 'maintenance_mode' => 'required|boolean',
            // 'maintenance_text' => 'nullable|string|max:255',
            'youtube_api_key' => 'required|string|max:255',
        ]);

        $data['updater_id'] = auth()->id();

        $settings = Setting::first();

        $settings->update($data);

        Cache::forget('settings');

        return redirect()->back()->with('success', 'Settings updated successfully');
    }
}
