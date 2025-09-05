<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ResetToken;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Login;
use App\Http\Controllers\Controller;
use App\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, (string) $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        event(new Login('sanctum', $user, false));

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'barangay_code' => $user->profile->barangayProfile->code,
            'user' => $user->toArray(),
        ]);
    }

    public function forgotPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return response()->json(['message' => 'No account found with that email address.'], 404);
        }

        $token = Str::ulid()->toBase32();
        $expiresAt = now()->addMinutes(60);

        $user->resetTokens()->create([
            'token' => $token,
            'user_id' => $user->id,
            'expires_at' => $expiresAt,
        ]);

        $user->notify(new ResetPassword($token));

        // Here you would typically send the token to the user's email
        // For demonstration, we will just return it in the response
        return response()->json([
            'message' => 'Reset password link has been sent to your email',
        ], 200);
    }

    public function verifyToken($token)
    {
        $resetToken = ResetToken::where('token', $token)->first();
        if (!$resetToken || !$resetToken->isValid()) {
            return response()->json(['message' => 'Invalid or expired token'], 400);
        }

        return response()->json(['message' => 'Token available'], 200);
    }
    public function resetPassword(Request $request, $token)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:8',
            'confirm_password' => 'required|string|min:8|same:password',
        ]);

        $resetToken = ResetToken::where('token', $token)->first();

        if (!$resetToken || !$resetToken->isValid()) {
            return response()->json(['message' => 'Invalid or expired token'], 400);
        }

        $user = User::find($resetToken->user_id);

        $user->password = Hash::make($validated['password']);
        $user->save();

        $resetToken->used = true;
        $resetToken->save();

        return response()->json(['message' => 'Password reset successful'], 200);
    }
}
