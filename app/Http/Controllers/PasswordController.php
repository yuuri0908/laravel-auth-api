<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\ResetPasswordMail;
use Illuminate\Support\Facades\DB;

class PasswordController extends Controller
{
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();

        if (!Hash::check($request->input('current_password'), $user->password)) {
            return $this->error('Current password is incorrect.', 403);
        }

        $user->update([
            'password' => Hash::make($request->input('new_password')),
        ]);

        return $this->success('Password changed.');
    }

    public function forgotPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $user = User::where('email', $validated['email'])->first();
        if (!$user || !$user->password) {
            return $this->error('User not found.', 404);
        }

        $token = Str::random(64);
        DB::table('password_resets')->where('email', $user->email)->delete();
        DB::table('password_resets')->insert([
            'email' => $user->email,
            'token' => Hash::make($token),
            'created_at' => now(),
        ]);

        Mail::to($user->email)->send(new ResetPasswordMail($token));

        return $this->success('Password reset token sent.');
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'token' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::where('email', $validated['email'])->first();
        if (!$user) {
            return $this->error('User not found.', 404);
        }

        $reset = DB::table('password_resets')->where('email', $validated['email'])->first();
        if (!$reset || !Hash::check($validated['token'], $reset->token)) {
            return $this->error('Invalid reset token.', 422);
        }

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        DB::table('password_resets')->where('email', $validated['email'])->delete();

        return $this->success('Password reset.');
    }

    private function success(string $message, array $data = [], int $status = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    private function error(string $message, int $status)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $status);
    }
}
