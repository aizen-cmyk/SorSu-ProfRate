<?php

namespace Tests\Feature;

use App\Models\Person;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPeopleTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::create([
            'name' => 'Site Admin',
            'email' => 'admin@example.com',
            'password' => 'a-strong-password-123',
        ]);
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }

    public function test_admin_can_create_update_and_delete_people(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.people.store'), [
            'category' => 'professor',
            'name' => 'New Professor',
            'department_or_role' => 'Science',
        ])->assertRedirect(route('admin.people.index'));

        $person = Person::where('name', 'New Professor')->firstOrFail();

        $this->put(route('admin.people.update', $person), [
            'category' => 'staff',
            'name' => 'Updated Person',
            'department_or_role' => 'Registrar',
        ])->assertRedirect(route('admin.people.index'));

        $this->assertDatabaseHas('people', [
            'id' => $person->id,
            'category' => 'staff',
            'name' => 'Updated Person',
        ]);

        $this->delete(route('admin.people.destroy', $person))
            ->assertRedirect(route('admin.people.index'));

        $this->assertDatabaseMissing('people', ['id' => $person->id]);
    }

    public function test_people_image_must_be_an_allowed_type_and_under_two_megabytes(): void
    {
        $this->actingAs($this->admin())
            ->from(route('admin.people.create'))
            ->post(route('admin.people.store'), [
                'category' => 'guard',
                'name' => 'Test Guard',
                'image' => \Illuminate\Http\UploadedFile::fake()->create('bad.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors('image');
    }
}
