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
        Schema::table('job_cards', function (Blueprint $table) {
            $table->decimal('customer_rating', 2, 1)->nullable()->after('completed_at')->comment('Customer rating from 1.0 to 5.0');
            $table->text('customer_feedback')->nullable()->after('customer_rating')->comment('Customer feedback text');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_cards', function (Blueprint $table) {
            $table->dropColumn(['customer_rating', 'customer_feedback']);
        });
    }
};
