<?php

namespace App\Http\Controllers\advertiser;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function profile()
    {
        return view('advertiser.profile');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validator = validateRequest($request, [
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'organization_name' => 'required|string|unique:users,organization_name,' . $user->id,
            'phone' => 'required|string',
        ]);

        $data = $validator->validated();
        $data['username'] = camelCase($data['name']);

        $user->update($data);

        return redirect()->route('advertiser.profile.index')->with("success", "Profile updated successfully");
    }

    public function updateImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image',
        ]);

        $user = Auth::user();

        if ($user->image != null) {
            delete_file($user->image);
        }

        $user->image = upload_file($request->file('image'), 'users');
        $user->save();

        return redirect()->route('advertiser.profile.index')->with("success", "Profile Image updated successfully");
    }


    public function changePassword()
    {
        return view('advertiser.change-password');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'password' => 'required|string|confirmed',
        ]);


        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->back()->with("success", "Password updated successfully");
    }
}
