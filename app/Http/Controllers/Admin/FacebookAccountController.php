<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FacebookManagerAccount;
use Illuminate\Http\Request;

class FacebookAccountController extends Controller
{
    public function index()
    {
        $accounts = FacebookManagerAccount::withCount('channels')->get();

        return view('admin.facebook-accounts.index', compact('accounts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'note' => 'nullable|string|max:255',
        ]);

        $data['creator_id'] = auth()->id();

        FacebookManagerAccount::create($data);

        return redirect()->back()->with('success', 'Facebook Manager Account added successfully');
    }

    public function update(FacebookManagerAccount $account, Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'note' => 'nullable|string|max:255',
            'facebook_app_id' => 'nullable|string',
            'facebook_app_secret' => 'nullable|string',
        ]);

        $data['updater_id'] = auth()->id();

        $account->update($data);

        return redirect()->back()->with('success', 'Facebook Manager Account updated successfully');
    }
}
