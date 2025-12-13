<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify the ENUM type to include new values
        DB::statement("ALTER TABLE sms_logs MODIFY COLUMN type ENUM('birthday', 'service_reminder', 'promotion', 'invoice', 'general', 'test', 'bulk') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original ENUM values
        DB::statement("ALTER TABLE sms_logs MODIFY COLUMN type ENUM('birthday', 'service_reminder', 'promotion', 'invoice', 'general') NOT NULL");
    }
};
