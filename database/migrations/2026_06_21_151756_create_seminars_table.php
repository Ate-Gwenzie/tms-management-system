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
        Schema::create('seminars', function (Blueprint $table) {
            $table->id(); // Primary Key (ID)
            
            // Add these columns for your seeder data:
            $table->string('title');
            $table->text('description')->nullable();
            
            // Foreign Key linking to your users table's custom 'user_id' primary key
            $table->foreignId('host_id')->constrained('users', 'user_id')->onDelete('cascade');
            
            $table->string('status')->default('upcoming');
            $table->timestamp('scheduled_at')->nullable();
            
            $table->timestamps(); // Generates created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seminars');
    }
};