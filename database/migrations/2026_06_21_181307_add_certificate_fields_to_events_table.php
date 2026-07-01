<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('certificate_pdf')->nullable()->after('status');
            $table->text('digital_signature')->nullable()->after('certificate_pdf'); // Stores base64 drawing data
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['certificate_pdf', 'digital_signature']);
        });
    }
};