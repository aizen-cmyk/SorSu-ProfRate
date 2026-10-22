<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_hashes_password_and_ignores_role_input(): void
    {
        $response = $this->postJson('/register', [
            'name' => 'Campus User',
            'email' => 'campus@example.com',
            'password' => 'long-password-123',
            'password_confirmation' => 'long-password-123',
            'terms' => true,
            'role' => 'admin',
        ]);

        $response->assertCreated()->assertJsonPath('redirect', route('home'));
        $user = User::where('email', 'campus@example.com')->firstOrFail();
        $this->assertSame('student', $user->role);
        $this->assertTrue(Hash::check('long-password-123', $user->password));
        $this->assertNotNull($user->terms_accepted_at);
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_wrong_password_with_friendly_json_error(): void
    {
        User::create([
            'name' => 'Campus User',
            'email' => 'campus@example.com',
            'password' => 'correct-password',
            'terms_accepted_at' => now(),
        ]);

        $this->postJson('/login', [
            'email' => 'campus@example.com',
            'password' => 'wrong-password',
            'terms' => true,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }
}
