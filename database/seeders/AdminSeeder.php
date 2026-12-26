<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only create admin if not exists (to prevent duplicates)
        if (!User::where('email', 'admin@perpustakaan.id')->exists()) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@perpustakaan.id',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]);
        }
    }
}