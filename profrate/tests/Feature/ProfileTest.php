<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_update_only_changes_name_and_account_type(): void
    {
        $user = User::create([
            'name' => 'Original Name',
            'email' => 'campus@example.com',
            'password' => 'safe-password',
        ]);

        $this->actingAs($user)->patchJson('/profile', [
            'name' => 'Updated Name',
            'account_type' => 'anonymous',
            'role' => 'admin',
        ])->assertOk()
            ->assertJsonPath('profile.name', 'Updated Name')
            ->assertJsonPath('profile.account_type', 'anonymous');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'account_type' => 'anonymous',
            'role' => 'student',
        ]);
    }

    public function test_people_list_requires_a_signed_in_user(): void
    {
        $this->get('/api/people?category=professor')->assertRedirect(route('login'));
    }
}
