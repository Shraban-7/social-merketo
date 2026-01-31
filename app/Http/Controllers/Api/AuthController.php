<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = validateRequest($request, [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return sendValidationError($validator->errors());
        }

        $user = User::whereEmail($request->email)->whereType(UserType::ADVERTISER->value)->first();

        if (!$user) {
            return errorResponse("No account found with this email!");
        }

        if (!$user->is_active) {
            return errorResponse("Your account is not activated!");
        }

        if (!Hash::check($request->password, $user->password)) {
            return errorResponse('Incorrect password!');
        }

        return apiResponse([
            'token' => $user->createToken("API TOKEN")->plainTextToken,
        ], 'Login Successful');
    }

    public function logout()
    {
        Auth::user()->tokens()->delete();

        return successResponse('Logged out successfully.');
    }
}
