<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function profile()
    {
        $user = Auth::user();

        return view('user.edit-profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string',
            'phone' => 'nullable|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => 'nullable|string|confirmed',
        ]);

        $data['password'] = $user->password;

        if ($request->hasFile('image')) {
            if ($user->image != null) {
                delete_file($user->image);
            }

            $data['image'] = upload_file($request->file('image'), '/images/publishers');
        }
        
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);
        
        return redirect()->back()->with('success', 'Profile Updated successfully!');
    }
}
