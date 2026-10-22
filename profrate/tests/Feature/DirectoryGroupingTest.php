<?php

namespace Tests\Feature;

use App\Models\Person;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DirectoryGroupingTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'student'): User
    {
        $user = User::create([
            'name' => 'Directory Tester',
            'email' => 'directory-'.uniqid().'@example.com',
            'password' => 'a-strong-password-123',
        ]);
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    private function person(string $group, string $name): Person
    {
        return Person::create([
            'category' => 'professor',
            'group_label' => $group,
            'name' => $name,
            'department_or_role' => 'CC 101 Introduction to Computing',
            'image_path' => 'images/placeholder-person.png',
        ]);
    }

    public function test_people_api_exposes_the_group_label(): void
    {
        $this->person('Computer Science and ICT', 'Test Professor');

        $this->actingAs($this->user())
            ->getJson('/api/people?category=professor')
            ->assertOk()
            ->assertJsonPath('0.name', 'Test Professor')
            ->assertJsonPath('0.group_label', 'Computer Science and ICT')
            ->assertJsonPath('0.is_placeholder', true);
    }

    public function test_people_api_can_be_filtered_by_group(): void
    {
        $this->person('Computer Science and ICT', 'CS Teacher');
        $this->person('Math and General Education', 'Math Teacher');

        $this->actingAs($this->user())
            ->getJson('/api/people?category=professor&group='.urlencode('Math and General Education'))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.name', 'Math Teacher');
    }

    public function test_admin_people_page_lists_the_group(): void
    {
        $this->person('Computer Science and ICT', 'Grouped Professor');

        $this->actingAs($this->user('admin'))
            ->get(route('admin.people.index'))
            ->assertOk()
            ->assertSee('Grouped Professor')
            ->assertSee('Computer Science and ICT');
    }

    public function test_admin_can_save_a_group_label(): void
    {
        $this->actingAs($this->user('admin'))
            ->post(route('admin.people.store'), [
                'category' => 'professor',
                'group_label' => 'Computer Science and ICT',
                'name' => 'Grouped Person',
                'department_or_role' => 'CS 211',
            ])->assertRedirect(route('admin.people.index'));

        $this->assertDatabaseHas('people', [
            'name' => 'Grouped Person',
            'group_label' => 'Computer Science and ICT',
        ]);
    }
}
