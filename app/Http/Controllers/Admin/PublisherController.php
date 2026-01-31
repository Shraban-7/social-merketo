<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Enums\UserType;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\ContentCategory;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\PublisherChannel;
use App\Models\VideoContent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PublisherController extends Controller
{
    public function index(Request $request)
    {
        $query = User::publisher()->orderBy('name');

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

        return view('admin.publishers.index', compact('users'));
    }

    public function create()
    {
        $categories = ContentCategory::all();
        return view('admin.publishers.create',compact('categories') );
    }

    public function edit($username)
    {
        $user = User::publisher()->whereUsername($username)->first();
        $categories = ContentCategory::all();

        $selectedCategories = DB::table('publisher_category')->where('publisher_id',$user->id)->get();

        return view('admin.publishers.edit', compact('user','categories','selectedCategories'));
    }

    public function store(Request $request)
    {
        $validator = validateRequest($request, [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string',
            'password' => 'required|min:6|confirmed',
            'image' => 'required|file|mimes:jpg,jpeg,png',
        ]);

        if ($validator->fails()) {
            return sendValidationError($validator->errors());
        }

        $data = $validator->validated();
        $data['password'] = Hash::make($request->password);
        $data['user_type'] = UserType::PUBLISHER->value;
        $data['image'] = upload_file($request->file('image'), 'images/publishers');
        $data['creator_id'] = auth()->id();

        $publisher = User::create($data);
        $publisher->categories()->attach($request->category_ids);

        session()->flash('success', 'Publisher added successfully');

        return successResponse("Publisher added successfully");
    }

    public function update(Request $request, $username)
    {
        $user = User::publisher()->whereUsername($username)->first();

        $validator = validateRequest($request, [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'password' => 'nullable|min:6|confirmed',
            'image' => 'nullable|file|mimes:jpg,jpeg,png',
        ]);

        if ($validator->fails()) {
            return sendValidationError($validator->errors());
        }

        $data = $validator->validated();
        $data['password'] = $user->password;

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('image')) {
            if ($user->image != null) {
                delete_file($user->image);
            }

            $data['image'] = upload_file($request->file('image'), '/images/publishers');
        }

        $data['creator_id'] = $user->id;

        $user->update($data);

        if ($request->has('category_ids')) {
            $user->categories()->sync($request->category_ids);
        }


        session()->flash('success', 'Publisher added successfully');

        return successResponse("Publisher updated successfully");

    }

    public function delete(User $user)
    {
        PublisherChannel::where('user_id', $user->id)->delete();
        DB::table('campaign_publisher')->where('publisher_id', $user->id)->delete();
        VideoContent::where('publisher_id', $user->id)->delete();

        $adminName = Auth::user()->name;

        Notification::notifyAdmins("Account deleted", "{$adminName} deleted {$user->name}'s publisher account");

        $user->delete();

        session()->flash('success', 'Publisher account deleted successfully');

        return redirect()->route('admin.publishers.index');
    }
}
