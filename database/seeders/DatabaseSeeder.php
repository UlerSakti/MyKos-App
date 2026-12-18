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
            ['email' => 'admin@mykos.test'],
            [
                'name' => 'Admin MyKos',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@mykos.test'],
            [
                'name' => 'Mahasiswa User',
                'role' => 'user',
                'password' => Hash::make('password123'),
            ]
        );

        $this->call([
            CriteriaAndSubCriteriaSeeder::class,
            KostSeeder::class,
        ]);
    }
}
