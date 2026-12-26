<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! is_string($email) || trim($email) === '' || ! is_string($password) || $password === '') {
            throw new RuntimeException('ADMIN_EMAIL dan ADMIN_PASSWORD wajib diisi di .env.');
        }

        $email = trim($email);
        $attributes = [
            'name' => 'Administrator',
            'email' => $email,
            'password' => Hash::make($password),
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => now(),
        ];

        $admin = User::where('email', $email)->first();

        if ($admin === null) {
            User::create($attributes);

            return;
        }

        if (! $admin->isAdmin() || ! Hash::check($password, $admin->password)) {
            $admin->forceFill($attributes)->save();
        }
    }
}
