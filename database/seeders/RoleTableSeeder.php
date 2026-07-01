<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RoleTableSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Disable constraints
        Schema::disableForeignKeyConstraints();

        // This line was throwing the error:
        DB::table('roles')->delete(); 

        // 2. Insert your seed data
        DB::table('roles')->insert([
            ['role_id' => 1, 'role_name' => 'Admin'],
            ['role_id' => 2, 'role_name' => 'Instructor'],
            ['role_id' => 3, 'role_name' => 'Client'],
        ]);

        // 3. Re-enable constraints
        Schema::enableForeignKeyConstraints();
    }
}