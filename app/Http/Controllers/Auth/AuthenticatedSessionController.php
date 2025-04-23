<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ResponseHelper;
use Illuminate\Support\Facades\Lang;

class AuthenticatedSessionController extends Controller
{
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            $errorMessage = __('auth.failed');
            return ResponseHelper::error([], $errorMessage, 401);
        }

        $user = $request->user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return ResponseHelper::success([
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], __('auth.success'), 200);
    }

    public function destroy(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return ResponseHelper::success([], __('auth.logout'), 200);
    }
}
