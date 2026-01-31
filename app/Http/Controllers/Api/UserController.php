<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function profile()
    {
        return apiResourceResponse(UserResource::make(Auth::user()));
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

        if($validator->fails()) {
            return sendValidationError($validator->errors());
        }

        $data = $validator->validated();
        $data['username'] = camelCase($data['name']);

        $user->update($data);

        return successResponse("Profile updated successfully");
    }

    public function updatePassword(Request $request)
    {
        $validator = validateRequest($request, [
            'password' => 'required|string|min:6|confirmed',
        ]);

        if($validator->fails()) {
            return sendValidationError($validator->errors());
        }

        $user = Auth::user();

        $user->update(['password' => Hash::make($request->password)]);

        return successResponse("Password updated successfully");
    }

    public function updateImage(Request $request)
    {
        $validator = validateRequest($request, [
            'image' => 'required|image',
        ]);

        if($validator->fails()) {
            return sendValidationError($validator->errors());
        }

        $user = Auth::user();

        if($user->image != null) {
            delete_file($user->image);
        }

        $user->image = upload_file($request->file('image'), 'users');
        $user->save();

        return successResponse("Image updated successfully");
    }
}
