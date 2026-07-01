<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seminar;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class SeminarTableSeeder extends Seeder
{
    public function run(): void
    {
        // Bypass foreign key constraints to safely purge previous seed tracking safely
        Schema::disableForeignKeyConstraints();
        Seminar::query()->delete();
        Schema::enableForeignKeyConstraints();

        // Dynamically fetch valid structural tracking IDs so foreign key checks pass cleanly
        $instructor = DB::table('users')->where('role_id', 2)->first() ?? DB::table('users')->first();
        $eventType = DB::table('event_types')->first();

        // Fallback protection if tables haven't been populated by prior seeders
        $instructorId = $instructor ? $instructor->user_id : 2;
        $roleId = $instructor ? $instructor->role_id : 2;
        $typeId = $eventType ? $eventType->type_id : 1;

        // Seminar 1
        Seminar::create([
            'title' => 'Introduction to TMS Architecture',
            'description' => 'A deep dive into system database schemas.',
            'status' => 'upcoming',
            'capacity' => 50,
            'instructor_id' => $instructorId,       // Maps to your actual schema
            'instructor_role_id' => $roleId,         // Required by your events foreign key layout
            'type_id' => $typeId,                    // Required by your events foreign key layout
        ]);

        // Seminar 2
        Seminar::create([
            'title' => 'Advanced Laravel Authentication Security',
            'description' => 'Mastering custom authentication configurations.',
            'status' => 'upcoming',
            'capacity' => 45,
            'instructor_id' => $instructorId,
            'instructor_role_id' => $roleId,
            'type_id' => $typeId,
        ]);

        // Seminar 3
        Seminar::create([
            'title' => 'Database Migration Best Practices',
            'description' => 'How to maintain production clean state schemas.',
            'status' => 'upcoming',
            'capacity' => 60,
            'instructor_id' => $instructorId,
            'instructor_role_id' => $roleId,
            'type_id' => $typeId,
        ]);
    }
}