<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('SEED_DEFAULT_PASSWORD', 'password123');

        User::updateOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name' => 'Superadmin',
                'password' => Hash::make($password),
                'role' => 'superadmin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@tpl.svipb.ac.id'],
            [
                'name' => 'Admin TPL',
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@apps.ipb.ac.id'],
            [
                'name' => 'Mahasiswa IPB',
                'password' => Hash::make($password),
                'role' => 'user',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'User Umum',
                'password' => Hash::make($password),
                'role' => 'user',
            ]
        );
    }
}
