<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\refreshToken;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Rea',
            'email' => 'rea@example.com',
            'password' => 'secret123'
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['id', 'name', 'email']);
    }

    public function test_user_can_login_and_get_tokens()
    {
        User::create([
            'name' => 'Rea',
            'email' => 'rea@example.com',
            'username' => 'dev',
            'password' => bcrypt('secret123')
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'rea@example.com',
            'password' => 'secret123'
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['accessToken', 'refreshToken']);
    }

    public function test_user_can_get_profile_with_token()
    {
        $user = User::factory()->create([
            'username' => 'dev',
        ]);

        $token = $user->createToken('access')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->getJson('/api/me');

        $response->assertStatus(200)
                 ->assertJson(['email' => $user->email]);
    }

    public function test_user_can_refresh_token()
    {
        $user = User::factory()->create([
            'username' => 'dev',
        ]);

        RefreshToken::create([
            'user_id' => $user->id,
            'token' => 'test-refresh-token',
            'expires_at' => now()->addDays(7)
        ]);

        $response = $this->postJson('/api/refresh', [
            'refreshToken' => 'test-refresh-token'
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['accessToken']);
    }

    public function test_user_can_logout()
    {
        $user = User::factory()->create([
            'username' => 'dev',
        ]);

        $token = $user->createToken('access')->plainTextToken;

        RefreshToken::create([
            'user_id' => $user->id,
            'token' => 'test-refresh-token',
            'expires_at' => now()->addDays(7)
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->postJson('/api/logout');

        $response->assertStatus(200)
                 ->assertJson(['message' => 'Logged out successfully']);
    }
}
