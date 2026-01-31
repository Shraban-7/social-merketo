<?php

namespace App\Http\Controllers\Admin;

use App\Models\FacebookManagerAccount;
use App\Models\User;
use App\Enums\UserType;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use App\Models\PublisherChannel;
use App\Models\VideoContent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::whereType(UserType::ADMIN->value)->get();
        $roles = Role::all();
        return view("admin.users.index", compact("users", "roles"));
    }

    public function create()
    {
        $roles = Role::all();
        return view("admin.users.create", compact("roles"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'roles' => 'required|exists:roles,id',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'user_type' => UserType::ADMIN->value,
            'creator_id' => auth()->id(),
        ]);

        $user->roles()->attach($validated['roles']);

        return redirect()->route('admin.users.index');
    }


    public function show(User $user)
    {
        $channels = PublisherChannel::where('user_id', $user->id)->get();

        $manager_accounts = FacebookManagerAccount::all();
        $contents = VideoContent::where('status', 1)->where('publisher_id', $user->id)->get();

        $counts = [
            'campaigns' => DB::table('campaign_publisher')->where('publisher_id', $user->id)->count(),
            'contents' => $contents->count() ?? 0,
            'views' => format_number($contents->sum('views')),
            'fifteen_seconds_views' => format_number($contents->sum('fifteen_seconds_views')),
            'likes' => format_number($contents->sum('likes')),
            'comments' => format_number($contents->sum('comments')),
        ];

        $last_uploads = VideoContent::where('publisher_id', $user->id)->latest('id')->limit(5)->get();

        return view('admin.publishers.show', compact('user','channels','manager_accounts', 'counts', 'last_uploads'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request)
    {

        $request->validate([
            'id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'roles' => 'exists:roles,id',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user = User::findOrFail($request->id);


        $user->update($request->only(['name', 'username', 'email']));

        $user->updater_id = auth()->user()->id;

        $user->save();


        if ($request->has('password') && !empty($request->password)) {
            $user->password = bcrypt($request->password);
            $user->save();
        }


        $user->roles()->sync($request->roles);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully!');
    }


    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index');
    }
}
