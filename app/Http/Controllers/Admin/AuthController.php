<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if ($request->isMethod('GET')) {
            return view('admin.login');
        }

        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || ($user->user_type != UserType::ADMIN->value && $user->user_type != UserType::PUBLISHER->value && $user->user_type != UserType::ADVERTISER->value)) {
            return redirect()->back()->with('error', 'Incorrect email!');
        }

        if (!Auth::attempt($request->only('email', 'password'))) {
            return redirect()->back()->with('error', 'Incorrect password!');
        }

        session()->flash('success', 'Login successful');

        if ($user->user_type == UserType::ADMIN->value) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->user_type == UserType::PUBLISHER->value) {
            return redirect()->route('publisher.dashboard');
        }
        if ($user->user_type == UserType::ADVERTISER->value) {
            return redirect()->route('advertiser.dashboard');
        }
    }

    public function logout()
    {
        Auth::logout();

        return redirect()->route('login');
    }
}
