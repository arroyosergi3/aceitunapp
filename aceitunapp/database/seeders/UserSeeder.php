<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Admin
        User::updateOrCreate(
            ['email' => 'sergioaj815@gmail.com'],
            [
                'name' => 'Sergio',
                'password' => bcrypt('admin123'),
            ]
        );

        // Segundo usuario
        User::updateOrCreate(
            ['email' => 'franciscoarroyotarifa@gmail.com'],
            [
                'name' => 'Francisco',
                'password' => bcrypt('francisco'),
            ]
        );
    }
}
