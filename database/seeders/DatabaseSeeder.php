<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Recipe; // Import Model Recipe
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat User Admin (untuk login)
        User::factory()->create([
            'name' => 'Admin Resep',
            'email' => 'admin@mail.com',
            'password' => bcrypt('password'), // Password: password
        ]);
        
        // 2. Buat 10 Resep Dummy
        Recipe::factory(10)->create(); 
    }
}