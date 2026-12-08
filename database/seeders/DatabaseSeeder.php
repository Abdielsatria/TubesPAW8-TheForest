<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
    User::updateOrCreate(
        ['email' => 'admin@forestisland.id'],
        [
            'name' => 'Admin Wisata',
            'password' => Hash::make('password123'),
            'role' => 'Super Admin',
        ]
    );

    $this->call([
        WahanaSeeder::class,
    ]);
    }
}