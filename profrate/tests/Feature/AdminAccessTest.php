<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear(hash('sha256', 'admin@example.com').'|127.0.0.1');
    }

    public function test_admin_can_login_and_admin_pages_are_not_cached(): void
    {
        $admin = User::create([
            'name' => 'Site Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('a-strong-password-123'),
        ]);
        $admin->forceFill(['role' => 'admin'])->save();

        $this->postJson('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'a-strong-password-123',
        ])->assertOk()
            ->assertJsonPath('redirect', route('admin.dashboard'));

        $this->get('/admin')->assertOk()
            ->assertHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function test_standard_user_receives_the_same_invalid_admin_credentials_message(): void
    {
        User::create([
            'name' => 'Campus User',
            'email' => 'student@example.com',
            'password' => 'a-strong-password-123',
        ]);

        $this->postJson('/admin/login', [
            'email' => 'student@example.com',
            'password' => 'a-strong-password-123',
        ])->assertUnprocessable()
            ->assertJsonPath('message', 'Invalid credentials');
    }

    public function test_guest_is_sent_to_admin_login_and_authenticated_student_sees_not_found(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));

        $student = User::create([
            'name' => 'Campus User',
            'email' => 'student@example.com',
            'password' => 'a-strong-password-123',
        ]);

        $this->actingAs($student)->get('/admin')->assertNotFound();
    }

    public function test_admin_login_is_throttled_after_five_attempts_for_an_email_and_ip(): void
    {
        $credentials = [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ];

        foreach (range(1, 5) as $attempt) {
            $this->postJson('/admin/login', $credentials)->assertUnprocessable();
        }

        $this->postJson('/admin/login', $credentials)->assertTooManyRequests();
    }

    public function test_admin_inactivity_expires_after_thirty_minutes(): void
    {
        $admin = User::create([
            'name' => 'Site Admin',
            'email' => 'admin@example.com',
            'password' => 'a-strong-password-123',
        ]);
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)
            ->withSession(['admin_last_activity' => now()->subMinutes(30)->timestamp])
            ->get('/admin')
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }
}
