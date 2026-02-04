<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sms_logs', function (Blueprint $table) {
            $table->string('type', 50)->nullable()->after('appointment_id');

            // Prevent duplicates for the same appointment + type
            $table->index(['appointment_id', 'type'], 'idx_sms_appointment_type');
        });
    }

    public function down(): void
    {
        Schema::table('sms_logs', function (Blueprint $table) {
            $table->dropIndex('idx_sms_appointment_type');
            $table->dropColumn('type');
        });
    }
};
