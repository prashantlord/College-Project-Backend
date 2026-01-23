<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

final class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::firstOrCreate([
            'name' => 'Admin Prashant',
            'email' => 'admin@herit.liv',
            'password' => Hash::make('12345678'),
            'email_verified_at' => now(),
        ]);
        $user->assignRole('admin');

        // Create admin user
        $admin = User::firstOrCreate([
            'name' => 'User Prashant',
            'email' => 'prash@herit.liv',
            'password' => Hash::make('12345678'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('user');
    }
}
