<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Global Super Admin
        User::create([
            'role_id'       => 1, // Assuming 1 is Admin in your roles table
            'first_name'    => 'Chief',
            'last_name'     => 'Operator',
            'email'         => 'management@tms-admin.com',
            'password_hash' => Hash::make('password123'),
            'is_active'     => true,
        ]);

        // 2. Seed Seminar Host
        User::create([
            'role_id'       => 2, // Assuming 2 is Host
            'first_name'    => 'Alex',
            'last_name'     => 'Mercer',
            'email'         => 'alex.mercer@tms-host.org',
            'password_hash' => Hash::make('password123'),
            'is_active'     => true,
        ]);

        // 3. Seed Standard Attendee Participant
        User::create([
            'role_id'       => 3, // Assuming 3 is Participant
            'first_name'    => 'Jane',
            'last_name'     => 'Doe',
            'email'         => 'jane.doe@gmail.com',
            'password_hash' => Hash::make('password123'),
            'is_active'     => true,
        ]);
    }
}