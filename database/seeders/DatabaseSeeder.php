<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin Koperasi',
            'email' => 'admin@koperasi.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        \App\Models\User::create([
            'name' => 'Anggota Telat',
            'email' => 'member@koperasi.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);
    }
}
