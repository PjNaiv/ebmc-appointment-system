<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->boolean('is_emergency')->default(false);
            $table->enum('priority_level', ['normal', 'priority', 'senior', 'pregnant'])
                  ->default('normal');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['is_emergency', 'priority_level']);
        });
    }
};
