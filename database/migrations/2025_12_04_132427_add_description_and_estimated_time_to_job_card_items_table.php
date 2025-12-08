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
        Schema::table('job_card_items', function (Blueprint $table) {
            $table->string('description')->after('service_type_id');
            $table->integer('estimated_time')->nullable()->after('total_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_card_items', function (Blueprint $table) {
            $table->dropColumn(['description', 'estimated_time']);
        });
    }
};
