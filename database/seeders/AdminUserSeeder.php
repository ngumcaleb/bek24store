<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (blank($email)
            || str_ends_with($email, '.example')
            || blank($password)
            || in_array($password, ['change-this-before-deploying', 'replace-with-a-long-unique-admin-password'], true)) {
            throw new RuntimeException('Set a real ADMIN_EMAIL and ADMIN_PASSWORD before creating the production admin account.');
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'BEK24Store Admin'),
                'password' => Hash::make($password),
            ],
        );
    }
}
