<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('admin.name');
        $email = config('admin.email');
        $password = config('admin.password');

        if (! is_string($name) || trim($name) === ''
            || ! is_string($email) || trim($email) === ''
            || ! is_string($password) || trim($password) === '') {
            $message = 'Set ADMIN_NAME, ADMIN_EMAIL, and ADMIN_PASSWORD in .env before seeding the administrator.';
            $this->command?->error($message);

            throw new \RuntimeException($message);
        }

        if (strlen($password) < 12) {
            $this->command?->warn('ADMIN_PASSWORD is shorter than 12 characters. Use a longer password.');
        }

        $user = User::updateOrCreate(
            ['email' => trim($email)],
            [
                'name' => trim($name),
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'terms_accepted_at' => now(),
            ],
        );

        $user->forceFill(['role' => 'admin'])->save();

        $this->command?->info("Administrator account configured for {$user->email}.");
    }
}
