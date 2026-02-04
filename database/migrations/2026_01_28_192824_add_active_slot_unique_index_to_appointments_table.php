<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Generated column: 1 for active statuses, NULL otherwise.
        DB::statement("
            ALTER TABLE appointments
            ADD COLUMN active_slot TINYINT
            GENERATED ALWAYS AS (
                CASE
                    WHEN status IN ('pending','approved') THEN 1
                    ELSE NULL
                END
            ) STORED
        ");

        // Unique index blocks duplicates only when active_slot = 1.
        DB::statement("
            CREATE UNIQUE INDEX uniq_doctor_active_slot
            ON appointments (doctor_id, appointment_date, appointment_time, active_slot)
        ");
    }

    public function down(): void
    {
        DB::statement("DROP INDEX uniq_doctor_active_slot ON appointments");
        DB::statement("ALTER TABLE appointments DROP COLUMN active_slot");
    }
};
