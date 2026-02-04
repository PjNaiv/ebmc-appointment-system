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
    Schema::table('patients', function (Blueprint $table) {
        $table->boolean('is_pregnant')->default(false);
        $table->boolean('is_pwd')->default(false);
    });
}

public function down(): void
{
    Schema::table('patients', function (Blueprint $table) {
        $table->dropColumn(['is_pregnant', 'is_pwd']);
    });
}

};
