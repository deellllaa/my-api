<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\RefreshToken;

class AuthController extends Controller
{
    //  ساخت یوزر جدید
    public function register(Request $request)
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return response()->json($user);
    }

    //  ورود و ساخت accessToken + refreshToken
    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string'
    ]);

    if (!Auth::attempt($request->only('email', 'password'))) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    $user = Auth::user();
    $accessToken = $user->createToken('access')->plainTextToken;
    $refreshToken = Str::random(60);

    $user->refreshTokens()->create([
        'token' => $refreshToken,
        'expires_at' => now()->addDays(7)
    ]);

    return response()->json([
        'accessToken' => $accessToken,
        'refreshToken' => $refreshToken
    ]);
}





        $user->refreshTokens()->create([
            'token' => $refreshToken,
            'expires_at' => now()->addDays(7)
        ]);

        return response()->json([
            'accessToken'  => $accessToken,
            'refreshToken' => $refreshToken
        ]);
    }

    //  گرفتن اطلاعات یوزر از دیتابیس
    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    //  گرفتن accessToken جدید با refreshToken
    public function refresh(Request $request)
    {
        $token = $request->refreshToken;

        $refresh = RefreshToken::where('token', $token)
            ->where('expires_at', '>', now())
            ->first();

        if (!$refresh) {
            return response()->json(['message' => 'Invalid or expired refresh token'], 403);
        }

        $user = $refresh->user;
        $accessToken = $user->createToken('access')->plainTextToken;

        return response()->json(['accessToken' => $accessToken]);
    }

    // خروج از حساب و حذف توکن‌ها
    public function logout(Request $request)
    {
        $user = $request->user();

        $user->tokens()->delete();           // حذف accessToken‌ها
        $user->refreshTokens()->delete();    // حذف refreshToken‌ها

        return response()->json(['message' => 'Logged out successfully']);
    }
}
