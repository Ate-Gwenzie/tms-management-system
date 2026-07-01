<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EventTypeTableSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('event_types')->delete();
        Schema::enableForeignKeyConstraints();

        DB::table('event_types')->insert([
            [
                'type_id'          => 1,
                'type_name'        => 'Seminar',
                'required_role_id' => 2, // 🔥 FIXED: Satisfies the NOT NULL constraint
            ],
            [
                'type_id'          => 2,
                'type_name'        => 'Workshop',
                'required_role_id' => 2, // 🔥 FIXED: Satisfies the NOT NULL constraint
            ],
        ]);
    }
}