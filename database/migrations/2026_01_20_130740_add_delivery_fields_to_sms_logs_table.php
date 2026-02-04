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
    Schema::table('sms_logs', function (Blueprint $table) {
        $table->longText('api_result')->nullable();
        $table->text('error_message')->nullable();
        $table->unsignedSmallInteger('attempts')->default(0);
        $table->string('provider_message_id')->nullable();
    });
}

public function down(): void
{
    Schema::table('sms_logs', function (Blueprint $table) {
        $table->dropColumn(['api_result', 'error_message', 'attempts', 'provider_message_id']);
    });
}

};
