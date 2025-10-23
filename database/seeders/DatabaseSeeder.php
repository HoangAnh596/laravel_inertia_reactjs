<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'hotboyvjpns@gmail.com'],
            [
                'name' => 'Test User',
                'password' => 'Abc@12345admin@',
                'email_verified_at' => now(),
            ]
        );
    }
}
