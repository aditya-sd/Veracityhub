<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DevelopmentUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'superadmin@veracityhub.local'],
            ['name' => 'Master Admin', 'password' => Hash::make('password')]
        );
        $user->assignRole('Super Admin');

        $user = User::firstOrCreate(
            ['email' => 'orgadmin@veracityhub.local'],
            ['name' => 'Org Admin', 'password' => Hash::make('password')]
        );
        $user->assignRole('Org Admin');

        $user = User::firstOrCreate(
            ['email' => 'dev@veracityhub.local'],
            ['name' => 'Developer', 'password' => Hash::make('password')]
        );
        $user->assignRole('Developer');

        $user = User::firstOrCreate(
            ['email' => 'analyst@veracityhub.local'],
            ['name' => 'Analyst', 'password' => Hash::make('password')]
        );
        $user->assignRole('Analyst');

        $user = User::firstOrCreate(
            ['email' => 'readonly@veracityhub.local'],
            ['name' => 'Read Only', 'password' => Hash::make('password')]
        );
        $user->assignRole('Read-Only');
    }
}
