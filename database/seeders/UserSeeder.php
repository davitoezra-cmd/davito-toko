<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // ← wajib
use Illuminate\Support\Facades\Hash; // ← wajib

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Davito',
            'email' => 'ezra@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'customer', 
        ]);
    }
}
