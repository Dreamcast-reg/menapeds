<?php

namespace Database\Seeders;

use App\Models\CategoryGroup;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed default administration credentials
        User::factory()->create([
            'name' => 'Event Admin',
            'email' => 'admin@dreamcast.com',
        ]);

        $this->call(CategorySeeder::class);
    }
}
