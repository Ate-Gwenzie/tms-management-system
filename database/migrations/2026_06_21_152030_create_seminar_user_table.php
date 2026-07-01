<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('seminar_user', function (Blueprint $table) {
            $table->id();

            // Link to your users table using your custom primary key 'user_id'
            $table->foreignId('user_id')->constrained('users', 'user_id')->onDelete('cascade');
            
            // Link to your seminars table
            $table->foreignId('seminar_id')->constrained('seminars')->onDelete('cascade');

            // Tracking metrics used inside your SeminarTableSeeder
            $table->integer('progress_percentage')->default(0);
            $table->string('attendance_status')->default('registered');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seminar_user');
    }
};