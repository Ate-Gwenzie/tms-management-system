<?php

namespace Database\Seeders;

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
        // EXECUTE: Run your custom schema seeders in the correct relational order
        $this->call([
            RoleTableSeeder::class,
            UserTableSeeder::class,
            EventTypeTableSeeder::class, // 🔥 FIXED: Added this so event types exist before seminars run!
            SeminarTableSeeder::class,
        ]);
    }
}