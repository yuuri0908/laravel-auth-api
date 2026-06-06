<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\VerificationCodeMail;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;

class AuthController extends Controller
{
    public function sendVerificationCode(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        $user = User::where('email', $validated['email'])->first();
        if ($user && $user->password) {
            return $this->error('This email address is already registered.', 409);
        }

        $verificationCode = Str::random(6);
        $user ??= new User();
        $user->email = $validated['email'];
        $user->verification_code = $verificationCode;
        $user->save();

        $registerUrl = url('/api/auth/register');

        Mail::to($user->email)->send(new VerificationCodeMail($verificationCode, $registerUrl));

        return $this->success('Verification code sent.', [
            'email' => $user->email,
        ]);
    }

    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();
        $user = User::where('email', $validated['email'])
            ->where('verification_code', $validated['verification_code'])
            ->first();

        if (!$user) {
            return $this->error('Invalid verification code.', 422);
        }

        $user->fill([
            'kanji_last_name' => $validated['kanji_last_name'],
            'kanji_first_name' => $validated['kanji_first_name'],
            'hiragana_last_name' => $validated['hiragana_last_name'],
            'hiragana_first_name' => $validated['hiragana_first_name'],
            'roman_last_name' => $validated['roman_last_name'],
            'roman_first_name' => $validated['roman_first_name'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
            'verification_code' => null,
        ])->save();

        return $this->tokenResponse($user, 201, 'User registered.');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($validated)) {
            return $this->error('Invalid credentials.', 401);
        }

        return $this->tokenResponse(Auth::user(), 200, 'Logged in.');
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return $this->success('Logged out.');
    }

    public function userInfo(Request $request)
    {
        return $this->success('Authenticated user retrieved.', [
            'user' => $request->user(),
        ]);
    }

    private function tokenResponse(User $user, int $status, string $message)
    {
        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->success($message, [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ], $status);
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
