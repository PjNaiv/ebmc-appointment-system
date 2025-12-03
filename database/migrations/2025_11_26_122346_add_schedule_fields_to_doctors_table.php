<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
    Schema::table('doctors', function (Blueprint $table) {
        $table->string('days')->nullable()->after('specialization'); // e.g. "monday,tuesday,wednesday"
        $table->time('start_time')->nullable()->after('days');
        $table->time('end_time')->nullable()->after('start_time');
    });
    }

    public function down()
    {
    Schema::table('doctors', function (Blueprint $table) {
        $table->dropColumn(['days', 'start_time', 'end_time']);
    });
    }

};
