<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterUserTest extends TestCase
{
    use RefreshDatabase;

    public function testRegisterUser()
    {
        $data = [
            'kanji_last_name' =>'岩田',
            'kanji_first_name' =>'祐璃',
            'hiragana_last_name' =>'いわた',
            'hiragana_first_name' => 'ゆうり',
            'roman_last_name' =>'Iwata',
            'roman_first_name' =>'Yuri',
            'email' => 'john@example.com',
            'verification_code' => 'ABC123',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];

        User::factory()->create([
            'email' => 'john@example.com',
            'password' => null,
            'verification_code' => 'ABC123',
        ]);

        $response = $this->postJson('/api/auth/register', $data);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => ['access_token', 'token_type', 'user'],
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'hiragana_first_name' => 'ゆうり',
            'verification_code' => null,
        ]);
    }
}
