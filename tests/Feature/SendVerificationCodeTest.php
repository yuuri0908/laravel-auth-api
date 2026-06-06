<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;
use App\Mail\VerificationCodeMail;

class SendVerificationCodeTest extends TestCase
{
    use RefreshDatabase;

    public function testSendVerificationCodeWithoutEmail()
    {
        $response = $this->postJson('/api/auth/verification-code', ['email' => null]);

        $response->assertStatus(422);
    }

    public function testSendVerificationCodeWithExistingEmail()
    {
        $email = 'test@example.com';
        User::factory()->create([
            'email' => $email,
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/api/auth/verification-code', ['email' => $email]);

        $response->assertStatus(409)
                 ->assertJson([
                     'success' => false,
                     'message' => 'This email address is already registered.',
                 ]);
    }

    public function testSendVerificationCodeWithNewEmail()
    {
        Mail::fake();



        $email = 'newuser@example.com';

        $response = $this->postJson('/api/auth/verification-code', ['email' => $email]);

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Verification code sent.',
                 ]);

        $this->assertDatabaseHas('users', [
            'email' => $email,
        ]);

        // verification_codeが空でないことを確認
        $user = User::where('email', $email)->first();
        $this->assertNotNull($user->verification_code);

        Mail::assertSent(VerificationCodeMail::class, function ($mail) use ($email) {
            return $mail->hasTo($email);
        });
    }
}
