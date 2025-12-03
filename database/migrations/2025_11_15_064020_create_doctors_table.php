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
    Schema::create('doctors', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');
        $table->unsignedBigInteger('department_id')->nullable();
        $table->string('specialization')->nullable();
        $table->text('schedule_info')->nullable(); // e.g. "Mon-Fri 9AM-12NN"
        $table->timestamps();

        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
    });
}

public function down(): void
{
    Schema::dropIfExists('doctors');
}

};
