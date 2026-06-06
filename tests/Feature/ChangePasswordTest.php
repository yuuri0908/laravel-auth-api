<?php

namespace Tests\Feature;


use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ChangePasswordTest extends TestCase
{
    use RefreshDatabase;

    public function testChangePassword()
    {
        $user = User::factory()->create(['password' => Hash::make('old_password')]);
        Sanctum::actingAs($user);

        $data = [
            'current_password' => 'old_password',
            'new_password' => 'new_password',
            'new_password_confirmation' => 'new_password',
        ];

        $response = $this->putJson('/api/auth/password', $data);

        $response->assertStatus(200);
        $this->assertTrue(Hash::check('new_password', $user->fresh()->password));
    }
}
