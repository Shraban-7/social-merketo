<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdvertiserController extends Controller
{

    public function index(Request $request)
    {
        $query = User::advertiser()->orderBy('name');

        $name = $request->input('name');
        $username = $request->input('username');
        $email = $request->input('email');
        $phone = $request->input('phone');

        if ($name) {
            $query->where('name', 'LIKE', '%' . $name . '%');
        }

        if ($username) {
            $query->where('username', 'LIKE', '%' . $username . '%');
        }
        if ($email) {
            $query->where('email', 'LIKE', '%' . $email . '%');
        }
        if ($phone) {
            $query->where('phone', 'LIKE', '%' . $phone . '%');
        }

        $users = $query->paginate(15);

        return view('admin.advertisers.index', compact('users'));
    }

    public function create()
    {
        return view('admin.advertisers.create');
    }

    public function edit($username)
    {
        $user = User::advertiser()->whereUsername($username)->first();

        return view('admin.advertisers.edit', compact('user'));
    }

    public function store(Request $request)
    {
        $validator = validateRequest($request, [
            'organization_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string',
            'password' => 'required|min:6|confirmed',
            'image' => 'nullable|file|mimes:jpg,jpeg,png',
        ]);

        if ($validator->fails()) {
            return sendValidationError($validator->errors());
        }

        $data = $validator->validated();
        $data['password'] = Hash::make($request->password);
        $data['user_type'] = UserType::ADVERTISER->value;
        $data['creator_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $data['image'] = upload_file($request->file('image'), 'images/advertisers');
        }

        User::create($data);

        session()->flash('success', 'Account created successfully');

        return successResponse("Account created successfully");
    }

    public function update(Request $request, $username)
    {
        $user = User::advertiser()->whereUsername($username)->first();

        $validator = validateRequest($request, [
            'organization_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'password' => 'nullable|min:6|confirmed',
            'image' => 'nullable|file|mimes:jpg,jpeg,png',
        ]);

        if($validator->fails()) {
            return sendValidationError($validator->errors());
        }

        $data = $validator->validated();
        $data['password'] = $user->password;

        if($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('image')) {
            if ($user->image != null) {
                delete_file($user->image);
            }

            $data['image'] = upload_file($request->file('image'), '/images/advertisers');
        }

        $data['creator_id'] = $user->id;
        $user->update($data);

        session()->flash('success', 'Account updated successfully');

        return successResponse("Account updated successfully");
    }

    public function delete($username)
    {
        $user = User::where('username', $username)->first();

        $campaigns = Campaign::where('user_id', $user->id)->get();

        foreach($campaigns as $campaign) {
            $campaign->deleteForever($campaign->id);
        }

        $admin = Auth::user();

        Notification::notifyAdmins("Account deleted", "{$admin->name} deleted {$user->name}'s advertiser account");

        $user->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Advertiser account deleted successfully');
    }
}
