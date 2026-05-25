<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:user,surveyer',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'email_verified_at' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'user' => $user,
            'message' => 'Registration successful.',
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if ($user->two_factor_enabled) {
                $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $user->forceFill([
                    'two_factor_code' => $code,
                    'two_factor_expires_at' => now()->addMinutes(10),
                ])->save();
                Auth::logout();
                session(['two_factor_user_id' => $user->id]);
                $request->session()->regenerate();
                return response()->json([
                    'requires_2fa' => true,
                    'message' => 'Two-factor authentication code sent to your email.',
                    'debug_code' => $code,
                ]);
            }

            $request->session()->regenerate();
            return response()->json([
                'user' => $user,
                'message' => 'Login successful.',
            ]);
        }

        return response()->json([
            'message' => 'The provided credentials do not match our records.',
        ], 401);
    }

    public function verifyTwoFactor(Request $request)
    {
        $request->validate(['code' => 'required|string|size:6']);

        $userId = session('two_factor_user_id');
        if (!$userId) {
            return response()->json(['message' => 'No pending two-factor authentication.'], 401);
        }

        $user = User::find($userId);
        if (!$user || !$user->two_factor_enabled) {
            return response()->json(['message' => 'Invalid request.'], 401);
        }

        if ($user->two_factor_expires_at && now()->gt($user->two_factor_expires_at)) {
            $user->forceFill(['two_factor_code' => null, 'two_factor_expires_at' => null])->save();
            session()->forget('two_factor_user_id');
            return response()->json(['message' => 'Code expired. Please login again.'], 401);
        }

        if ($user->two_factor_code !== $request->code) {
            return response()->json(['message' => 'Invalid code.'], 401);
        }

        $user->forceFill(['two_factor_code' => null, 'two_factor_expires_at' => null])->save();
        session()->forget('two_factor_user_id');
        Auth::login($user);
        $request->session()->regenerate();

        return response()->json(['user' => $user, 'message' => 'Two-factor authentication successful.']);
    }

    public function enableTwoFactor(Request $request)
    {
        $request->validate(['password' => 'required|current_password']);

        $user = $request->user();
        $user->update(['two_factor_enabled' => true]);

        return response()->json(['user' => $user, 'message' => 'Two-factor authentication enabled.']);
    }

    public function disableTwoFactor(Request $request)
    {
        $request->validate(['password' => 'required|current_password']);

        $user = $request->user();
        $user->update([
            'two_factor_enabled' => false,
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
        ]);

        return response()->json(['user' => $user, 'message' => 'Two-factor authentication disabled.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['message' => 'Logged out successfully.']);
    }

    public function user(Request $request)
    {
        return response()->json(['user' => $request->user()]);
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? response()->json(['message' => __($status)])
            : response()->json(['message' => __($status)], 400);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? response()->json(['message' => __($status)])
            : response()->json(['message' => __($status)], 400);
    }
}
